<?php
require_once '../../functions/auth.php';
require_once '../../functions/db_connection.php';
require_once '../../functions/schedule_functions.php';
require_once '../../functions/dashboard_functions.php';
require_once '../../functions/request_functions.php';
require_once '../../functions/announcement_functions.php';
require_role('lecturer');

$my_schedules = get_schedules_by_lecturer($pdo, $_SESSION['user_id']);

$today_date = date('Y-m-d');
$today_schedules = array_filter($my_schedules, function ($schedule) use ($today_date) {
    return $schedule['schedule_date'] === $today_date;
});

$next_schedule = get_lecturer_next_schedule($pdo, $_SESSION['user_id']);
$upcoming_class = get_upcoming_class_reminder($pdo, $_SESSION['user_id'], 30);
$my_requests = get_requests_by_lecturer($pdo, $_SESSION['user_id'], 5);
$announcements = array_slice(get_all_announcements($pdo), 0, 3); // Lấy 3 thông báo chung mới nhất

$page_title = "Bảng Điều Khiển";
require_once '../_templates/_header.php';
?>

<style>
    /* CSS cho thẻ thông báo (giữ nguyên) */
    .next-schedule-card { background-color: #e8f0fe; border-left: 5px solid #4285f4; }
    .reminder-card { background-color: #f8d7da; border-left: 5px solid #dc3545; animation: pulse 2s infinite; }
    @keyframes pulse { 0% { box-shadow: 0 0 0 0 rgba(220, 53, 69, 0.7); } 70% { box-shadow: 0 0 0 10px rgba(220, 53, 69, 0); } 100% { box-shadow: 0 0 0 0 rgba(220, 53, 69, 0); } }
    
    /* (Nâng cấp) CSS cho danh sách thông báo/yêu cầu */
    .notification-list { list-style-type: none; padding: 0; margin: 0; }
    .notification-list li {
        display: flex; align-items: center;
        padding: 12px 15px; border-bottom: 1px solid var(--border-color);
    }
    .notification-list li:last-child { border-bottom: none; }
    .notification-icon {
        font-size: 1.2em; margin-right: 15px; width: 20px; text-align: center;
    }
    .notification-content { flex-grow: 1; }
    .notification-content p { margin: 0; }
    .notification-content .meta { font-size: 0.9em; color: var(--light-text-color); }
</style>

<?php require_once '../_templates/_sidebar_lecturer.php'; ?>

<div class="main-content">
    <div class="page-header">
        <h1>Chào mừng, <?php echo htmlspecialchars($_SESSION['full_name'] ?? $_SESSION['username'] ?? 'Giảng Viên'); ?>!</h1>
        <p>Tổng quan nhanh về lịch trình và thông báo của bạn.</p>
    </div>

    <?php if ($upcoming_class): ?>
        <div class="card reminder-card">
            <div class="card-header">
                <h2><i class="fa-solid fa-triangle-exclamation"></i> Lớp học sắp bắt đầu!</h2>
            </div>
            <div class="card-body" style="font-size: 1.1em; text-align: center;">
                <p style="margin: 0;">
                    Bạn có một lớp học sắp diễn ra:<br>
                    Môn <strong><?php echo htmlspecialchars($upcoming_class['subject_name']); ?></strong>
                    tại <strong><?php echo htmlspecialchars($upcoming_class['room_name'] ?? 'N/A'); ?></strong><br>
                    sẽ bắt đầu lúc <strong><?php echo date('H:i', strtotime($upcoming_class['start_time'])); ?></strong>.
                </p>
            </div>
        </div>
    <?php endif; ?>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 30px;">
        
        <div>
            <?php if ($next_schedule): ?>
                <div class="card next-schedule-card">
                    <div class="card-header">
                        <h2><i class="fa-solid fa-forward-fast"></i> Tiết dạy tiếp theo</h2>
                    </div>
                    <div class="card-body" style="font-size: 1.1em; line-height: 1.6;">
                        <strong>Môn:</strong> <?php echo htmlspecialchars($next_schedule['subject_name']); ?><br>
                        <strong>Lớp:</strong> <?php echo htmlspecialchars($next_schedule['class_name'] ?? 'N/A'); ?><br>
                        <strong>Thời gian:</strong> <?php echo date('d/m/Y', strtotime($next_schedule['schedule_date'])); ?>,
                        <?php echo date('H:i', strtotime($next_schedule['start_time'])); ?><br>
                        <strong>Địa điểm:</strong> <?php echo htmlspecialchars($next_schedule['room_name'] ?? 'N/A'); ?>
                    </div>
                </div>
            <?php endif; ?>

            <div class="card">
                <div class="card-header">
                    <h2><i class="fa-solid fa-bullhorn"></i> Thông báo chung gần đây</h2>
                    <a href="announcements.php" class="btn btn-primary btn-sm">Xem tất cả <i class="fa-solid fa-arrow-right"></i></a>
                </div>
                <ul class="notification-list">
                    <?php if (empty($announcements)): ?>
                        <li><p style="color: var(--light-text-color);">Không có thông báo chung nào.</p></li>
                    <?php else: ?>
                        <?php foreach ($announcements as $ann): ?>
                            <li>
                                <i class="fa-solid fa-bell notification-icon" style="color: var(--primary-color);"></i>
                                <div class="notification-content">
                                    <p><strong><?php echo htmlspecialchars($ann['title']); ?></strong></p>
                                    <span class="meta">Từ Admin - <?php echo date('d/m/Y', strtotime($ann['created_at'])); ?></span>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </ul>
            </div>
            
            <div class="card">
                <div class="card-header">
                    <h2><i class="fa-solid fa-inbox"></i> Trạng thái yêu cầu gần đây</h2>
                </div>
                <ul class="notification-list">
                    <?php if (empty($my_requests)): ?>
                        <li><p style="color: var(--light-text-color);">Bạn chưa gửi yêu cầu nào.</p></li>
                    <?php else: ?>
                        <?php foreach ($my_requests as $req): ?>
                            <li>
                                <?php if ($req['status'] == 'approved'): ?>
                                    <i class="fa-solid fa-check-circle notification-icon" style="color: var(--success-color);"></i>
                                <?php elseif ($req['status'] == 'rejected'): ?>
                                    <i class="fa-solid fa-times-circle notification-icon" style="color: var(--danger-color);"></i>
                                <?php else: ?>
                                    <i class="fa-solid fa-hourglass-half notification-icon" style="color: var(--warning-color);"></i>
                                <?php endif; ?>
                                <div class="notification-content">
                                    <p><strong><?php echo htmlspecialchars($req['request_type']); ?></strong> cho môn <strong><?php echo htmlspecialchars($req['subject_name']); ?></strong></p>
                                    <span class="meta">Trạng thái: <?php echo htmlspecialchars(ucfirst($req['status'])); ?></span>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </ul>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h2><i class="fa-solid fa-calendar-day"></i> Lịch giảng dạy hôm nay (<?php echo date('d/m/Y'); ?>)</h2>
            </div>
            <div class="card-body">
                <?php if (empty($today_schedules)): ?>
                    <div style="text-align: center; padding: 20px; color: var(--light-text-color);">
                        <i class="fa-solid fa-check-circle" style="font-size: 2.5em; color: var(--success-color); margin-bottom: 10px;"></i>
                        <p style="margin: 0; font-size: 1.1em;">Hôm nay bạn không có lịch giảng dạy nào.</p>
                    </div>
                <?php else: ?>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Môn Học</th>
                                <th>Lớp</th>
                                <th>Thời Gian</th>
                                <th>Địa Điểm</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($today_schedules as $schedule): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($schedule['subject_name']); ?></td>
                                    <td><?php echo htmlspecialchars($schedule['class_name'] ?? 'N/A'); ?></td>
                                    <td><?php echo date('H:i', strtotime($schedule['start_time'])); ?> - <?php echo date('H:i', strtotime($schedule['end_time'])); ?></td>
                                    <td><?php echo htmlspecialchars($schedule['room_name'] ?? 'N/A'); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once '../_templates/_footer.php'; ?>