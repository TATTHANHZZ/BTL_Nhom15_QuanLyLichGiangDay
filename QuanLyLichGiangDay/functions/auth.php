<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function require_login() {
    if (!isset($_SESSION['user_id'])) {
        header('Location: ../../login.php');
        exit;
    }
}

function require_role($role) {
    require_login();
    if ($_SESSION['user_role'] !== $role) {
        // Chỉnh sửa: Điều hướng về trang login/home thay vì logout nếu role không đúng
        header('Location: ../../login.php'); 
        exit;
    }
}
?>