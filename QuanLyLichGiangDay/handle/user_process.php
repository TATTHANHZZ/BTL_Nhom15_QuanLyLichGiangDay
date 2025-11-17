<?php
// /handle/user_process.php
// ĐÃ SỬA LỖI GỌI HÀM KHÔNG TỒN TẠI

session_start();
require_once '../functions/db_connection.php';
require_once '../functions/auth.php';
// File này PHẢI CÓ các hàm add_user, update_user_details, delete_user, get_user_by_id
require_once '../functions/user_functions.php'; 

require_role('admin');

// 1. Đặt phản hồi mặc định
$response = ['status' => 'error', 'message' => 'Hành động không hợp lệ hoặc thiếu thông tin.'];
$redirect_url = '../views/admin/manage_users.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $action = $_POST['action'] ?? '';

        switch ($action) {
            case 'add':
                // Lấy dữ liệu từ form Thêm
                $username = trim($_POST['username']);
                $password = $_POST['password']; // Lấy mật khẩu thô
                $full_name = trim($_POST['full_name']);
                $email = trim($_POST['email']);
                $role = $_POST['role'];
                $faculty_id = filter_input(INPUT_POST, 'faculty_id', FILTER_VALIDATE_INT);
                $phone = trim($_POST['phone'] ?? null);
                $office_location = trim($_POST['office_location'] ?? null);
                $bio = trim($_POST['bio'] ?? null);

                // Validate
                if (empty($username) || empty($password) || empty($full_name) || empty($email) || empty($faculty_id)) {
                    throw new Exception("Vui lòng điền đầy đủ các trường bắt buộc (*).");
                }
                
                // Kiểm tra trùng lặp trực tiếp bằng SQL
                $stmt = $pdo->prepare("SELECT id FROM users WHERE username = :username OR email = :email");
                $stmt->execute(['username' => $username, 'email' => $email]);
                if ($stmt->fetch()) {
                    throw new Exception("Tên đăng nhập hoặc Email đã tồn tại.");
                }

                // Hàm này PHẢI TỒN TẠI trong user_functions.php
                $result = add_user($pdo, $username, $password, $full_name, $email, $role, $faculty_id, $phone, $office_location, $bio);

                if ($result) {
                    $_SESSION['success_message'] = "Thêm giảng viên thành công!";
                    $response = ['status' => 'success', 'message' => 'Thêm giảng viên thành công!'];
                } else {
                    throw new Exception("Thêm giảng viên thất bại do lỗi CSDL.");
                }
                break;

            case 'edit':
                // Lấy dữ liệu từ form Sửa
                $user_id = filter_input(INPUT_POST, 'user_id', FILTER_VALIDATE_INT);
                $full_name = trim($_POST['full_name']);
                $email = trim($_POST['email']);
                $faculty_id = filter_input(INPUT_POST, 'faculty_id', FILTER_VALIDATE_INT);
                $phone = trim($_POST['phone'] ?? null);
                $office_location = trim($_POST['office_location'] ?? null);
                $bio = trim($_POST['bio'] ?? null);
                $password = $_POST['password']; // Lấy mật khẩu, có thể rỗng

                if (empty($user_id) || empty($full_name) || empty($email) || empty($faculty_id)) {
                    throw new Exception("Vui lòng điền đầy đủ các trường bắt buộc (*).");
                }
                
                // Kiểm tra trùng email (loại trừ chính user này) bằng SQL
                $stmt = $pdo->prepare("SELECT id FROM users WHERE email = :email AND id != :user_id");
                $stmt->execute(['email' => $email, 'user_id' => $user_id]);
                if ($stmt->fetch()) {
                    throw new Exception("Email này đã được sử dụng bởi một tài khoản khác.");
                }

                // Hàm này PHẢI TỒN TẠI trong user_functions.php
                $result = update_user_details($pdo, $user_id, $full_name, $email, $faculty_id, $phone, $office_location, $bio, $password);

                if ($result) {
                    $_SESSION['success_message'] = "Cập nhật thông tin thành công!";
                    $response = ['status' => 'success', 'message' => 'Cập nhật thông tin thành công!'];
                } else {
                    throw new Exception("Cập nhật thất bại do lỗi CSDL.");
                }
                break;

            case 'delete':
                $user_id = filter_input(INPUT_POST, 'user_id', FILTER_VALIDATE_INT);
                if (empty($user_id)) {
                    throw new Exception("ID người dùng không hợp lệ.");
                }
                
                // Hàm này PHẢI TỒN TẠI (manage_users.php đã dùng)
                $user_to_delete = get_user_by_id($pdo, $user_id); 
                if (!$user_to_delete || $user_to_delete['role'] === 'admin') {
                     throw new Exception("Không thể xóa tài khoản Quản trị viên.");
                }

                // Hàm này PHẢI TỒN TẠI trong user_functions.php
                if (delete_user($pdo, $user_id)) {
                    $_SESSION['success_message'] = "Xóa giảng viên thành công!";
                    $response = ['status' => 'success', 'message' => 'Xóa giảng viên thành công!'];
                } else {
                    throw new Exception("Xóa thất bại. Người dùng có thể đang có lịch dạy.");
                }
                break;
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