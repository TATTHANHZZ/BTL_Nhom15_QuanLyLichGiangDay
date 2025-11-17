<?php
// /handle/schedule_process.php
// ĐÃ NÂNG CẤP ĐỂ TRẢ VỀ JSON CHO AJAX

session_start();
require_once '../functions/db_connection.php';
require_once '../functions/auth.php';
require_once '../functions/schedule_functions.php';
require_once '../functions/semester_functions.php'; // Cần để lấy học kỳ

require_role('admin');

// 1. Đặt phản hồi mặc định
$response = ['status' => 'error', 'message' => 'Hành động không hợp lệ.'];
$redirect_url = '../views/admin/manage_schedule.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $action = $_POST['action'] ?? '';

        // Lấy dữ liệu từ form
        $lecturer_id = filter_input(INPUT_POST, 'lecturer_id', FILTER_VALIDATE_INT);
        $subject_id = filter_input(INPUT_POST, 'subject_id', FILTER_VALIDATE_INT);
        $class_id = filter_input(INPUT_POST, 'class_id', FILTER_VALIDATE_INT);
        $room_id = filter_input(INPUT_POST, 'room_id', FILTER_VALIDATE_INT);
        $schedule_date = $_POST['schedule_date'] ?? null; // Đây là ngày cụ thể
        $start_time = $_POST['start_time'] ?? null;
        $end_time = $_POST['end_time'] ?? null;
        $id = filter_input(INPUT_POST, 'schedule_id', FILTER_VALIDATE_INT);
        
        // Chuyển đổi ID trống thành NULL
        $class_id = $class_id ? $class_id : null;
        $room_id = $room_id ? $room_id : null;

        // Validate dữ liệu cơ bản (không áp dụng cho 'delete')
        if ($action !== 'delete') {
            $is_valid = !empty($lecturer_id) && !empty($subject_id) && !empty($schedule_date) && !empty($start_time) && !empty($end_time);
            if (!$is_valid) {
                throw new Exception("Vui lòng điền đầy đủ Giảng viên, Môn học, Ngày và Giờ.");
            }
            if (strtotime($start_time) >= strtotime($end_time)) {
                throw new Exception("Giờ bắt đầu phải sớm hơn giờ kết thúc.");
            }
        }
        
        $conflict_message = false;

        switch ($action) {
            case 'add':
                $active_semester = get_active_semester($pdo);
                if (!$active_semester) {
                    throw new Exception("Không có học kỳ nào đang hoạt động.");
                }
                $semester_id = $active_semester['id'];

                $conflict_message = checkScheduleConflict($pdo, $lecturer_id, $class_id, $room_id, $schedule_date, $start_time, $end_time);

                if ($conflict_message) {
                    throw new Exception($conflict_message);
                }
                
                if (add_schedule($pdo, $semester_id, $lecturer_id, $subject_id, $schedule_date, $class_id, $room_id, $start_time, $end_time)) {
                    $_SESSION['success_message'] = "Thêm lịch trình thành công!";
                    $response = ['status' => 'success', 'message' => 'Thêm lịch trình thành công!'];
                } else {
                    throw new Exception("Thêm lịch trình thất bại.");
                }
                break;

            case 'edit':
                if (!$id) {
                    throw new Exception("ID lịch trình không hợp lệ.");
                }
                
                $conflict_message = checkScheduleConflict($pdo, $lecturer_id, $class_id, $room_id, $schedule_date, $start_time, $end_time, $id);
                if ($conflict_message) {
                    throw new Exception($conflict_message);
                }
                
                if (update_schedule($pdo, $id, $lecturer_id, $subject_id, $schedule_date, $class_id, $room_id, $start_time, $end_time)) {
                    $_SESSION['success_message'] = "Cập nhật lịch trình thành công!";
                    $response = ['status' => 'success', 'message' => 'Cập nhật lịch trình thành công!'];
                } else {
                    throw new Exception("Cập nhật lịch trình thất bại.");
                }
                break;

            case 'delete':
                if (!$id) {
                    throw new Exception("ID lịch trình không hợp lệ.");
                }
                
                if (delete_schedule($pdo, $id)) {
                    $_SESSION['success_message'] = "Xóa lịch trình thành công!";
                    $response = ['status' => 'success', 'message' => 'Xóa lịch trình thành công!'];
                } else {
                    throw new Exception("Xóa lịch trình thất bại.");
                }
                break;

            default:
                throw new Exception("Hành động không hợp lệ.");
        }
    } catch (Exception $e) {
        $_SESSION['error_message'] = $e->getMessage();
        $response['message'] = $e->getMessage();
    }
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