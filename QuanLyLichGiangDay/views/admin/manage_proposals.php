<?php
// /views/admin/manage_proposals.php
// ĐÃ NÂNG CẤP AJAX, SỬA LỖI PHÂN TRANG VÀ SỬA LỖI SCRIPT

require_once '../../functions/auth.php';
require_once '../../functions/db_connection.php';
require_once '../../functions/proposal_functions.php';
require_once '../../functions/schedule_functions.php'; 
require_once '../../functions/pagination_functions.php';
require_role('admin');

// === LOGIC PHÂN TRANG ===
$items_per_page = 10;
$current_page = (int)($_GET['page'] ?? 1);

$total_proposals = count_pending_proposals($pdo);
$total_pages = (int)ceil($total_proposals / $items_per_page);
$total_pages = $total_pages > 0 ? $total_pages : 1;

if ($current_page > $total_pages) { $current_page = $total_pages; }
if ($current_page < 1) { $current_page = 1; }

$offset = ($current_page - 1) * $items_per_page;
// === KẾT THÚC LOGIC ===

$proposals = get_pending_proposals_paginated($pdo, $items_per_page, $offset);
$page_title = "Duyệt Lịch Đăng Ký";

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
        .conflict-warning { color: #dc3545; font-weight: bold; font-size: 0.9em; margin-top: 5px; display: block; }
        .no-conflict { color: #28a745; font-weight: bold; font-size: 0.9em; }
        .rejection-form { display: none; margin-top: 10px; background-color: var(--background-color); padding: 15px; border-radius: 8px; }
    </style>

    <div class="page-header">
        <h1><i class="fa-solid fa-calendar-plus"></i> <?php echo htmlspecialchars($page_title ?? 'Duyệt Lịch Đăng Ký'); ?></h1>
        <p>Xem xét và duyệt các lịch giảng dạy do giảng viên tự đăng ký.</p>
    </div>

    <?php if (isset($_SESSION['success_message'])): ?>
        <div class="alert alert-success"><?php echo $_SESSION['success_message']; unset($_SESSION['success_message']); ?></div>
    <?php endif; ?>
    <?php if (isset($_SESSION['error_message'])): ?>
        <div class="alert alert-danger"><?php echo $_SESSION['error_message']; unset($_SESSION['error_message']); ?></div>
    <?php endif; ?>

    <div class="card">
        <div class="card-header">
            <h2><i class="fa-solid fa-list-ul"></i> Các đề xuất đang chờ xử lý</h2>
        </div>
        <div class="card-body">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Giảng Viên</th>
                        <th>Thông Tin Lịch</th>
                        <th>Trạng Thái</th>
                        <th>Ngày Gửi</th>
                        <th style="width: 120px;">Hành Động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($proposals)): ?>
                        <tr><td colspan="5" style="text-align: center;">Không có đề xuất nào đang chờ.</td></tr>
                    <?php else: ?>
                        <?php foreach ($proposals as $p): ?>
                            <?php
                            $conflict = checkScheduleConflict(
                                $pdo, $p['lecturer_id'], $p['class_id'], $p['room_id'],
                                $p['schedule_date'], $p['start_time'], $p['end_time']
                            );
                            ?>
                            <tr>
                                <td><?php echo htmlspecialchars($p['lecturer_name']); ?></td>
                                <td>
                                    <b>Môn:</b> <?php echo htmlspecialchars($p['subject_name']); ?><br>
                                    <b>Lớp:</b> <?php echo htmlspecialchars($p['class_name'] ?? 'N/A'); ?><br>
                                    <b>Phòng:</b> <?php echo htmlspecialchars($p['room_name'] ?? 'N/A'); ?><br>
                                    <b>Ngày:</b> <?php echo date('d/m/Y', strtotime($p['schedule_date'])); ?><br>
                                    <b>Giờ:</b> <?php echo date('H:i', strtotime($p['start_time'])) . ' - ' . date('H:i', strtotime($p['end_time'])); ?>
                                </td>
                                <td>
                                    <?php if ($conflict): ?>
                                        <span class="conflict-warning"><i class="fa-solid fa-triangle-exclamation"></i> BỊ XUNG ĐỘT</span>
                                        <small style="display: block;"><?php echo $conflict; ?></small>
                                    <?php else: ?>
                                        <span class="no-conflict"><i class="fa-solid fa-check-circle"></i> Có thể duyệt</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo date('d/m/Y H:i', strtotime($p['created_at'])); ?></td>
                                <td>
                                    <form action="../../handle/proposal_process.php" method="post" style="display:block; margin-bottom: 5px;" >
                                        <input type="hidden" name="action" value="approve_proposal">
                                        <input type="hidden" name="proposal_id" value="<?php echo $p['id']; ?>">
                                        <button type="submit" class="btn btn-success btn-sm" style="width: 100px;" <?php if ($conflict) echo 'disabled title="' . $conflict . '"'; ?>>
                                            <i class="fa-solid fa-check"></i> Duyệt
                                        </button>
                                    </form>

                                    <button type="button" class="btn btn-danger btn-sm" style="width: 100px;" onclick="showRejectForm(<?php echo $p['id']; ?>)">
                                        <i class="fa-solid fa-times"></i> Từ chối
                                    </button>

                                    <form action="../../handle/proposal_process.php" method="post" id="reject-form-<?php echo $p['id']; ?>" class="rejection-form" >
                                        <input type="hidden" name="action" value="reject_proposal">
                                        <input type="hidden" name="proposal_id" value="<?php echo $p['id']; ?>">
                                        <div class="form-group">
                                            <label>Lý do từ chối:</label>
                                            <textarea name="rejection_reason" class="form-control" rows="2" required><?php if ($conflict) echo $conflict; ?></textarea>
                                        </div>
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            <i class="fa-solid fa-check"></i> Xác nhận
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
            
            echo render_pagination_controls($current_page, $total_pages, 'manage_proposals.php'); 
            
            $_GET = $original_get; 
            // === SỬA LỖI PHÂN TRANG AJAX (KẾT THÚC) ===
            ?>

        </div>
    </div>
</div>

<script>
(function() {
    // Đặt hàm trong window để HTML (onclick) có thể thấy
    window.showRejectForm = function(id) {
        // Ẩn tất cả các form từ chối khác
        document.querySelectorAll('.rejection-form').forEach(form => {
            if (form.id !== `reject-form-${id}`) {
                form.style.display = 'none';
            }
        });
        
        // Hiển thị hoặc ẩn form được chọn
        const targetForm = document.getElementById('reject-form-' + id);
        if (targetForm) {
            targetForm.style.display = targetForm.style.display === 'block' ? 'none' : 'block';
        }
    }
})();
</script>

<?php
// === AJAX CHECK ===
if (!$is_ajax_request) {
    require_once '../_templates/_footer.php';
}
// === END AJAX CHECK ===
?>