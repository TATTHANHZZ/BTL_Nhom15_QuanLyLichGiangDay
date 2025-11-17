<?php
session_start();
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    require_once '../functions/db_connection.php';
    $full_name = trim($_POST['full_name']);
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);

    if (empty($full_name) || empty($username) || empty($email) || empty($password)) {
        $_SESSION['register_error'] = "Vui lòng điền đầy đủ các trường.";
        header("location: ../register.php");
        exit;
    }

    if ($password !== $confirm_password) {
        $_SESSION['register_error'] = "Mật khẩu xác nhận không khớp.";
        header("location: ../register.php");
        exit;
    }
    
    // Kiểm tra trùng lặp
    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = :username OR email = :email");
    $stmt->execute(['username' => $username, 'email' => $email]);
    if ($stmt->rowCount() > 0) {
        $_SESSION['register_error'] = "Tên đăng nhập hoặc Email đã tồn tại.";
        header("location: ../register.php");
        exit;
    }

    // THAY ĐỔI Ở ĐÂY: Không mã hóa mật khẩu
    $password_to_save = $password; 

    try {
        $sql = "INSERT INTO users (full_name, username, email, password, role) VALUES (:full_name, :username, :email, :password, 'lecturer')";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':full_name', $full_name);
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':password', $password_to_save); // Sử dụng mật khẩu thô
        
        if ($stmt->execute()) {
            $_SESSION['login_success'] = "Đăng ký thành công! Vui lòng đăng nhập.";
            header("location: ../login.php");
            exit;
        }
    } catch (PDOException $e) {
        $_SESSION['register_error'] = "Lỗi CSDL: " . $e->getMessage();
        header("location: ../register.php");
        exit;
    }
}
?>