<?php
// /handle/request_process.php
// ĐÃ SỬA LỖI CÚ PHÁP VÀ LOGIC HOÀN CHỈNH

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../functions/db_connection.php';
require_once '../functions/auth.php';
require_once '../functions/request_functions.php';
require_once '../functions/schedule_functions.php';
require_once '../functions/announcement_functions.php';
require_once '../functions/user_functions.php';
require_once '../functions/room_functions.php';

require_login();

// 1. Đặt phản hồi mặc định
$response = ['status' => 'error', 'message' => 'Hành động không hợp lệ.'];
// Redirect mặc định tùy theo vai trò ban đầu
$redirect_url = ($_SESSION['user_role'] === 'admin') ? '../views/admin/manage_requests.php' : '../views/lecturer/my_schedule.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../index.php");
    exit();
}

$action = $_POST['action'] ?? '';
$current_user_id = $_SESSION['user_id'];
$current_user_role = $_SESSION['user_role'];

try {
    // --- TRƯỜNG HỢP 1: Xử lý yêu cầu từ Giảng viên (Gửi yêu cầu) ---
    if ($action === 'submit_request' && $current_user_role === 'lecturer') {
        $schedule_id = $_POST['schedule_id'];
        $request_type = $_POST['request_type'];
        $new_date = !empty($_POST['new_date']) ? $_POST['new_date'] : null;
        $new_start_time = !empty($_POST['new_start_time']) ? $_POST['new_start_time'] : null;
        $new_end_time = !empty($_POST['new_end_time']) ? $_POST['new_end_time'] : null;
        $new_location_id_or_name = isset($_POST['new_location']) ? trim($_POST['new_location']) : null;
        $reason = trim($_POST['reason']);
        $location_to_save = null;

        // Xử lý tên phòng nếu là yêu cầu đổi phòng
        if ($request_type === 'Đổi phòng' && !empty($new_location_id_or_name)) {
            $new_location_id = filter_var($new_location_id_or_name, FILTER_VALIDATE_INT);
            if ($new_location_id) {
                $room_info = get_room_by_id($pdo, $new_location_id);
                $location_to_save = $room_info ? $room_info['name'] : null;
            }
            if (!$location_to_save) throw new Exception("Phòng mới không hợp lệ.");
        }

        // Lưu yêu cầu vào DB
        if (add_schedule_request($pdo, $schedule_id, $current_user_id, $request_type, $new_date, $new_start_time, $new_end_time, $location_to_save, $reason)) {
            $_SESSION['success_message'] = "Gửi yêu cầu thành công!";
            $response = ['status' => 'success', 'message' => 'Gửi yêu cầu thành công!'];
            
            // Gửi thông báo cho Admin (Giả sử admin ID là 1, hoặc bạn có thể loop qua tất cả admin)
            $admin_id = 1; 
            $title = "Yêu cầu mới từ: " . $_SESSION['full_name'];
            $content = "Giảng viên " . $_SESSION['full_name'] . " đã gửi một yêu cầu loại: '$request_type'. Vui lòng kiểm tra.";
            create_announcement_for_user($pdo, $admin_id, $title, $content);
        } else {
            throw new Exception("Gửi yêu cầu thất bại. Vui lòng thử lại.");
        }
    
    // --- TRƯỜNG HỢP 2: Xử lý Phê duyệt / Từ chối từ Admin ---
    } elseif (($action === 'approve' || $action === 'reject') && $current_user_role === 'admin') {
        
        $redirect_url = '../views/admin/manage_requests.php'; // Đảm bảo redirect về trang quản lý yêu cầu
        $request_id = $_POST['request_id'];
        $request = get_request_by_id($pdo, $request_id);

        if (!$request) throw new Exception("Không tìm thấy yêu cầu này trong hệ thống.");
        
        // Load lại thông tin để kiểm tra
        $original_schedule = get_schedule_by_id($pdo, $request['schedule_id']);
        $requester = get_user_by_id($pdo, $request['requester_id']);

        if ($action === 'approve') {
            // --- LOGIC PHÊ DUYỆT ---
            
            // 1. Kiểm tra lịch gốc
            if (!$original_schedule) {
                throw new Exception("Phê duyệt thất bại: Lịch học gốc (ID: {$request['schedule_id']}) không còn tồn tại (có thể đã bị xóa).");
            }

            // 2. Chuẩn bị dữ liệu cập nhật
            $new_date = $request['new_date'] ?? $original_schedule['schedule_date'];
            $new_start_time = $request['new_start_time'] ?? $original_schedule['start_time'];
            $new_end_time = $request['new_end_time'] ?? $original_schedule['end_time'];
            $new_room_id = $original_schedule['room_id']; // Mặc định giữ nguyên phòng cũ

            // 3. Xử lý logic đổi phòng
            if ($request['request_type'] === 'Đổi phòng' && !empty($request['new_location'])) {
                $room_id_from_name = get_room_id_by_name($pdo, $request['new_location']);
                if ($room_id_from_name) {
                    $new_room_id = $room_id_from_name;
                } else {
                    throw new Exception("Phê duyệt thất bại: Tên phòng '{$request['new_location']}' trong yêu cầu không tồn tại trong hệ thống.");
                }
            }
            
            // 4. Thực hiện cập nhật lịch trình
            $update_success = update_schedule(
                $pdo, 
                $request['schedule_id'], 
                $original_schedule['lecturer_id'], 
                $original_schedule['subject_id'],
                $new_date, 
                $original_schedule['class_id'], 
                $new_room_id, 
                $new_start_time, 
                $new_end_time
            );

            if ($update_success) {
                // Cập nhật trạng thái yêu cầu
                update_request_status($pdo, $request_id, 'approved');
                
                $_SESSION['success_message'] = "Phê duyệt yêu cầu thành công.";
                $response = ['status' => 'success', 'message' => 'Phê duyệt yêu cầu thành công.'];
                
                // Gửi thông báo lại cho Giảng viên
                $title = "Yêu cầu của bạn đã được duyệt";
                $content = "Yêu cầu '{$request['request_type']}' (ID: $request_id) của bạn đã được Admin phê duyệt. Lịch giảng dạy đã được cập nhật.";
                create_announcement_for_user($pdo, $requester['id'], $title, $content);
            } else {
                throw new Exception("Có lỗi cơ sở dữ liệu khi cập nhật lịch trình.");
            }

        } else { 
            // --- LOGIC TỪ CHỐI (REJECT) ---
            
            $reject_reason = isset($_POST['reject_reason']) ? trim($_POST['reject_reason']) : '';
            update_request_status($pdo, $request_id, 'rejected');
            
            $_SESSION['success_message'] = "Đã từ chối yêu cầu.";
            $response = ['status' => 'success', 'message' => 'Đã từ chối yêu cầu.'];
            
            // Gửi thông báo cho Giảng viên kèm lý do (nếu có)
            $title = "Yêu cầu của bạn đã bị từ chối";
            $content = "Yêu cầu '{$request['request_type']}' (ID: $request_id) của bạn đã bị Admin từ chối.";
            if (!empty($reject_reason)) {
                $content .= "\nLý do: " . $reject_reason;
            }
            create_announcement_for_user($pdo, $requester['id'], $title, $content);
        }
    } else {
        throw new Exception("Hành động không hợp lệ hoặc bạn không có quyền thực hiện.");
    }

} catch (Exception $e) {
    $_SESSION['error_message'] = $e->getMessage();
    $response = ['status' => 'error', 'message' => $e->getMessage()];
}

// 2. Kiểm tra nếu là AJAX thì trả về JSON
if (isset($_POST['ajax']) && $_POST['ajax'] == '1') {
    header('Content-Type: application/json');
    echo json_encode($response);
    exit();
}

// 3. Nếu không phải AJAX, redirect bình thường
header("Location: " . $redirect_url);
exit();
?>