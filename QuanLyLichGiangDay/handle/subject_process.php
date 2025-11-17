<?php
// /handle/subject_process.php
// ĐÃ NÂNG CẤP ĐỂ XỬ LÝ faculty_id VÀ TRẢ VỀ JSON

session_start();
require_once '../functions/db_connection.php';
require_once '../functions/auth.php';
require_once '../functions/subject_functions.php';

require_role('admin');

// 1. Đặt phản hồi mặc định
$response = ['status' => 'error', 'message' => 'Hành động không hợp lệ.'];
$redirect_url = '../views/admin/manage_subject.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $action = $_POST['action'] ?? '';

        switch ($action) {
            case 'add':
                $subject_code = trim($_POST['subject_code']);
                $subject_name = trim($_POST['subject_name']);
                $credits = filter_input(INPUT_POST, 'credits', FILTER_VALIDATE_INT);
                $faculty_id = filter_input(INPUT_POST, 'faculty_id', FILTER_VALIDATE_INT); // Lấy faculty_id

                if (empty($subject_code) || empty($subject_name) || $credits === false || $credits <= 0) {
                    throw new Exception("Vui lòng điền đầy đủ và chính xác thông tin môn học.");
                }
                if (add_subject($pdo, $subject_code, $subject_name, $credits, $faculty_id)) { // Truyền faculty_id
                    $_SESSION['success_message'] = "Thêm môn học thành công!";
                    $response = ['status' => 'success', 'message' => 'Thêm môn học thành công!'];
                } else {
                    throw new Exception("Thêm môn học thất bại. Mã môn học có thể đã tồn tại.");
                }
                break;

            case 'edit':
                $id = $_POST['subject_id'];
                $subject_code = trim($_POST['subject_code']);
                $subject_name = trim($_POST['subject_name']);
                $credits = filter_input(INPUT_POST, 'credits', FILTER_VALIDATE_INT);
                $faculty_id = filter_input(INPUT_POST, 'faculty_id', FILTER_VALIDATE_INT); // Lấy faculty_id

                if (empty($id) || empty($subject_code) || empty($subject_name) || $credits === false || $credits <= 0) {
                    throw new Exception("Vui lòng điền đầy đủ và chính xác thông tin môn học.");
                }
                if (update_subject($pdo, $id, $subject_code, $subject_name, $credits, $faculty_id)) { // Truyền faculty_id
                    $_SESSION['success_message'] = "Cập nhật môn học thành công!";
                    $response = ['status' => 'success', 'message' => 'Cập nhật môn học thành công!'];
                } else {
                    throw new Exception("Cập nhật thất bại. Mã môn học có thể đã tồn tại.");
                }
                break;

            case 'delete':
                $id = $_POST['subject_id'];
                if (empty($id)) throw new Exception("ID môn học không hợp lệ.");
                
                if (delete_subject($pdo, $id)) {
                    $_SESSION['success_message'] = "Xóa môn học thành công!";
                    $response = ['status' => 'success', 'message' => 'Xóa môn học thành công!'];
                } else {
                    throw new Exception("Xóa môn học thất bại. Có thể môn học này đang được sử dụng trong lịch trình.");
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