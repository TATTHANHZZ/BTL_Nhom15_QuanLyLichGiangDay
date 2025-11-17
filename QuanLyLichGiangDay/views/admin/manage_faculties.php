<?php
// /views/admin/manage_faculties.php
// ĐÃ NÂNG CẤP AJAX, SỬA LỖI PHÂN TRANG VÀ SỬA LỖI SCRIPT

require_once '../../functions/auth.php';
require_once '../../functions/db_connection.php';
require_once '../../functions/faculty_functions.php';
require_once '../../functions/pagination_functions.php';
require_role('admin');

// === LOGIC PHÂN TRANG ===
$items_per_page = 10;
$current_page = (int)($_GET['page'] ?? 1);

$total_faculties = count_all_faculties($pdo);
$total_pages = (int)ceil($total_faculties / $items_per_page);
$total_pages = $total_pages > 0 ? $total_pages : 1;

if ($current_page > $total_pages) { $current_page = $total_pages; }
if ($current_page < 1) { $current_page = 1; }

$offset = ($current_page - 1) * $items_per_page;
// === KẾT THÚC LOGIC ===

$faculties = get_faculties_paginated($pdo, $items_per_page, $offset);
$page_title = "Quản Lý Khoa";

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
        <h1><i class="fa-solid fa-building-columns"></i> <?php echo htmlspecialchars($page_title ?? 'Quản Lý Khoa'); ?></h1>
        <p>Thêm, sửa hoặc xóa các khoa trong hệ thống.</p>
    </div>

    <?php if (isset($_SESSION['success_message'])): ?>
        <div class="alert alert-success"><?php echo $_SESSION['success_message']; unset($_SESSION['success_message']); ?></div>
    <?php endif; ?>
    <?php if (isset($_SESSION['error_message'])): ?>
        <div class="alert alert-danger"><?php echo $_SESSION['error_message']; unset($_SESSION['error_message']); ?></div>
    <?php endif; ?>

    <div class="card">
        <div class="card-header">
            <h2><i class="fa-solid fa-list-ul"></i> Danh Sách Khoa</h2>
            <button type="button" class="btn btn-primary" onclick="openAddModal()">
                <i class="fa-solid fa-plus"></i> Thêm Khoa Mới
            </button>
        </div>
        <div class="card-body">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Tên Khoa</th>
                        <th style="width: 120px;">Hành Động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($faculties)): ?>
                        <tr><td colspan="3" style="text-align: center;">Không có khoa nào.</td></tr>
                    <?php endif; ?>

                    <?php foreach ($faculties as $faculty): ?>
                        <tr>
                            <td><?php echo $faculty['id']; ?></td>
                            <td><?php echo htmlspecialchars($faculty['name']); ?></td>
                            <td>
                                <button type="button" class="btn btn-sm btn-icon btn-edit"
                                    onclick="openEditModal(<?php echo $faculty['id']; ?>, '<?php echo htmlspecialchars(addslashes($faculty['name'])); ?>')">
                                    <span class="btn-text">Sửa</span>
                                </button>
                                <form action="../../handle/faculty_process.php" method="post" style="display:inline;">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="faculty_id" value="<?php echo $faculty['id']; ?>">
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
            $original_get = $_GET; 
            if (isset($_GET['ajax'])) {
                unset($_GET['ajax']);
            }
            
            echo render_pagination_controls($current_page, $total_pages, 'manage_faculties.php'); 
            
            $_GET = $original_get; 
            // === SỬA LỖI PHÂN TRANG AJAX (KẾT THÚC) ===
            ?>

        </div>
    </div>
</div>

<div id="addModal" class="modal">
    <div class="modal-content">
        <span class="close-btn" onclick="closeAddModal()">&times;</span>
        <h2><i class="fa-solid fa-plus-square"></i> Thêm Khoa Mới</h2>
        <div class="card-body" style="padding: 0; padding-top: 20px;">
            <form action="../../handle/faculty_process.php" method="post">
                <input type="hidden" name="action" value="add">
                <div class="form-group">
                    <label for="name">Tên Khoa (*)</label>
                    <input type="text" name="name" class="form-control" required placeholder="Ví dụ: Công nghệ Thông tin">
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-plus"></i> Thêm Khoa
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<div id="editModal" class="modal">
    <div class="modal-content">
        <span class="close-btn" onclick="closeEditModal()">&times;</span>
        <h2><i class="fa-solid fa-pen-to-square"></i> Chỉnh Sửa Tên Khoa</h2>
        <div class="card-body" style="padding: 0; padding-top: 20px;">
            <form action="../../handle/faculty_process.php" method="post">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" id="edit_faculty_id" name="faculty_id">
                <div class="form-group">
                    <label for="edit_name">Tên Khoa</label>
                    <input type="text" id="edit_name" name="name" class="form-control" required>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-save"></i> Lưu Thay Đổi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
(function() {
    const addModal = document.getElementById('addModal');
    const editModal = document.getElementById('editModal');
    
    window.openAddModal = function() { if(addModal) addModal.style.display = 'block'; }
    window.closeAddModal = function() { if(addModal) addModal.style.display = 'none'; }
    
    window.openEditModal = function(id, name) {
        if(editModal) {
            document.getElementById('edit_faculty_id').value = id;
            document.getElementById('edit_name').value = name;
            editModal.style.display = 'block';
        }
    }
    window.closeEditModal = function() { if(editModal) editModal.style.display = 'none'; }

    // Gán sự kiện click ra ngoài cho cả 2 modal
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

    // Gán sự kiện cho các nút X (vì onclick nằm trên span)
    const addCloseBtn = addModal ? addModal.querySelector('.close-btn') : null;
    const editCloseBtn = editModal ? editModal.querySelector('.close-btn') : null;
    if(addCloseBtn) addCloseBtn.onclick = closeAddModal;
    if(editCloseBtn) editCloseBtn.onclick = closeEditModal;
})();
</script>

<?php
// === AJAX CHECK ===
if (!$is_ajax_request) {
    require_once '../_templates/_footer.php';
}
// === END AJAX CHECK ===
?>