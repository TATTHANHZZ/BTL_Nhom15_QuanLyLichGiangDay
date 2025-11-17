<?php
require_once '../../functions/auth.php';
require_once '../../functions/db_connection.php';
require_once '../../functions/announcement_functions.php';
require_role('lecturer');

get_or_update_last_seen($pdo, $_SESSION['user_id'], true);
$general_announcements = get_all_announcements($pdo);
$personal_announcements = get_personal_announcements($pdo, $_SESSION['user_id']);

$page_title = "Thông Báo";
require_once '../_templates/_header.php';
?>

<?php require_once '../_templates/_sidebar_lecturer.php'; ?>

<div class="main-content">
    <div class="page-header">
        <h1><i class="fa-solid fa-bullhorn"></i> <?php echo htmlspecialchars($page_title); ?></h1>
        <p>Xem các thông báo chung từ ban quản trị và thông báo cá nhân.</p>
    </div>

    <div class="card">
        <div class="card-header">
            <h2><i class="fa-solid fa-envelope" style="color: var(--primary-color);"></i> Thông Báo Cá Nhân (Từ Admin)</h2>
        </div>
        <div class="card-body">
            <table class="data-table">
                <thead>
                    <tr>
                        <th style="width: 25%;">Tiêu Đề</th>
                        <th>Nội dung</th>
                        <th style="width: 15%;">Ngày Gửi</th>
                        <th style="width: 120px;">Hành Động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($personal_announcements)): ?>
                        <tr><td colspan="4" style="text-align: center;">Bạn không có thông báo cá nhân nào.</td></tr>
                    <?php else: ?>
                        <?php foreach ($personal_announcements as $ann): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($ann['title']); ?></strong></td>
                                <td><?php echo nl2br(htmlspecialchars(substr($ann['content'], 0, 150))) . (strlen($ann['content']) > 150 ? '...' : ''); ?></td>
                                <td><?php echo date('d/m/Y H:i', strtotime($ann['created_at'])); ?></td>
                                <td>
                                    <a href="view_announcement.php?id=<?php echo $ann['id']; ?>" class="btn btn-sm btn-icon btn-view">
                                        <span class="btn-text">Xem</span>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h2><i class="fa-solid fa-list-ul"></i> Thông Báo Chung</h2>
        </div>
        <div class="card-body">
            <table class="data-table">
                <thead>
                    <tr>
                        <th style="width: 25%;">Tiêu Đề</th>
                        <th>Nội dung</th>
                        <th style="width: 15%;">Ngày Đăng</th>
                        <th style="width: 120px;">Hành Động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($general_announcements)): ?>
                        <tr><td colspan="4" style="text-align: center;">Không có thông báo chung nào.</td></tr>
                    <?php else: ?>
                        <?php foreach ($general_announcements as $ann): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($ann['title']); ?></td>
                                <td><?php echo nl2br(htmlspecialchars(substr($ann['content'], 0, 150))) . (strlen($ann['content']) > 150 ? '...' : ''); ?></td>
                                <td><?php echo date('d/m/Y H:i', strtotime($ann['created_at'])); ?></td>
                                <td>
                                    <a href="view_announcement.php?id=<?php echo $ann['id']; ?>" class="btn btn-sm btn-icon btn-view">
                                        <span class="btn-text">Xem</span>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once '../_templates/_footer.php'; ?>