<?php
// /handle/semester_process.php
// ĐÃ NÂNG CẤP ĐỂ TRẢ VỀ JSON CHO AJAX

session_start();
require_once '../functions/db_connection.php';
require_once '../functions/auth.php';
require_once '../functions/semester_functions.php';

require_role('admin');

// 1. Đặt phản hồi mặc định
$response = ['status' => 'error', 'message' => 'Hành động không hợp lệ.'];
// Redirect mặc định (chỉ dùng nếu không phải AJAX)
$redirect_url = '../views/admin/manage_semesters.php'; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $action = $_POST['action'] ?? '';

        switch ($action) {
            case 'add':
                $name = trim($_POST['name']);
                $start_date = $_POST['start_date'];
                $end_date = $_POST['end_date'];

                if (empty($name) || empty($start_date) || empty($end_date)) {
                    throw new Exception("Vui lòng điền đầy đủ thông tin.");
                }
                
                if (strtotime($start_date) >= strtotime($end_date)) {
                    throw new Exception("Ngày bắt đầu phải sớm hơn ngày kết thúc.");
                }
                
                if (add_semester($pdo, $name, $start_date, $end_date)) {
                    $_SESSION['success_message'] = "Thêm học kỳ thành công!";
                    $response = ['status' => 'success', 'message' => 'Thêm học kỳ thành công!'];
                } else {
                    throw new Exception("Thêm học kỳ thất bại. Tên học kỳ có thể đã tồn tại.");
                }
                break;

            case 'edit': // THÊM CHỨC NĂNG SỬA
                $id = filter_input(INPUT_POST, 'semester_id', FILTER_VALIDATE_INT);
                $name = trim($_POST['name']);
                $start_date = $_POST['start_date'];
                $end_date = $_POST['end_date'];

                if (empty($id) || empty($name) || empty($start_date) || empty($end_date)) {
                    throw new Exception("Vui lòng điền đầy đủ thông tin.");
                }
                if (strtotime($start_date) >= strtotime($end_date)) {
                    throw new Exception("Ngày bắt đầu phải sớm hơn ngày kết thúc.");
                }

                if (update_semester($pdo, $id, $name, $start_date, $end_date)) { 
                    $_SESSION['success_message'] = "Cập nhật học kỳ thành công!";
                    $response = ['status' => 'success', 'message' => 'Cập nhật học kỳ thành công!'];
                } else {
                    throw new Exception("Cập nhật học kỳ thất bại.");
                }
                break;

            case 'delete': // THÊM CHỨC NĂNG XÓA
                $id = filter_input(INPUT_POST, 'semester_id', FILTER_VALIDATE_INT);
                if (empty($id)) {
                    throw new Exception("ID học kỳ không hợp lệ.");
                }
                
                $semester = get_semester_by_id($pdo, $id); 
                if ($semester && $semester['is_active']) {
                    throw new Exception("Không thể xóa học kỳ đang hoạt động.");
                }

                if (delete_semester($pdo, $id)) { 
                    $_SESSION['success_message'] = "Xóa học kỳ thành công!";
                    $response = ['status' => 'success', 'message' => 'Xóa học kỳ thành công!'];
                } else {
                    throw new Exception("Xóa học kỳ thất bại. Học kỳ có thể đang được sử dụng.");
                }
                break;

            case 'set_active':
                $id = filter_input(INPUT_POST, 'semester_id', FILTER_VALIDATE_INT);
                if (!$id) {
                    throw new Exception("ID học kỳ không hợp lệ.");
                }

                if (set_active_semester($pdo, $id)) {
                    $_SESSION['success_message'] = "Kích hoạt học kỳ thành công!";
                    $response = ['status' => 'success', 'message' => 'Kích hoạt học kỳ thành công!'];
                    // SỬA LỖI 404: Đổi đường dẫn thành tương đối từ thư mục admin
                    $redirect_url = 'manage_schedule.php';
                } else {
                    throw new Exception("Kích hoạt học kỳ thất bại.");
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
    $response['redirect_url'] = $redirect_url; 
    echo json_encode($response);
    exit();
}

// 3. Nếu không phải AJAX, redirect như cũ
header("Location: " . $redirect_url);
exit();
?>