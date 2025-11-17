<?php
// /handle/room_process.php
// ĐÃ NÂNG CẤP ĐỂ TRẢ VỀ JSON CHO AJAX

session_start();
require_once '../functions/db_connection.php';
require_once '../functions/auth.php';
require_once '../functions/room_functions.php';

require_role('admin');

// 1. Đặt phản hồi mặc định
$response = ['status' => 'error', 'message' => 'Hành động không hợp lệ.'];
$redirect_url = '../views/admin/manage_rooms.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $action = $_POST['action'] ?? '';
        $name = trim($_POST['name'] ?? '');
        $building = trim($_POST['building'] ?? '');
        $id = filter_input(INPUT_POST, 'room_id', FILTER_VALIDATE_INT);

        if (empty($name) && $action !== 'delete') {
            throw new Exception("Tên phòng không được để trống.");
        }
        if (empty($building) && $action !== 'delete' && $action !== 'edit') {
             // Cho phép edit chỉ tên
             if ($action === 'add') throw new Exception("Tòa nhà không được để trống.");
        }
        
        // Sửa lỗi: building trống khi edit
        if ($action === 'edit' && empty($building)) {
             throw new Exception("Tòa nhà không được để trống khi sửa.");
        }


        switch ($action) {
            case 'add':
                if (add_room($pdo, $name, $building)) {
                    $_SESSION['success_message'] = "Thêm phòng học thành công!";
                    $response = ['status' => 'success', 'message' => 'Thêm phòng học thành công!'];
                } else {
                    throw new Exception("Thêm phòng thất bại. Tên phòng có thể đã tồn tại.");
                }
                break;

            case 'edit':
                if (!$id) throw new Exception("ID phòng không hợp lệ.");
                if (update_room($pdo, $id, $name, $building)) {
                    $_SESSION['success_message'] = "Cập nhật phòng học thành công!";
                    $response = ['status' => 'success', 'message' => 'Cập nhật phòng học thành công!'];
                } else {
                    throw new Exception("Cập nhật phòng thất bại. Tên phòng có thể đã tồn tại.");
                }
                break;

            case 'delete':
                if (!$id) throw new Exception("ID phòng không hợp lệ.");
                if (delete_room($pdo, $id)) {
                    $_SESSION['success_message'] = "Xóa phòng học thành công!";
                    $response = ['status' => 'success', 'message' => 'Xóa phòng học thành công!'];
                } else {
                    throw new Exception("Xóa phòng thất bại. Phòng có thể đang được sử dụng trong một lịch trình.");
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