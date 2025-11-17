<?php
session_start();
require_once '../functions/db_connection.php';
require_once '../functions/auth.php';
require_once '../functions/user_functions.php';

// Chỉ cho phép người đã đăng nhập (cả admin và giảng viên đều có thể có hồ sơ)
require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $user_id = $_SESSION['user_id'];

    switch ($action) {
        case 'update_details':
            $full_name = trim($_POST['full_name']);
            $email = trim($_POST['email']);
            $phone = trim($_POST['phone']);
            $office_location = trim($_POST['office_location']);
            $bio = trim($_POST['bio']);

            if (empty($full_name) || empty($email)) {
                $_SESSION['error_message'] = "Họ tên và Email là bắt buộc.";
            } else {
                $result = lecturer_update_profile($pdo, $user_id, $full_name, $email, $phone, $office_location, $bio);
                if ($result === true) {
                    $_SESSION['success_message'] = "Cập nhật hồ sơ thành công!";
                    // Cập nhật lại tên trong session nếu có thay đổi
                    $_SESSION['full_name'] = $full_name;
                } elseif ($result === 'email_exists') {
                    $_SESSION['error_message'] = "Email này đã được sử dụng bởi một tài khoản khác.";
                } else {
                    $_SESSION['error_message'] = "Cập nhật hồ sơ thất bại.";
                }
            }
            break;

        case 'change_password':
            $current_password = $_POST['current_password'];
            $new_password = $_POST['new_password'];
            $confirm_password = $_POST['confirm_password'];

            if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
                $_SESSION['error_message'] = "Vui lòng điền đầy đủ các trường mật khẩu.";
            } elseif (strlen($new_password) < 6) {
                $_SESSION['error_message'] = "Mật khẩu mới phải có ít nhất 6 ký tự.";
            } elseif ($new_password !== $confirm_password) {
                $_SESSION['error_message'] = "Mật khẩu mới và xác nhận mật khẩu không khớp.";
            } else {
                $result = lecturer_change_password($pdo, $user_id, $current_password, $new_password);
                if ($result === true) {
                    $_SESSION['success_message'] = "Đổi mật khẩu thành công!";
                } elseif ($result === 'invalid_password') {
                    $_SESSION['error_message'] = "Mật khẩu hiện tại không chính xác.";
                } else {
                    $_SESSION['error_message'] = "Đổi mật khẩu thất bại.";
                }
            }
            break;
    }
}

// Quay lại trang hồ sơ sau khi xử lý
header("Location: ../views/lecturer/my_profile.php");
exit();
?>