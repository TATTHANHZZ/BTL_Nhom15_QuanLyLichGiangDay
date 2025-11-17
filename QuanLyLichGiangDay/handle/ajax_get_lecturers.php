<?php
// Sửa lỗi: Khởi động session một cách an toàn, giống hệt file _header.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../functions/db_connection.php';
require_once '../functions/auth.php'; // File này đã có require_role()
require_once '../functions/lecturer_functions.php';

// Sửa lỗi: Sử dụng hàm require_role() chuẩn của hệ thống
require_role('admin');

// Lấy faculty_id từ yêu cầu GET
$faculty_id = filter_input(INPUT_GET, 'faculty_id', FILTER_VALIDATE_INT);

if (empty($faculty_id)) {
    // Nếu không chọn khoa, trả về tất cả giảng viên
    $lecturers = get_all_lecturers($pdo);
} else {
    // Nếu có chọn khoa, lọc giảng viên theo khoa
    $lecturers = get_lecturers_by_faculty_id($pdo, $faculty_id);
}

// Trả về kết quả dưới dạng JSON
header('Content-Type: application/json');
echo json_encode($lecturers);
exit();
?>