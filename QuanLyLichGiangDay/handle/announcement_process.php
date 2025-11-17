<?php
session_start();
require_once '../functions/db_connection.php';
require_once '../functions/auth.php';
require_once '../functions/announcement_functions.php';

require_role('admin');

// 1. Đặt phản hồi mặc định
$response = ['status' => 'error', 'message' => 'Hành động không hợp lệ.'];
$redirect_url = '../views/admin/manage_announcements.php';

// === THÊM MỚI: XỬ LÝ AJAX VIEW (GET) ===
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['action']) && $_GET['action'] === 'view') {
    $id = filter_input(INPUT_GET, 'announcement_id', FILTER_VALIDATE_INT);
    
    if (!$id) {
        $response['message'] = "ID thông báo không hợp lệ.";
    } else {
        // Hàm này cần tồn tại trong announcement_functions.php
        $announcement = get_announcement_with_recipient_by_id($pdo, $id); 
        if ($announcement) {
            $response = ['status' => 'success', 'announcement' => $announcement];
        } else {
            $response['message'] = "Không tìm thấy thông báo.";
        }
    }
    
    // Luôn trả về JSON nếu là request 'view'
    header('Content-Type: application/json');
    echo json_encode($response);
    exit();
}
// === KẾT THÚC XỬ LÝ AJAX VIEW (GET) ===


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
// ... (PHẦN XỬ LÝ POST CHO CREATE VÀ DELETE GIỮ NGUYÊN) ...
    $action = $_POST['action'] ?? '';

    try {
        if ($action === 'create') {
            $title = trim($_POST['title']);
            $content = trim($_POST['content']);
            $author_id = $_SESSION['user_id'];

            if (empty($title) || empty($content)) {
                throw new Exception("Vui lòng nhập đầy đủ tiêu đề và nội dung.");
            }
            if (create_announcement($pdo, $author_id, $title, $content)) {
                $_SESSION['success_message'] = "Đăng thông báo thành công!";
                $response = ['status' => 'success', 'message' => 'Đăng thông báo thành công!'];
            } else {
                throw new Exception("Đăng thông báo thất bại.");
            }
        } elseif ($action === 'delete') {
            $id = filter_input(INPUT_POST, 'announcement_id', FILTER_VALIDATE_INT);
            if (!$id) {
                throw new Exception("ID thông báo không hợp lệ.");
            }
            if (delete_announcement($pdo, $id)) {
                $_SESSION['success_message'] = "Xóa thông báo thành công!";
                $response = ['status' => 'success', 'message' => 'Xóa thông báo thành công!'];
            } else {
                throw new Exception("Xóa thông báo thất bại.");
            }
        }
    } catch (Exception $e) {
        $_SESSION['error_message'] = $e->getMessage();
        $response['message'] = $e->getMessage();
    }
}

// 2. Kiểm tra nếu là AJAX POST thì trả về JSON
if (isset($_POST['ajax']) && $_POST['ajax'] == '1') {
    header('Content-Type: application/json');
    echo json_encode($response);
    exit();
}

// 3. Nếu không phải AJAX, redirect như cũ
header("Location: " . $redirect_url);
exit();
?>