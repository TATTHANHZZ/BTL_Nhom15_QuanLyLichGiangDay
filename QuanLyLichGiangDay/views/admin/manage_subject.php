<?php
// /views/admin/manage_subject.php
// ĐÃ NÂNG CẤP AJAX, SỬA LỖI PHÂN TRANG VÀ THÊM CỘT KHOA

require_once '../../functions/auth.php';
require_once '../../functions/db_connection.php';
require_once '../../functions/subject_functions.php';
require_once '../../functions/pagination_functions.php';
require_once '../../functions/faculty_functions.php'; // <-- THÊM MỚI
require_role('admin');

// === LOGIC PHÂN TRANG & TÌM KIẾM ===
$items_per_page = 10;
$current_page = (int)($_GET['page'] ?? 1);
$search_term = $_GET['search'] ?? '';

$total_subjects = count_all_subjects($pdo, $search_term);
$total_pages = (int)ceil($total_subjects / $items_per_page);
$total_pages = $total_pages > 0 ? $total_pages : 1;

if ($current_page > $total_pages) { $current_page = $total_pages; }
if ($current_page < 1) { $current_page = 1; }

$offset = ($current_page - 1) * $items_per_page;

$subjects = get_all_subjects_paginated($pdo, $items_per_page, $offset, $search_term);
// === KẾT THÚC LOGIC ===

$all_faculties = get_all_faculties($pdo); // <-- THÊM MỚI: Lấy danh sách khoa cho modal

$page_title = "Quản Lý Môn Học";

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
        <h1><i class="fa-solid fa-book"></i> <?php echo htmlspecialchars($page_title ?? 'Quản Lý Môn Học'); ?></h1>
        <p>Thêm, sửa, xóa các môn học trong chương trình.</p>
    </div>

    <?php if (isset($_SESSION['success_message'])): ?>
        <div class="alert alert-success"><?php echo $_SESSION['success_message']; unset($_SESSION['success_message']); ?></div>
    <?php endif; ?>
    <?php if (isset($_SESSION['error_message'])): ?>
        <div class="alert alert-danger"><?php echo $_SESSION['error_message']; unset($_SESSION['error_message']); ?></div>
    <?php endif; ?>

    <div class="card">
        <div class="card-header">
            <h2><i class="fa-solid fa-list-ul"></i> Danh Sách Môn Học</h2>
            <button type="button" class="btn btn-primary" onclick="openAddModal()">
                <i class="fa-solid fa-plus"></i> Thêm Môn Mới
            </button>
        </div>
        <div class="card-body">
            <form action="manage_subject.php" method="get" style="display: flex; gap: 10px; margin-bottom: 20px;">
                <input type="text" name="search" class="form-control" placeholder="Tìm theo mã, tên môn, hoặc khoa..."
                    value="<?php echo htmlspecialchars($search_term); ?>" style="flex-grow: 1;">
                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-search"></i> Tìm
                </button>
                <a href="manage_subject.php" class="btn btn-secondary">
                    <i class="fa-solid fa-times"></i> Xóa tìm
                </a>
            </form>

            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Mã Môn Học</th>
                        <th>Tên Môn Học</th>
                        <th>Số Tín Chỉ</th>
                        <th>Khoa</th> <th style="width: 120px;">Hành Động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($subjects)): ?>
                        <tr><td colspan="6" style="text-align: center;">Không tìm thấy môn học nào.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($subjects as $subject): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($subject['id']); ?></td>
                            <td><?php echo htmlspecialchars($subject['subject_code']); ?></td>
                            <td><?php echo htmlspecialchars($subject['subject_name']); ?></td>
                            <td><?php echo htmlspecialchars($subject['credits']); ?></td>
                            <td><?php echo htmlspecialchars($subject['faculty_name'] ?? 'N/A'); ?></td> <td>
                                <button type="button" class="btn btn-sm btn-icon btn-edit"
                                    onclick='openEditModal(<?php echo json_encode($subject); ?>)'>
                                    <span class="btn-text">Sửa</span>
                                </button>
                                <form action="../../handle/subject_process.php" method="post" style="display:inline;">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="subject_id" value="<?php echo $subject['id']; ?>">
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
            
            echo render_pagination_controls($current_page, $total_pages, 'manage_subject.php'); 
            
            $_GET = $original_get; 
            // === SỬA LỖI PHÂN TRANG AJAX (KẾT THÚC) ===
            ?>

        </div>
    </div>
</div> 

<div id="addModal" class="modal">
    <div class="modal-content large"> <span class="close-btn" onclick="closeAddModal()">&times;</span>
        <h2><i class="fa-solid fa-plus-square"></i> Thêm Môn Học Mới</h2>
        <div class="card-body" style="padding: 0; padding-top: 20px;">
            <form action="../../handle/subject_process.php" method="post">
                <input type="hidden" name="action" value="add">
                <div class="form-grid-2">
                    <div class="form-group"><label>Mã Môn Học (*)</label><input type="text" name="subject_code" class="form-control" required placeholder="Ví dụ: CNTT123"></div>
                    <div class="form-group"><label>Tên Môn Học (*)</label><input type="text" name="subject_name" class="form-control" required placeholder="Ví dụ: Lập trình Web"></div>
                    <div class="form-group"><label>Số Tín Chỉ (*)</label><input type="number" name="credits" class="form-control" required min="1" placeholder="3"></div>
                    
                    <div class="form-group">
                        <label for="add_faculty_id">Khoa (Không bắt buộc)</label>
                        <select id="add_faculty_id" name="faculty_id" class="form-control">
                            <option value="">-- Không thuộc khoa nào --</option>
                            <?php foreach ($all_faculties as $faculty): ?>
                                <option value="<?php echo $faculty['id']; ?>"><?php echo htmlspecialchars($faculty['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="form-actions"><button type="submit" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Thêm Môn Học</button></div>
            </form>
        </div>
    </div>
</div>

<div id="editSubjectModal" class="modal">
    <div class="modal-content large"> <span class="close-btn" onclick="closeEditModal()">&times;</span>
        <h2><i class="fa-solid fa-pen-to-square"></i> Chỉnh Sửa Môn Học</h2>
        <div class="card-body" style="padding: 0; padding-top: 20px;">
            <form action="../../handle/subject_process.php" method="post">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" id="edit_subject_id" name="subject_id">
                <div class="form-grid-2">
                    <div class="form-group"><label>Mã Môn Học (*)</label><input type="text" id="edit_subject_code" name="subject_code" class="form-control" required></div>
                    <div class="form-group"><label>Tên Môn Học (*)</label><input type="text" id="edit_subject_name" name="subject_name" class="form-control" required></div>
                    <div class="form-group"><label>Số Tín Chỉ (*)</label><input type="number" id="edit_credits" name="credits" class="form-control" required min="1"></div>
                    
                    <div class="form-group">
                        <label for="edit_faculty_id">Khoa (Không bắt buộc)</label>
                        <select id="edit_faculty_id" name="faculty_id" class="form-control">
                            <option value="">-- Không thuộc khoa nào --</option>
                            <?php foreach ($all_faculties as $faculty): ?>
                                <option value="<?php echo $faculty['id']; ?>"><?php echo htmlspecialchars($faculty['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="form-actions"><button type="submit" class="btn btn-primary"><i class="fa-solid fa-save"></i> Lưu Thay Đổi</button></div>
            </form>
        </div>
    </div>
</div>

<script>
(function() {
    const addModal = document.getElementById('addModal');
    const editModal = document.getElementById('editSubjectModal');
    
    window.openAddModal = function() { if(addModal) addModal.style.display = 'block'; }
    window.closeAddModal = function() { if(addModal) addModal.style.display = 'none'; }
    
    window.openEditModal = function(subject) {
        if(editModal) {
            document.getElementById('edit_subject_id').value = subject.id;
            document.getElementById('edit_subject_code').value = subject.subject_code;
            document.getElementById('edit_subject_name').value = subject.subject_name;
            document.getElementById('edit_credits').value = subject.credits;
            // THÊM MỚI: Set giá trị cho khoa
            document.getElementById('edit_faculty_id').value = subject.faculty_id || '';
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