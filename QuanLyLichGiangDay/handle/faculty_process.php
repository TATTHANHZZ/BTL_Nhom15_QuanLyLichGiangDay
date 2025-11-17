<?php
// /handle/faculty_process.php
// ĐÃ NÂNG CẤP ĐỂ TRẢ VỀ JSON CHO AJAX

session_start();
require_once '../functions/db_connection.php';
require_once '../functions/auth.php';
require_once '../functions/faculty_functions.php';

require_role('admin');

// 1. Đặt phản hồi mặc định
$response = ['status' => 'error', 'message' => 'Hành động không hợp lệ.'];
$redirect_url = '../views/admin/manage_faculties.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $action = $_POST['action'] ?? '';
        $name = trim($_POST['name'] ?? '');
        $id = filter_input(INPUT_POST, 'faculty_id', FILTER_VALIDATE_INT);

        if (empty($name) && $action !== 'delete') {
            throw new Exception("Tên khoa không được để trống.");
        }

        switch ($action) {
            case 'add':
                if (add_faculty($pdo, $name)) {
                    $_SESSION['success_message'] = "Thêm khoa thành công!";
                    $response = ['status' => 'success', 'message' => 'Thêm khoa thành công!'];
                } else {
                    throw new Exception("Thêm khoa thất bại. Tên khoa có thể đã tồn tại.");
                }
                break;

            case 'edit':
                if (!$id) throw new Exception("ID khoa không hợp lệ.");
                if (update_faculty($pdo, $id, $name)) {
                    $_SESSION['success_message'] = "Cập nhật khoa thành công!";
                    $response = ['status' => 'success', 'message' => 'Cập nhật khoa thành công!'];
                } else {
                    throw new Exception("Cập nhật khoa thất bại. Tên khoa có thể đã tồn tại.");
                }
                break;

            case 'delete':
                if (!$id) throw new Exception("ID khoa không hợp lệ.");
                if (delete_faculty($pdo, $id)) {
                    $_SESSION['success_message'] = "Xóa khoa thành công!";
                    $response = ['status' => 'success', 'message' => 'Xóa khoa thành công!'];
                } else {
                    throw new Exception("Xóa khoa thất bại. Khoa có thể đang được sử dụng (có lớp học hoặc giảng viên).");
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