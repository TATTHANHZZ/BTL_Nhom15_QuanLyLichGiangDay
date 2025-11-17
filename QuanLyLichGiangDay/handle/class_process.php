<?php
// /handle/class_process.php
// ĐÃ NÂNG CẤP ĐỂ TRẢ VỀ JSON CHO AJAX

session_start();
require_once '../functions/db_connection.php';
require_once '../functions/class_functions.php';
require_once '../functions/auth.php';
require_role('admin');

// 1. Đặt phản hồi mặc định
$response = ['status' => 'error', 'message' => 'Hành động không hợp lệ.'];
$redirect_url = '/Demo2.2/views/admin/manage_classes.php'; // Giữ nguyên đường dẫn của bạn

try {
    $action = $_POST['action'] ?? '';
    switch ($action) {
        case 'add':
            $name = $_POST['name'] ?? '';
            $faculty_id = $_POST['faculty_id'] ?? '';
            if (empty($name) || empty($faculty_id)) {
                throw new Exception("Vui lòng điền đầy đủ thông tin.");
            }

            $result = add_class($pdo, $name, $faculty_id);
            if ($result === true) {
                $_SESSION['success_message'] = "Thêm lớp '$name' thành công!";
                $response = ['status' => 'success', 'message' => "Thêm lớp '$name' thành công!"];
            } else if ($result === 'duplicate_name') {
                throw new Exception("Lỗi: Tên lớp '$name' đã tồn tại trong khoa này.");
            } else {
                throw new Exception("Không thể thêm lớp học.");
            }
            break;

        case 'edit':
            $id = $_POST['class_id'] ?? '';
            $name = $_POST['name'] ?? '';
            $faculty_id = $_POST['faculty_id'] ?? '';
            if (empty($id) || empty($name) || empty($faculty_id)) {
                throw new Exception("Vui lòng điền đầy đủ thông tin.");
            }

            $result = update_class($pdo, $id, $name, $faculty_id);
            if ($result === true) {
                $_SESSION['success_message'] = "Cập nhật lớp '$name' thành công!";
                $response = ['status' => 'success', 'message' => "Cập nhật lớp '$name' thành công!"];
            } else if ($result === 'duplicate_name') {
                throw new Exception("Lỗi: Tên lớp '$name' đã tồn tại trong khoa này.");
            } else {
                throw new Exception("Không thể cập nhật lớp học.");
            }
            break;

        case 'delete':
            $id = $_POST['class_id'] ?? '';
            if (empty($id)) {
                throw new Exception("Không có ID lớp.");
            }
            if (delete_class($pdo, $id)) {
                $_SESSION['success_message'] = "Xóa lớp học thành công!";
                $response = ['status' => 'success', 'message' => 'Xóa lớp học thành công!'];
            } else {
                throw new Exception("Không thể xóa lớp học. Lớp này có thể đang được sử dụng.");
            }
            break;

        default:
            throw new Exception("Hành động không hợp lệ.");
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
exit;
?>