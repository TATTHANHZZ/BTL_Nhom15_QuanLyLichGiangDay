<?php
// /views/_templates/_sidebar_admin.php

// Lấy tên tệp hiện tại để xác định mục nào đang được chọn
$current_page = basename($_SERVER['PHP_SELF']);

?>
<div class="sidebar">
    <div class="sidebar-header">
        <span class="logo">ADMIN PANEL</span>
    </div>
    <ul class="sidebar-menu">
        <li class="<?php echo ($current_page == 'dashboard.php') ? 'active' : ''; ?>">
            <a href="dashboard.php"><i class="fa-solid fa-gauge"></i> Bảng Điều Khiển</a>
        </li>
        <li class="<?php echo ($current_page == 'manage_users.php') ? 'active' : ''; ?>">
            <a href="manage_users.php"><i class="fa-solid fa-users"></i> Quản Lý Người Dùng</a>
        </li>
        <li class="<?php echo ($current_page == 'manage_subject.php') ? 'active' : ''; ?>">
            <a href="manage_subject.php"><i class="fa-solid fa-book"></i> Quản Lý Môn Học</a>
        </li>
        <li class="<?php echo ($current_page == 'manage_schedule.php') ? 'active' : ''; ?>">
            <a href="manage_schedule.php"><i class="fa-solid fa-calendar-days"></i> Quản Lý Lịch Học</a>
        </li>

        <li class="<?php echo ($current_page == 'manage_proposals.php') ? 'active' : ''; ?>">
            <a href="manage_proposals.php">
                <i class="fa-solid fa-calendar-plus"></i> Duyệt Lịch Đăng Ký
                <?php if ($pending_proposals_count > 0): ?>
                    <span class="notification-badge"><?php echo $pending_proposals_count; ?></span>
                <?php endif; ?>
            </a>
        </li>

        <li class="<?php echo ($current_page == 'manage_faculties.php') ? 'active' : ''; ?>">
            <a href="manage_faculties.php"><i class="fa-solid fa-building-columns"></i> Quản Lý Khoa</a>
        </li>
        <li class="<?php echo ($current_page == 'manage_classes.php') ? 'active' : ''; ?>">
            <a href="manage_classes.php"><i class="fa-solid fa-school"></i> Quản Lý Lớp</a>
        </li>
        <li class="<?php echo ($current_page == 'manage_rooms.php') ? 'active' : ''; ?>">
            <a href="manage_rooms.php"><i class="fa-solid fa-location-dot"></i> Quản Lý Phòng Học</a>
        </li>
        <li class="<?php echo ($current_page == 'manage_semesters.php') ? 'active' : ''; ?>">
            <a href="manage_semesters.php"><i class="fa-solid fa-graduation-cap"></i> Quản Lý Học Kỳ</a>
        </li>

        <li class="<?php echo ($current_page == 'manage_requests.php') ? 'active' : ''; ?>">
            <a href="manage_requests.php">
                <i class="fa-solid fa-inbox"></i> Quản Lý Yêu Cầu
                <?php if ($pending_requests_count > 0): ?>
                    <span class="notification-badge"><?php echo $pending_requests_count; ?></span>
                <?php endif; ?>
            </a>
        </li>

        </ul>

    <div class="user-info">
        <a href="../../handle/logout_process.php">
            <i class="fa-solid fa-right-from-bracket"></i>
            Đăng Xuất
        </a>
    </div>
</div>