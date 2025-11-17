<?php
// /views/admin/manage_requests.php
// ĐÃ NÂNG CẤP AJAX, SỬA LỖI PHÂN TRANG VÀ THIẾT KẾ LẠI GIAO DIỆN

require_once '../../functions/auth.php';
require_once '../../functions/db_connection.php';
require_once '../../functions/request_functions.php';
require_once '../../functions/schedule_functions.php';
require_once '../../functions/room_functions.php';
require_once '../../functions/pagination_functions.php';
require_role('admin');

// === LOGIC PHÂN TRANG ===
$items_per_page = 10;
$current_page = (int)($_GET['page'] ?? 1);

$total_requests = count_pending_requests($pdo);
$total_pages = (int)ceil($total_requests / $items_per_page);
$total_pages = $total_pages > 0 ? $total_pages : 1;

if ($current_page > $total_pages) { $current_page = $total_pages; }
if ($current_page < 1) { $current_page = 1; }

$offset = ($current_page - 1) * $items_per_page;
// === KẾT THÚC LOGIC ===

$requests = get_pending_requests_paginated($pdo, $items_per_page, $offset);
$page_title = "Quản Lý Yêu Cầu";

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
        .conflict-warning {
            color: var(--danger-color); /* Nổi bật hơn */
            font-weight: bold;
            font-size: 0.9em;
            margin-top: 5px;
            display: block;
        }
        /* CSS cho thẻ badge loại yêu cầu */
        .request-type-badge {
            padding: 5px 10px;
            border-radius: 5px;
            font-weight: bold;
            font-size: 0.9em;
            color: #fff;
            text-align: center;
            display: inline-block;
            min-width: 80px;
        }
        /* Phân loại màu badge */
        .badge-hoan-buoi { background-color: var(--danger-color); }
        .badge-doi-phong { background-color: var(--warning-color); }
        .badge-ly-do-khac { background-color: var(--info-color); }
        .badge-day-bu { background-color: var(--primary-color); }
        
        /* CSS cho cột hành động (dùng flex để căn đều) */
        .action-buttons-vertical {
            display: flex;
            flex-direction: column; /* Xếp theo chiều dọc */
            gap: 6px; /* Khoảng cách giữa các nút */
            /* Bỏ width: 100% ở đây */
        }
        .action-buttons-vertical form {
            display: block;
            margin: 0;
        }
        .action-buttons-vertical .btn {
            width: 100%; /* Giữ width: 100% ở đây để nút co giãn theo <td> */
            display: flex; 
            align-items: center;
            justify-content: center;
            gap: 5px;
            box-sizing: border-box; /* Quan trọng: để padding không làm tràn */
        }
    </style>

    <div class="page-header">
        <h1><i class="fa-solid fa-inbox"></i> <?php echo htmlspecialchars($page_title ?? 'Quản Lý Yêu Cầu'); ?></h1>
        <p>Xem xét các yêu cầu thay đổi lịch (đổi phòng, nghỉ,...) từ giảng viên.</p>
    </div>

    <?php if (isset($_SESSION['success_message'])): ?>
        <div class="alert alert-success">
            <?php echo $_SESSION['success_message']; unset($_SESSION['success_message']); ?>
        </div>
    <?php endif; ?>
    <?php if (isset($_SESSION['error_message'])): ?>
        <div class="alert alert-danger"><?php echo $_SESSION['error_message']; unset($_SESSION['error_message']); ?>
        </div>
    <?php endif; ?>

    <div class="card">
        <div class="card-header">
            <h2><i class="fa-solid fa-list-ul"></i> Các yêu cầu đang chờ xử lý</h2>
        </div>
        <div class="card-body">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Người Y/C</th>
                        <th>Lịch Gốc</th>
                        <th>Loại Y/C</th>
                        <th>Thông Tin Mới & Lý Do</th>
                        <th>Ngày Gửi</th>
                        <th style="width: 130px;">Hành Động</th> </tr>
                </thead>
                <tbody>
                    <?php if (empty($requests)): ?>
                        <tr>
                            <td colspan="6" style="text-align: center;">Không có yêu cầu nào đang chờ.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($requests as $req): ?>
                            <?php
                            $conflict_message = false;
                            $original_schedule = get_schedule_by_id($pdo, $req['schedule_id']);
                            
                            if (!$original_schedule) {
                                $conflict_message = "Lỗi: Lịch học gốc (ID: {$req['schedule_id']}) đã bị xóa.";
                            } else {
                                $proposed_date = $req['new_date'] ?? $original_schedule['schedule_date'];
                                $proposed_start_time = $req['new_start_time'] ?? $original_schedule['start_time'];
                                $proposed_end_time = $req['new_end_time'] ?? $original_schedule['end_time'];
                                $proposed_room_id = $original_schedule['room_id']; 
                                $proposed_class_id = $original_schedule['class_id']; 
                        
                                if ($req['request_type'] === 'Đổi phòng' && !empty($req['new_location'])) {
                                    $room_id_from_name = get_room_id_by_name($pdo, $req['new_location']);
                                    if ($room_id_from_name) {
                                        $proposed_room_id = $room_id_from_name;
                                    } else {
                                        $conflict_message = "Lỗi: Phòng '{$req['new_location']}' không tồn tại.";
                                    }
                                }

                                if (!$conflict_message &&
                                    ($proposed_date != $original_schedule['schedule_date'] ||
                                    $proposed_start_time != $original_schedule['start_time'] ||
                                    $proposed_room_id != $original_schedule['room_id'])
                                ) {
                                    $conflict_message = checkScheduleConflict(
                                        $pdo, $original_schedule['lecturer_id'], $proposed_class_id, $proposed_room_id,
                                        $proposed_date, $proposed_start_time, $proposed_end_time, $original_schedule['id'] 
                                    );
                                }
                            }
                            
                            $badge_class = 'badge-ly-do-khac'; // Mặc định
                            if ($req['request_type'] === 'Hoãn buổi') $badge_class = 'badge-hoan-buoi';
                            if ($req['request_type'] === 'Đổi phòng') $badge_class = 'badge-doi-phong';
                            if ($req['request_type'] === 'Dạy bù') $badge_class = 'badge-day-bu';
                            ?>
                            <tr>
                                <td><?php echo htmlspecialchars($req['requester_name']); ?></td>
                                <td>
                                    <b><?php echo htmlspecialchars($req['subject_name']); ?></b>
                                    - Lớp <?php echo htmlspecialchars($req['class_name'] ?? 'N/A'); ?> <br>
                                    (<?php echo date('d/m/Y', strtotime($req['schedule_date'])); ?>,
                                    <?php echo date('H:i', strtotime($req['start_time'])); ?>)
                                </td>
                                <td>
                                    <span class="request-type-badge <?php echo $badge_class; ?>">
                                        <?php echo htmlspecialchars($req['request_type']); ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($req['new_date']) echo "<b>Ngày:</b> " . date('d/m/Y', strtotime($req['new_date'])) . "<br>"; ?>
                                    <?php if ($req['new_start_time']) echo "<b>Giờ:</b> " . date('H:i', strtotime($req['new_start_time'])) . " - " . date('H:i', strtotime($req['new_end_time'])) . "<br>"; ?>
                                    <?php if ($req['new_location']) echo "<b>Phòng:</b> " . htmlspecialchars($req['new_location']) . "<br>"; ?>
                                    <i><b>Lý do:</b> <?php echo htmlspecialchars($req['reason']); ?></i>
                                    <?php if ($conflict_message): ?>
                                        <span class="conflict-warning"><i class="fa-solid fa-triangle-exclamation"></i>
                                            <?php echo $conflict_message; ?></span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo date('d/m/Y H:i', strtotime($req['created_at'])); ?></td>
                                
                                <td class="action-buttons-vertical">
                                    <form action="../../handle/request_process.php" method="post">
                                        <input type="hidden" name="action" value="approve">
                                        <input type="hidden" name="request_id" value="<?php echo $req['id']; ?>">
                                        <button type="submit" class="btn btn-success" title="Duyệt" <?php if ($conflict_message) echo 'disabled title="' . $conflict_message . '"'; ?>>
                                            <i class="fa-solid fa-check"></i> Duyệt
                                        </button>
                                    </form>
                                    <form action="../../handle/request_process.php" method="post" >
                                        <input type="hidden" name="action" value="reject">
                                        <input type="hidden" name="request_id" value="<?php echo $req['id']; ?>">
                                        <button type="submit" class="btn btn-danger" title="Từ chối">
                                            <i class="fa-solid fa-times"></i> Từ chối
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
            
            echo render_pagination_controls($current_page, $total_pages, 'manage_requests.php'); 
            
            $_GET = $original_get; 
            // === SỬA LỖI PHÂN TRANG AJAX (KẾT THÚC) ===
            ?>

        </div>
    </div>
</div>

<?php
// === AJAX CHECK ===
if (!$is_ajax_request) {
    require_once '../_templates/_footer.php';
}
// === END AJAX CHECK ===
?>