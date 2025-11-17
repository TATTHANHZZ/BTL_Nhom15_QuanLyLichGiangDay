<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once '../../functions/auth.php';
require_once '../../functions/db_connection.php';
require_once '../../functions/announcement_functions.php';

// Yêu cầu đăng nhập (cả admin và lecturer đều có thể xem)
require_login(); 

$announcement_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$announcement_id) {
    // Sửa lỗi: Chuyển hướng về trang thông báo nếu ID sai
    $redirect_url = ($_SESSION['user_role'] == 'admin') ? '../admin/manage_announcements.php' : 'announcements.php';
    header("Location: $redirect_url");
    exit;
}

$announcement = get_announcement_by_id($pdo, $announcement_id);
if (!$announcement) {
    // Sửa lỗi: Chuyển hướng về trang thông báo nếu không tìm thấy
    $redirect_url = ($_SESSION['user_role'] == 'admin') ? '../admin/manage_announcements.php' : 'announcements.php';
    header("Location: $redirect_url");
    exit;
}

$page_title = "Chi Tiết Thông Báo";
require_once '../_templates/_header.php';
?>

<?php if ($_SESSION['user_role'] == 'admin'): ?>
    <?php require_once '../_templates/_sidebar_admin.php'; ?>
<?php else: ?>
    <?php require_once '../_templates/_sidebar_lecturer.php'; ?>
<?php endif; ?>

<div class="main-content">
    <div class="page-header">
        
        <?php 
            $back_link = ($_SESSION['user_role'] == 'admin') ? 'manage_announcements.php' : 'announcements.php';
        ?>
        <a href="<?php echo $back_link; ?>" class="btn btn-secondary btn-sm" style="display: block; width: fit-content; margin-bottom: 15px;">
            <i class="fa-solid fa-arrow-left"></i> Quay Lại
        </a>
        <h1><?php echo htmlspecialchars($announcement['title']); ?></h1>
        <p style="color: var(--light-text-color);">
            Đăng bởi: <strong><?php echo htmlspecialchars($announcement['author_name']); ?></strong>
            vào lúc <?php echo date('H:i, d/m/Y', strtotime($announcement['created_at'])); ?>
        </p>
    </div>

    <div class="card">
        <div class="card-body" style="padding: 30px; font-size: 1.1em; line-height: 1.7; white-space: pre-wrap;">
            <?php echo htmlspecialchars($announcement['content']); ?>
        </div>
    </div>
</div>

<?php require_once '../_templates/_footer.php'; ?>