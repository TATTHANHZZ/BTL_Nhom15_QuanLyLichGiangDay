<?php
// /views/admin/manage_classes.php
// ĐÃ NÂNG CẤP AJAX, SỬA LỖI PHÂN TRANG VÀ SỬA LỖI SCRIPT

require_once '../../functions/auth.php';
require_once '../../functions/db_connection.php';
require_once '../../functions/class_functions.php';
require_once '../../functions/pagination_functions.php';
require_once '../../functions/faculty_functions.php';
require_role('admin');

$faculty_filter = $_GET['faculty_filter'] ?? null;
$all_faculties = get_all_faculties($pdo);

// === LOGIC PHÂN TRANG ===
$items_per_page = 10;
$current_page = (int)($_GET['page'] ?? 1);
$total_classes = count_all_classes($pdo, $faculty_filter);
$total_pages = (int)ceil($total_classes / $items_per_page);
$total_pages = $total_pages > 0 ? $total_pages : 1;
if ($current_page > $total_pages) { $current_page = $total_pages; }
if ($current_page < 1) { $current_page = 1; }
$offset = ($current_page - 1) * $items_per_page;
$classes = get_classes_paginated($pdo, $items_per_page, $offset, $faculty_filter);

$page_title = "Quản Lý Lớp Học";

// === AJAX CHECK ===
$is_ajax_request = isset($_GET['ajax']) && $_GET['ajax'] == '1';
if (!$is_ajax_request) {
    require_once '../_templates/_header.php';
    require_once '../_templates/_sidebar_admin.php';
}
// === END AJAX CHECK ===
?>

<div class="main-content">

    <style>
        .filter-form { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; align-items: flex-end; padding: 20px; background-color: var(--background-color); border-radius: 8px; margin-bottom: 20px;}
        .filter-form .form-group { margin-bottom: 0; }
        .filter-form .btn-group { display: flex; gap: 10px; }
        @media (max-width: 768px) { .filter-form { grid-template-columns: 1fr; } }
    </style>

    <div class="page-header">
        <h1><i class="fa-solid fa-school"></i> <?php echo htmlspecialchars($page_title ?? 'Quản Lý Lớp Học'); ?></h1>
        <p>Thêm, sửa, xóa các lớp học trong hệ thống.</p>
    </div>

    <?php if (isset($_SESSION['success_message'])): ?>
        <div class="alert alert-success"><?php echo $_SESSION['success_message']; unset($_SESSION['success_message']); ?></div>
    <?php endif; ?>
    <?php if (isset($_SESSION['error_message'])): ?>
        <div class="alert alert-danger"><?php echo $_SESSION['error_message']; unset($_SESSION['error_message']); ?></div>
    <?php endif; ?>

    <div class="card">
        <div class="card-header">
            <h2><i class="fa-solid fa-list-ul"></i> Danh Sách Lớp</h2>
            <button type="button" class="btn btn-primary" onclick="openAddModal()">
                <i class="fa-solid fa-plus"></i> Thêm Lớp Mới
            </button>
        </div>
        <div class="card-body">

            <form action="manage_classes.php" method="get" class="filter-form">
                <div class="form-group">
                    <label>Lọc theo Khoa</label>
                    <select name="faculty_filter" class="form-control">
                        <option value="">-- Tất cả Khoa --</option>
                        <?php foreach ($all_faculties as $faculty): ?>
                            <option value="<?php echo $faculty['id']; ?>" <?php echo ($faculty_filter == $faculty['id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($faculty['name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group btn-group">
                    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-filter"></i> Lọc</button>
                    <a href="manage_classes.php" class="btn btn-secondary"><i class="fa-solid fa-times"></i> Xóa Lọc</a>
                </div>
            </form>

            <table class="data-table" style="margin-top: 20px;">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Tên Lớp</th>
                        <th>Thuộc Khoa</th>
                        <th style="width: 120px;">Hành Động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($classes)): ?>
                        <tr><td colspan="4" style="text-align: center;">Không tìm thấy lớp học nào.</td></tr>
                    <?php else: ?>
                        <?php foreach ($classes as $class): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($class['id']); ?></td>
                                <td><?php echo htmlspecialchars($class['name']); ?></td>
                                <td><?php echo htmlspecialchars($class['faculty_name']); ?></td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-icon btn-edit"
                                        onclick='openEditModal(<?php echo json_encode($class); ?>)'>
                                        <span class="btn-text">Sửa</span>
                                    </button>
                                    <form action="/Demo2.2/handle/class_process.php" method="post" style="display:inline;">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="class_id" value="<?php echo $class['id']; ?>">
                                        <button type="submit" class="btn btn-sm btn-icon btn-delete">
                                            <span class="btn-text">Xóa</span>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>

            <?php 
            // === SỬA LỖI PHÂN TRANG AJAX (BẮT ĐẦU) ===
            $original_get = $_GET; 
            if (isset($_GET['ajax'])) {
                unset($_GET['ajax']);
            }
            
            echo render_pagination_controls($current_page, $total_pages, 'manage_classes.php'); 
            
            $_GET = $original_get; 
            // === SỬA LỖI PHÂN TRANG AJAX (KẾT THÚC) ===
            ?>
        </div>
    </div>
</div> 

<div id="addModal" class="modal">
    <div class="modal-content">
        <span class="close-btn" onclick="closeAddModal()">&times;</span>
        <h2><i class="fa-solid fa-plus"></i> Thêm Lớp Mới</h2>
        <div class="card-body" style="padding: 0; padding-top: 20px;">
            <form action="/Demo2.2/handle/class_process.php" method="post">
                <input type="hidden" name="action" value="add">
                <div class="form-group">
                    <label for="add_name">Tên Lớp (*)</label>
                    <input type="text" id="add_name" name="name" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="add_faculty_id">Thuộc Khoa (*)</label>
                    <select id="add_faculty_id" name="faculty_id" class="form-control" required>
                        <option value="">-- Chọn Khoa --</option>
                        <?php foreach ($all_faculties as $faculty): ?>
                            <option value="<?php echo $faculty['id']; ?>"><?php echo htmlspecialchars($faculty['name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Thêm</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div id="editModal" class="modal">
    <div class="modal-content">
        <span class="close-btn" onclick="closeEditModal()">&times;</span>
        <h2><i class="fa-solid fa-pen-to-square"></i> Chỉnh Sửa Lớp</h2>
        <div class="card-body" style="padding: 0; padding-top: 20px;">
            <form action="/Demo2.2/handle/class_process.php" method="post">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" id="edit_class_id" name="class_id">
                <div class="form-group">
                    <label for="edit_name">Tên Lớp (*)</label>
                    <input type="text" id="edit_name" name="name" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="edit_faculty_id">Thuộc Khoa (*)</label>
                    <select id="edit_faculty_id" name="faculty_id" class="form-control" required>
                        <option value="">-- Chọn Khoa --</option>
                        <?php foreach ($all_faculties as $faculty): ?>
                            <option value="<?php echo $faculty['id']; ?>"><?php echo htmlspecialchars($faculty['name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-save"></i> Lưu Thay Đổi</button>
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
    
    window.openEditModal = function(classData) {
        if(editModal) {
            document.getElementById('edit_class_id').value = classData.id;
            document.getElementById('edit_name').value = classData.name;
            document.getElementById('edit_faculty_id').value = classData.faculty_id;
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