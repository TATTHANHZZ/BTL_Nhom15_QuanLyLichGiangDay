<?php
// /handle/proposal_process.php
// ĐÃ NÂNG CẤP ĐỂ TRẢ VỀ JSON CHO AJAX

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../functions/db_connection.php';
require_once '../functions/auth.php';
require_once '../functions/proposal_functions.php';
require_once '../functions/announcement_functions.php';
require_once '../functions/semester_functions.php';
require_once '../functions/schedule_functions.php';
require_once '../functions/user_functions.php';

require_login();

// 1. Đặt phản hồi mặc định
$response = ['status' => 'error', 'message' => 'Hành động không hợp lệ.'];
$redirect_url = '../views/lecturer/register_schedule.php'; // Redirect mặc định cho giảng viên

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    // Nếu không phải POST, xử lý như cũ
    header("Location: ../index.php");
    exit();
}

$action = $_POST['action'] ?? '';
$current_user_id = $_SESSION['user_id'];
$current_user_role = $_SESSION['user_role'];

try {
    // --- Luồng Giảng viên Gửi Đề xuất ---
    if ($action === 'submit_proposal' && $current_user_role === 'lecturer') {
        $subject_id = filter_input(INPUT_POST, 'subject_id', FILTER_VALIDATE_INT);
        $class_id = filter_input(INPUT_POST, 'class_id', FILTER_VALIDATE_INT);
        $room_id = filter_input(INPUT_POST, 'room_id', FILTER_VALIDATE_INT);
        $schedule_date = $_POST['schedule_date'];
        $start_time = $_POST['start_time'];
        $end_time = $_POST['end_time'];

        $active_semester = get_active_semester($pdo);
        if (!$active_semester) {
            throw new Exception("Lỗi: Hiện không có học kỳ nào hoạt động.");
        }
        $semester_id = $active_semester['id'];

        $conflict = checkScheduleConflict($pdo, $current_user_id, $class_id, $room_id, $schedule_date, $start_time, $end_time);
        if ($conflict) {
            throw new Exception("Không thể gửi: " . $conflict);
        }

        if (add_schedule_proposal($pdo, $current_user_id, $semester_id, $subject_id, $class_id, $room_id, $schedule_date, $start_time, $end_time)) {
            $_SESSION['success_message'] = "Gửi đề xuất thành công! Vui lòng chờ Admin duyệt.";
            $response = ['status' => 'success', 'message' => 'Gửi đề xuất thành công!'];
            
            $admin_id = 1; // Giả sử admin ID là 1
            $title = "Đề xuất lịch mới: " . $_SESSION['full_name'];
            $content = "Giảng viên " . $_SESSION['full_name'] . " vừa gửi một đề xuất lịch giảng dạy mới.";
            create_announcement_for_user($pdo, $admin_id, $title, $content);
        } else {
            throw new Exception("Gửi đề xuất thất bại.");
        }
    
    // --- Luồng Admin Duyệt/Từ chối ---
    } elseif (($action === 'approve_proposal' || $action === 'reject_proposal') && $current_user_role === 'admin') {
        
        $redirect_url = '../views/admin/manage_proposals.php'; // Đổi redirect cho admin
        $proposal_id = filter_input(INPUT_POST, 'proposal_id', FILTER_VALIDATE_INT);
        $proposal = get_proposal_by_id($pdo, $proposal_id);

        if (!$proposal) {
            throw new Exception("Không tìm thấy đề xuất này.");
        }

        if ($action === 'approve_proposal') {
            $conflict = checkScheduleConflict(
                $pdo, $proposal['lecturer_id'], $proposal['class_id'], $proposal['room_id'],
                $proposal['schedule_date'], $proposal['start_time'], $proposal['end_time']
            );
            if ($conflict) {
                throw new Exception("Duyệt thất bại: " . $conflict . ". Hãy từ chối đề xuất này.");
            }
            
            if (approve_proposal($pdo, $proposal)) {
                $_SESSION['success_message'] = "Phê duyệt thành công. Lịch trình đã được thêm.";
                $response = ['status' => 'success', 'message' => 'Phê duyệt thành công.'];
                $title = "Đề xuất lịch đã được duyệt";
                $content = "Đề xuất của bạn cho ngày {$proposal['schedule_date']} (ID: {$proposal['id']}) đã được Admin phê duyệt.";
                create_announcement_for_user($pdo, $proposal['lecturer_id'], $title, $content);
            } else {
                throw new Exception("Lỗi nghiêm trọng khi phê duyệt.");
            }

        } else { // $action === 'reject_proposal'
            $reason = trim($_POST['rejection_reason'] ?? 'Không có lý do');
            if (reject_proposal($pdo, $proposal_id, $reason)) {
                $_SESSION['success_message'] = "Đã từ chối đề xuất.";
                $response = ['status' => 'success', 'message' => 'Đã từ chối đề xuất.'];
                $title = "Đề xuất lịch đã bị từ chối";
                $content = "Đề xuất của bạn cho ngày {$proposal['schedule_date']} (ID: {$proposal['id']}) đã bị Admin từ chối.\nLý do: $reason";
                create_announcement_for_user($pdo, $proposal['lecturer_id'], $title, $content);
            } else {
                throw new Exception("Từ chối thất bại.");
            }
        }
    } else {
         throw new Exception("Hành động không hợp lệ hoặc không có quyền.");
    }
} catch (Exception $e) {
    $_SESSION['error_message'] = $e->getMessage();
    $response['message'] = $e->getMessage();
}

// 2. Kiểm tra nếu là AJAX thì trả về JSON
if (isset($_POST['ajax']) && $_POST['ajax'] == '1') {
    header('Content-Type: application/json');
    echo json_encode($response);
    exit();
}

// 3. Nếu không phải AJAX, redirect như cũ
header("Location: " . $redirect_url);
exit();
?>