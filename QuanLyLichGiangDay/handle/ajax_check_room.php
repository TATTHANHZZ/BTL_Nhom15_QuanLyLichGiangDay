<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../functions/db_connection.php';
require_once '../functions/auth.php';
require_once '../functions/schedule_functions.php';

header('Content-Type: application/json');

try {
    // SỬA LỖI: Cho phép cả Giảng viên (lecturer) và Admin đều được quyền kiểm tra phòng
    require_login();

    // Lấy dữ liệu từ JavaScript
    $room_id = filter_input(INPUT_GET, 'room_id', FILTER_VALIDATE_INT);
    $schedule_date = $_GET['schedule_date'] ?? '';
    $start_time = $_GET['start_time'] ?? '';
    $end_time = $_GET['end_time'] ?? '';
    $exclude_id = filter_input(INPUT_GET, 'exclude_id', FILTER_VALIDATE_INT) ?: null;

    if (empty($room_id) || empty($schedule_date) || empty($start_time) || empty($end_time)) {
        // Nếu dữ liệu không đủ, chỉ trả về thông báo rỗng
        echo json_encode(['status' => 'idle', 'message' => '']);
        exit();
    }

    if (strtotime($start_time) >= strtotime($end_time)) {
        echo json_encode(['status' => 'error', 'message' => 'Lỗi: Giờ kết thúc phải sau giờ bắt đầu.']);
        exit();
    }

    // Gọi hàm kiểm tra mới
    $conflict_message = checkRoomAvailability($pdo, $room_id, $schedule_date, $start_time, $end_time, $exclude_id);

    if ($conflict_message) {
        echo json_encode(['status' => 'conflict', 'message' => $conflict_message]);
    } else {
        echo json_encode(['status' => 'available', 'message' => 'PHÒNG TRỐNG']);
    }

} catch (Exception $e) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
exit();
?>