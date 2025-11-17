<?php
// /views/_templates/_sidebar_lecturer.php

$current_page = basename($_SERVER['PHP_SELF']);

// Nạp các hàm cần thiết
if (!isset($pdo)) {
    require_once __DIR__ . '/../../functions/db_connection.php';
}
if (!function_exists('get_or_update_last_seen')) {
    require_once __DIR__ . '/../../functions/announcement_functions.php';
}

// Lấy thời gian xem lần cuối từ CSDL
$last_seen = get_or_update_last_seen($pdo, $_SESSION['user_id'], false);

// Đếm số thông báo mới kể từ lần xem cuối
$new_announcements_count = count_new_announcements_since($pdo, $_SESSION['user_id'], $last_seen);
?>
<div class="sidebar">
    <div class="sidebar-header"><span class="logo">GIẢNG VIÊN</span></div>
    <ul class="sidebar-menu">
        <li class="<?php echo ($current_page == 'dashboard.php') ? 'active' : ''; ?>">
            <a href="dashboard.php"><i class="fa-solid fa-gauge"></i> Bảng Điều Khiển</a>
        </li>
        <li class="<?php echo ($current_page == 'my_schedule.php') ? 'active' : ''; ?>">
            <a href="my_schedule.php"><i class="fa-solid fa-calendar-week"></i> Lịch Giảng Dạy</a>
        </li>
        <li class="<?php echo ($current_page == 'register_schedule.php') ? 'active' : ''; ?>">
            <a href="register_schedule.php"><i class="fa-solid fa-calendar-plus"></i> Đăng Ký Lịch</a>
        </li>
        <li class="<?php echo ($current_page == 'announcements.php') ? 'active' : ''; ?>">
            <a href="announcements.php">
                <i class="fa-solid fa-bullhorn"></i> Thông Báo
                <?php if ($new_announcements_count > 0): ?>
                    <span class="notification-badge"><?php echo $new_announcements_count; ?></span>
                <?php endif; ?>
            </a>
        </li>
        <li class="<?php echo ($current_page == 'my_profile.php') ? 'active' : ''; ?>">
            <a href="my_profile.php"><i class="fa-solid fa-user-circle"></i> Hồ Sơ Của Tôi</a>
        </li>
    </ul>

    <div class="user-info">
        <a href="../../handle/logout_process.php">
            <i class="fa-solid fa-right-from-bracket"></i>
            Đăng Xuất
        </a>
    </div>
</div>