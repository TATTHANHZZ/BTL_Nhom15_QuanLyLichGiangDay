<?php
// /views/admin/manage_users.php
// ĐÃ SỬA LỖI SCRIPT KHI CHUYỂN TRANG VÀ LỖI PHÂN TRANG

require_once '../../functions/auth.php';
require_once '../../functions/db_connection.php';
require_once '../../functions/user_functions.php';
require_once '../../functions/faculty_functions.php'; 
require_once '../../functions/pagination_functions.php';
require_role('admin');

// === LOGIC PHÂN TRANG & TÌM KIẾM ===
$items_per_page = 10;
$current_page = (int)($_GET['page'] ?? 1);
$search_term = $_GET['search'] ?? ''; 

$total_lecturers = count_all_lecturers($pdo, $search_term); 
$total_pages = (int)ceil($total_lecturers / $items_per_page);
$total_pages = $total_pages > 0 ? $total_pages : 1; 

if ($current_page > $total_pages) { $current_page = $total_pages; }
if ($current_page < 1) { $current_page = 1; } 

$offset = ($current_page - 1) * $items_per_page;

$lecturers = get_all_lecturers_paginated($pdo, $items_per_page, $offset, $search_term);
// === KẾT THÚC LOGIC ===

$admins = get_all_admins($pdo);
$faculties = get_all_faculties($pdo);

$page_title = "Quản Lý Người Dùng";

// === AJAX CHECK ===
$is_ajax_request = isset($_GET['ajax']) && $_GET['ajax'] == '1';
if (!$is_ajax_request) {
    require_once '../_templates/_header.php';
    require_once '../_templates/_sidebar_admin.php';
}
// === END AJAX CHECK ===
?>

<div class="main-content">
    <div class="page-header">
        <h1><i class="fa-solid fa-users"></i> <?php echo htmlspecialchars($page_title ?? 'Quản Lý Người Dùng'); ?></h1>
        <p>Thêm, sửa, xóa tài khoản Giảng viên và xem tài khoản Quản trị viên.</p>
    </div>

    <?php if (isset($_SESSION['success_message'])): ?>
        <div class="alert alert-success" role="alert"><?php echo $_SESSION['success_message']; unset($_SESSION['success_message']); ?></div>
    <?php endif; ?>
    <?php if (isset($_SESSION['error_message'])): ?>
        <div class="alert alert-danger" role="alert"><?php echo $_SESSION['error_message']; unset($_SESSION['error_message']); ?></div>
    <?php endif; ?>

    <div class="card">
        <div class="card-header">
            <h2><i class="fa-solid fa-user-shield"></i> Danh Sách Quản Trị Viên</h2>
        </div>
        <div class="card-body">
            <table class="data-table">
                <thead><tr><th>ID</th><th>Tên Đăng Nhập</th><th>Họ và Tên</th><th>Email</th><th>Vai Trò</th></tr></thead>
                <tbody>
                    <?php foreach ($admins as $admin): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($admin['id']); ?></td>
                            <td><?php echo htmlspecialchars($admin['username']); ?></td>
                            <td><?php echo htmlspecialchars($admin['full_name']); ?></td>
                            <td><?php echo htmlspecialchars($admin['email']); ?></td>
                            <td><span class="badge badge-admin">Admin</span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <small style="display: block; margin-top: 15px;"><i>Tài khoản Quản Trị Viên không thể bị sửa hoặc xóa từ giao diện này.</i></small>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h2><i class="fa-solid fa-list-ul"></i> Danh Sách Giảng Viên</h2>
            <button type="button" class="btn btn-primary" onclick="openAddModal()">
                <i class="fa-solid fa-user-plus"></i> Thêm Giảng Viên Mới
            </button>
        </div>
        <div class="card-body">
            <form action="manage_users.php" method="get" style="display: flex; gap: 10px; margin-bottom: 20px;">
                <input type="text" name="search" class="form-control" placeholder="Tìm theo tên, email, username..." value="<?php echo htmlspecialchars($search_term); ?>" style="flex-grow: 1;">
                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-search"></i> Tìm</button>
                <a href="manage_users.php" class="btn btn-secondary"><i class="fa-solid fa-times"></i> Xóa tìm</a>
            </form>

            <table class="data-table">
                <thead>
                    <tr><th>ID</th><th>Tên Đăng Nhập</th><th>Họ và Tên</th><th>Email</th><th>Khoa</th><th style="width: 120px;">Hành Động</th></tr>
                </thead>
                <tbody>
                    <?php if (empty($lecturers)): ?>
                        <tr><td colspan="6" style="text-align: center;">Không tìm thấy giảng viên nào.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($lecturers as $user): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($user['id']); ?></td>
                            <td><?php echo htmlspecialchars($user['username']); ?></td>
                            <td><?php echo htmlspecialchars($user['full_name']); ?></td>
                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                            <td><?php echo htmlspecialchars($user['faculty_name'] ?? 'N/A'); ?></td>
                            <td>
                                <button type="button" class="btn btn-sm btn-icon btn-edit"
                                    onclick='openEditModal(<?php echo json_encode(get_user_by_id($pdo, $user["id"])); ?>)'>
                                    <span class="btn-text">Sửa</span>
                                </button>
                                <form action="../../handle/user_process.php" method="post" style="display:inline;">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                    <button type="submit" class="btn btn-sm btn-icon btn-delete">
                                        <span class="btn-text">Xóa</span>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            
            <?php 
            // === SỬA LỖI PHÂN TRANG AJAX (BẮT ĐẦU) ===
            // Lưu lại $_GET gốc
            $original_get = $_GET; 
            // Tạm thời xóa 'ajax' khỏi $_GET
            // để hàm render_pagination_controls không thêm nó vào link
            if (isset($_GET['ajax'])) {
                unset($_GET['ajax']);
            }
            
            echo render_pagination_controls($current_page, $total_pages, 'manage_users.php'); 
            
            // Khôi phục lại $_GET
            $_GET = $original_get; 
            // === SỬA LỖI PHÂN TRANG AJAX (KẾT THÚC) ===
            ?>
        </div>
    </div>
</div> 

<div id="addModal" class="modal">
    <div class="modal-content large">
        <span class="close-btn" onclick="closeAddModal()">&times;</span>
        <h2><i class="fa-solid fa-user-plus"></i> Thêm Giảng Viên Mới</h2>
        <div class="card-body" style="padding: 0; padding-top: 20px;">
            <form action="../../handle/user_process.php" method="post" id="addUserForm">
                <input type="hidden" name="action" value="add">
                <input type="hidden" name="role" value="lecturer">
                <div class="form-grid-3">
                    <div class="form-group"><label>Tên đăng nhập (*)</label><input type="text" name="username" class="form-control" required></div>
                    <div class="form-group"><label>Mật khẩu (*)</label><input type="password" name="password" class="form-control" required></div>
                    <div class="form-group"><label>Họ và Tên (*)</label><input type="text" name="full_name" class="form-control" required></div>
                    <div class="form-group"><label>Email (*)</label><input type="email" name="email" class="form-control" required></div>
                    <div class="form-group"><label for="add_faculty_id">Khoa (*)</label><select id="add_faculty_id" name="faculty_id" class="form-control" required><option value="">-- Chọn Khoa --</option><?php foreach ($faculties as $faculty): ?><option value="<?php echo $faculty['id']; ?>"><?php echo htmlspecialchars($faculty['name']); ?></option><?php endforeach; ?></select></div>
                    <div class="form-group"><label>Số điện thoại</label><input type="text" name="phone" class="form-control"></div>
                </div>
                <div class="form-grid-2">
                    <div class="form-group"><label>Văn phòng</label><input type="text" name="office_location" class="form-control"></div>
                    <div class="form-group"><label>Tiểu sử / Ghi chú</label><textarea name="bio" rows="3" class="form-control"></textarea></div>
                </div>
                <div class="form-actions"><button type="submit" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Thêm Giảng Viên</button></div>
            </form>
        </div>
    </div>
</div>

<div id="editUserModal" class="modal">
    <div class="modal-content large">
        <span class="close-btn" onclick="closeEditModal()">&times;</span>
        <h2><i class="fa-solid fa-pen-to-square"></i> Chỉnh Sửa Giảng Viên</h2>
        <div class="card-body" style="padding: 0; padding-top: 20px;">
            <form action="../../handle/user_process.php" method="post">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" id="edit_user_id" name="user_id">
                <div class="form-grid-2">
                    <div class="form-group"><label>Họ và Tên (*)</label><input type="text" id="edit_full_name" name="full_name" class="form-control" required></div>
                    <div class="form-group"><label>Email (*)</label><input type="email" id="edit_email" name="email" class="form-control" required></div>
                    <div class="form-group"><label for="edit_faculty_id">Khoa (*)</label><select id="edit_faculty_id" name="faculty_id" class="form-control" required><option value="">-- Chọn Khoa --</option><?php foreach ($faculties as $faculty): ?><option value="<?php echo $faculty['id']; ?>"><?php echo htmlspecialchars($faculty['name']); ?></option><?php endforeach; ?></select></div>
                    <div class="form-group"><label>Số điện thoại</label><input type="text" id="edit_phone" name="phone" class="form-control"></div>
                    <div class="form-group"><label>Văn phòng</label><input type="text" id="edit_office_location" name="office_location" class="form-control"></div>
                </div>
                <div class="form-group"><label>Tiểu sử / Ghi chú</label><textarea id="edit_bio" name="bio" rows="3" class="form-control"></textarea></div>
                <div class="form-group"><label>Mật khẩu mới (Bỏ trống nếu không đổi)</label><input type="password" id="edit_password" name="password" class="form-control" placeholder="••••••••"></div>
                <div class="form-actions"><button type="submit" class="btn btn-primary"><i class="fa-solid fa-save"></i> Lưu Thay Đổi</button></div>
            </form>
        </div>
    </div>
</div>

<script>
(function() {
    // Đặt biến const bên trong này để chúng không bị "đã khai báo"
    const addModal = document.getElementById('addModal');
    const editModal = document.getElementById('editUserModal');
    
    // Gán vào 'window' để đảm bảo phạm vi toàn cục
    window.openAddModal = function() { if (addModal) addModal.style.display = 'block'; }
    window.closeAddModal = function() { if (addModal) addModal.style.display = 'none'; }
    window.closeEditModal = function() { if (editModal) editModal.style.display = 'none'; }

    window.openEditModal = function(user) {
        if (!user || !editModal) {
            console.error("Không thể mở modal: Dữ liệu người dùng bị lỗi hoặc không tìm thấy modal.");
            return; 
        }
        
        try {
            document.getElementById('edit_user_id').value = user.id;
            document.getElementById('edit_full_name').value = user.full_name;
            document.getElementById('edit_email').value = user.email;
            document.getElementById('edit_phone').value = user.phone;
            document.getElementById('edit_office_location').value = user.office_location;
            document.getElementById('edit_bio').value = user.bio;
            document.getElementById('edit_faculty_id').value = user.faculty_id || '';
            document.getElementById('edit_password').value = ''; 
            
            editModal.style.display = 'block';
        } catch (e) {
            console.error("Lỗi khi gán giá trị cho modal:", e);
        }
    }
    
    // Gán sự kiện click cho modal (để đóng khi bấm ra ngoài)
    if (addModal) {
        addModal.addEventListener('click', function(event) {
            if (event.target === addModal) {
                closeAddModal();
            }
        });
    }
    
    if (editModal) {
        editModal.addEventListener('click', function(event) {
            if (event.target === editModal) {
                closeEditModal();
            }
        });
    }
})(); // <--- Dấu ngoặc này thực thi hàm ngay lập tức
</script>

<?php
// === AJAX CHECK ===
if (!$is_ajax_request) {
    require_once '../_templates/_footer.php';
}
// === END AJAX CHECK ===
?>