<?php
// /views/admin/manage_semesters.php
// ĐÃ SỬA LỖI: XÓA ONSUBMIT KHỎI FORM ĐỂ TRÁNH LẶP CONFIRM

require_once '../../functions/auth.php';
require_once '../../functions/db_connection.php';
require_once '../../functions/semester_functions.php';
require_once '../../functions/pagination_functions.php';
require_role('admin');

// === LOGIC PHÂN TRANG ===
$items_per_page = 10;
$current_page = (int)($_GET['page'] ?? 1);

$total_semesters = count_all_semesters($pdo);
$total_pages = (int)ceil($total_semesters / $items_per_page);
$total_pages = $total_pages > 0 ? $total_pages : 1;

if ($current_page > $total_pages) { $current_page = $total_pages; }
if ($current_page < 1) { $current_page = 1; }

$offset = ($current_page - 1) * $items_per_page;
// === KẾT THÚC LOGIC ===

$semesters = get_semesters_paginated($pdo, $items_per_page, $offset);

$page_title = "Quản Lý Học Kỳ";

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
        <h1><i class="fa-solid fa-graduation-cap"></i> <?php echo htmlspecialchars($page_title ?? 'Quản Lý Học Kỳ'); ?></h1>
        <p>Thêm và kích hoạt các học kỳ trong năm.</p>
    </div>

    <?php if (isset($_SESSION['success_message'])): ?>
        <div class="alert alert-success"><?php echo $_SESSION['success_message']; unset($_SESSION['success_message']); ?></div>
    <?php endif; ?>
    <?php if (isset($_SESSION['error_message'])): ?>
        <div class="alert alert-danger"><?php echo $_SESSION['error_message']; unset($_SESSION['error_message']); ?></div>
    <?php endif; ?>

    <div class="card">
        <div class="card-header">
            <h2><i class="fa-solid fa-list-ul"></i> Danh Sách Học Kỳ</h2>
            <button type="button" class="btn btn-primary" onclick="openAddModal()">
                <i class="fa-solid fa-plus"></i> Thêm Học Kỳ Mới
            </button>
        </div>
        <div class="card-body">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Tên Học Kỳ</th>
                        <th>Thời Gian</th>
                        <th>Trạng Thái</th>
                        <th style="width: 150px;">Hành Động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($semesters)): ?>
                        <tr><td colspan="4" style="text-align: center;">Không có học kỳ nào.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($semesters as $semester): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($semester['name']); ?></td>
                            <td><?php echo date('d/m/Y', strtotime($semester['start_date'])); ?> -
                                <?php echo date('d/m/Y', strtotime($semester['end_date'])); ?>
                            </td>
                            <td>
                                <?php if ($semester['is_active']): ?>
                                    <span class="badge" style="background-color: var(--success-color); color: white;">Đang hoạt động</span>
                                <?php else: ?>
                                    <span class="badge" style="background-color: var(--secondary-color); color: white;">Không hoạt động</span>
                                <?php endif; ?>
                            </td>
                            <td class="action-buttons">
                                <?php if ($semester['is_active']): ?>
                                    <button type="button" 
                                            class="btn btn-sm btn-icon btn-edit" 
                                            title="Sửa học kỳ"
                                            onclick="openEditModal(<?php echo htmlspecialchars(json_encode($semester)); ?>)">
                                        <span class="btn-text">Sửa</span>
                                    </button>
                                    
                                    <button type="button" 
                                            class="btn btn-sm btn-icon btn-delete" 
                                            disabled 
                                            title="Không thể xóa học kỳ đang hoạt động">
                                        <span class="btn-text">Xóa</span>
                                    </button>
                                    
                                <?php else: ?>
                                    <form action="../../handle/semester_process.php" method="post" style="display:inline;">
                                        <input type="hidden" name="action" value="set_active">
                                        <input type="hidden" name="semester_id" value="<?php echo $semester['id']; ?>">
                                        <button type="submit" class="btn btn-sm btn-icon btn-success" title="Kích hoạt">
                                            <span class="btn-text">Kích hoạt</span>
                                        </button>
                                    </form>
                                    
                                    <button type="button" 
                                            class="btn btn-sm btn-icon btn-edit" 
                                            title="Sửa học kỳ"
                                            onclick="openEditModal(<?php echo htmlspecialchars(json_encode($semester)); ?>)">
                                        <span class="btn-text">Sửa</span>
                                    </button>
                                    
                                    <form action="../../handle/semester_process.php" method="post" style="display:inline;">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="semester_id" value="<?php echo $semester['id']; ?>">
                                        <button type="submit" class="btn btn-sm btn-icon btn-delete" title="Xóa">
                                            <span class="btn-text">Xóa</span>
                                        </button>
                                    </form>
                                <?php endif; ?>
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
            
            echo render_pagination_controls($current_page, $total_pages, 'manage_semesters.php'); 
            
            $_GET = $original_get; 
            // === SỬA LỖI PHÂN TRANG AJAX (KẾT THÚC) ===
            ?>

        </div>
    </div>
</div> 

<div id="addModal" class="modal">
    <div class="modal-content">
        <span class="close-btn" onclick="closeAddModal()">&times;</span>
        <h2><i class="fa-solid fa-plus-square"></i> Thêm Học Kỳ Mới</h2>
        <div class="card-body" style="padding: 0; padding-top: 20px;">
            <form action="../../handle/semester_process.php" method="post">
                <input type="hidden" name="action" value="add">
                <div class="form-grid-3">
                    <div class="form-group">
                        <label for="name">Tên Học Kỳ (*)</label>
                        <input type="text" name="name" class="form-control" placeholder="Ví dụ: Học kỳ 2 (2025-2026)" required>
                    </div>
                    <div class="form-group">
                        <label for="start_date">Ngày Bắt Đầu (*)</label>
                        <input type="date" name="start_date" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="end_date">Ngày Kết Thúc (*)</label>
                        <input type="date" name="end_date" class="form-control" required>
                    </div>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-plus"></i> Thêm Học Kỳ
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<div id="editModal" class="modal">
    <div class="modal-content">
        <span class="close-btn" onclick="closeEditModal()">&times;</span>
        <h2><i class="fa-solid fa-pen-to-square"></i> Chỉnh Sửa Học Kỳ</h2>
        <div class="card-body" style="padding: 0; padding-top: 20px;">
            <form action="../../handle/semester_process.php" method="post">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" id="edit_semester_id" name="semester_id">
                <div class="form-grid-3">
                    <div class="form-group">
                        <label for="edit_name">Tên Học Kỳ (*)</label>
                        <input type="text" id="edit_name" name="name" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="edit_start_date">Ngày Bắt Đầu (*)</label>
                        <input type="date" id="edit_start_date" name="start_date" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="edit_end_date">Ngày Kết Thúc (*)</label>
                        <input type="date" id="edit_end_date" name="end_date" class="form-control" required>
                    </div>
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
(function() { // Bọc trong IIFE
    const addModal = document.getElementById('addModal');
    const editModal = document.getElementById('editModal'); 
    
    // Hàm cho Modal Thêm
    window.openAddModal = function() { if(addModal) addModal.style.display = 'block'; }
    window.closeAddModal = function() { if(addModal) addModal.style.display = 'none'; }
    
    // Hàm cho Modal Sửa
    window.openEditModal = function(semester) {
        if(editModal) {
            document.getElementById('edit_semester_id').value = semester.id;
            document.getElementById('edit_name').value = semester.name;
            document.getElementById('edit_start_date').value = semester.start_date;
            document.getElementById('edit_end_date').value = semester.end_date;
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