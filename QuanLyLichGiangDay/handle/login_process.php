<?php
session_start();
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    require_once '../functions/db_connection.php';
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (empty($username) || empty($password)) {
        $_SESSION['login_error'] = "Vui lòng nhập đầy đủ thông tin.";
        header("location: ../login.php");
        exit;
    }

    try {
        $sql = "SELECT id, password, full_name, role FROM users WHERE username = :username";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(":username", $username, PDO::PARAM_STR);
        $stmt->execute();

        if ($stmt->rowCount() == 1) {
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            // PHƯƠNG PHÁP KIỂM TRA LINH HOẠT
            $login_success = false;

            // Cách 1: Kiểm tra mật khẩu đã hash (cho tài khoản mới)
            if (password_verify($password, $user['password'])) {
                $login_success = true;
            }
            // Cách 2: Kiểm tra mật khẩu plain text (cho tài khoản cũ như admin)
            else if ($password === $user['password']) {
                $login_success = true;

                // TỰ ĐỘNG NÂNG CẤP: Chuyển mật khẩu plain text sang hash
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $update_sql = "UPDATE users SET password = :password WHERE id = :id";
                $update_stmt = $pdo->prepare($update_sql);
                $update_stmt->bindParam(":password", $hashed_password, PDO::PARAM_STR);
                $update_stmt->bindParam(":id", $user['id'], PDO::PARAM_INT);
                $update_stmt->execute();
            }

            if ($login_success) {
                session_regenerate_id(true);
                $_SESSION["user_id"] = $user["id"];
                $_SESSION["full_name"] = $user["full_name"];
                $_SESSION["user_role"] = $user["role"];
                $_SESSION['login_time'] = date('Y-m-d H:i:s');

                // === SỬA LỖI: THÊM DÒNG NÀY ===
                // Buộc máy chủ lưu session ngay lập tức TRƯỚC KHI chuyển hướng
                session_write_close();
                // ==============================

                if ($user["role"] == 'admin') {
                    header("location: ../views/admin/dashboard.php");
                } else {
                    // Chuyển hướng đến dashboard của giảng viên
                    // (Nếu bạn muốn chuyển thẳng đến lịch, hãy đổi 'dashboard.php' thành 'my_schedule.php')
                    header("location: ../views/lecturer/dashboard.php");
                }
                exit;
            }
        }

        $_SESSION['login_error'] = "Tên đăng nhập hoặc mật khẩu không chính xác.";
        header("location: ../login.php");
        exit;
    } catch (PDOException $e) {
        $_SESSION['login_error'] = "Lỗi hệ thống: " . $e->getMessage();
        header("location: ../login.php");
        exit;
    }
} else {
    header("location: ../login.php");
    exit;
}
?>