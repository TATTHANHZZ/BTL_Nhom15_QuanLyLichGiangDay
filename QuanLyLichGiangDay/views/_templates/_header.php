<?php
// /views/_templates/_header.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// === LOGIC ĐẾM THÔNG BÁO (PHIÊN BẢN SỬA LỖI CHÍNH XÁC) ===
$pending_requests_count = 0;
$new_announcements_count = 0;
$pending_proposals_count = 0; 

if (isset($_SESSION['user_role'])) {
    
    // Đảm bảo các file chức năng đã được nạp
    if (!isset($pdo)) {
        require_once __DIR__ . '/../../functions/db_connection.php';
    }
    if (!function_exists('count_pending_requests')) {
        require_once __DIR__ . '/../../functions/request_functions.php';
    }
    if (!function_exists('get_or_update_last_seen')) {
        require_once __DIR__ . '/../../functions/announcement_functions.php';
    }
    if (!function_exists('count_pending_proposals')) { // Sửa 1: Đảm bảo nạp hàm đếm
        require_once __DIR__ . '/../../functions/proposal_functions.php';
    }

    try {
        if ($_SESSION['user_role'] === 'admin') {
            
            // 1. Đếm Yêu Cầu (Đã chính xác)
            $pending_requests_count = count_pending_requests($pdo);

            // 2. Đếm Thông Báo (Chuông)
            $last_seen = get_or_update_last_seen($pdo, $_SESSION['user_id'], false);
            $new_announcements_count = count_new_announcements_since($pdo, $_SESSION['user_id'], $last_seen);

            // 3. Đếm Đề Xuất (ĐÃ SỬA LỖI ĐẾM)
            // Code cũ (lấy tất cả rồi đếm):
            // $proposals_list = get_pending_proposals($pdo);
            // $pending_proposals_count = count($proposals_list);
            
            // Code mới (dùng hàm COUNT(id) hiệu quả):
            $pending_proposals_count = count_pending_proposals($pdo);

        } 
        
    } catch (Exception $e) {
        error_log("Lỗi đếm thông báo header: " . $e->getMessage());
    }
}
// === KẾT THÚC LOGIC ĐẾM ===


// === PHẦN CODE CÒN LẠI CỦA HEADER (GIỮ NGUYÊN) ===
$role = $_SESSION['user_role'] ?? 'Guest'; 
$username = $_SESSION['username'] ?? null;
$email = $_SESSION['email'] ?? 'email@example.com';
if ($username === null) {
    if ($role === 'admin') $username = 'Admin';
    elseif ($role === 'lecturer') $username = 'Giảng Viên';
    else $username = 'User';
}
date_default_timezone_set('Asia/Ho_Chi_Minh');
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? htmlspecialchars($page_title) : 'Hệ Thống'; ?> - Đại học Đại Nam</title>

    <script>
        (function () {
            function applyTheme(theme) { document.documentElement.setAttribute('data-theme', theme); }
            let savedTheme = localStorage.getItem('theme');
            if (savedTheme) { applyTheme(savedTheme); } 
            else { let prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches; applyTheme(prefersDark ? 'dark' : 'light'); }
        })();
    </script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.9/index.global.min.js'></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="../../docs/css/main.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    
    <style>
        .nav-notification-icon {
            position: relative; 
            font-size: 1.25rem; 
            margin-right: 15px; 
            display: flex;
            align-items: center;
            color: var(--text-color); 
        }
        .nav-notification-icon .notification-badge {
            position: absolute;
            top: -5px;
            right: -8px;
            background-color: #e74c3c; 
            color: white;
            border-radius: 50%;
            padding: 2px 5px;
            font-size: 0.7rem;
            font-weight: bold;
            line-height: 1;
        }
    </style>
    
</head>
<body class="sidebar-collapsed"> 
    <nav class="top-nav">
        <div class="top-nav-left">
            <i class="fa-solid fa-bars hamburger-menu" id="hamburger-menu"></i>
            <span class="top-nav-logo"><i class="fa-solid fa-graduation-cap"></i> DNU</span>
        </div>
        
        <div class="top-nav-right">
            
            <?php if ($role === 'lecturer'): ?>
                <a href="register_schedule.php" class="nav-btn register-btn">
                    <i class="fa-solid fa-calendar-plus"></i>
                    <span>Đăng Ký Lịch</span>
                </a>
            <?php endif; ?>

            <?php if ($role === 'admin'): ?>
                <a href="manage_announcements.php" class="nav-btn nav-notification-icon">
                    <i class="fa-solid fa-bell"></i>
                    <?php if ($new_announcements_count > 0): ?>
                        <span class="notification-badge"><?php echo $new_announcements_count; ?></span>
                    <?php endif; ?>
                </a>
            <?php endif; ?>

            <div class="theme-toggle-wrapper">
                <label class="theme-toggle" for="theme-toggle">
                    <input type="checkbox" id="theme-toggle" />
                    <span class="slider"><i class="fa-solid fa-sun"></i><i class="fa-solid fa-moon"></i></span>
                </label>
            </div>
            
            <div class="user-profile" id="user-profile-menu">
                <span class="user-profile-name">
                    Chào, <strong><?php echo htmlspecialchars($username); ?></strong>
                    <i class="fa-solid fa-chevron-down"></i>
                </span>
                
                <div class="user-profile-dropdown">
                    <div class="dropdown-header">
                        <strong><?php echo htmlspecialchars($username); ?></strong>
                        <span><?php echo htmlspecialchars($email); ?></span>
                    </div>
                    
                    <?php
                    $profile_page_url = '#'; 
                    if ($role === 'admin') $profile_page_url = 'manage_users.php'; 
                    elseif ($role === 'lecturer') $profile_page_url = 'my_profile.php';
                    ?>
                    <a href="<?php echo $profile_page_url; ?>" class="dropdown-item">
                        <i class="fa-solid fa-user-circle"></i> Hồ Sơ Của Tôi
                    </a>
                    <a href="../../handle/logout_process.php" class="dropdown-item logout">
                        <i class="fa-solid fa-right-from-bracket"></i> Đăng Xuất
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <div class="page-wrapper">