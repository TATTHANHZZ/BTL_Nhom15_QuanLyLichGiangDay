<?php
// /functions/request_functions.php
// FILE NÀY ĐÃ CHÍNH XÁC - KHÔNG CẦN SỬA

/**
 * (HÀM QUAN TRỌNG) Đếm số lượng yêu cầu đang chờ xử lý.
 * @param PDO $pdo
 * @return int
 */
function count_pending_requests(PDO $pdo)
{
    $stmt = $pdo->query("SELECT COUNT(id) FROM schedule_requests WHERE status = 'pending'");
    return (int) $stmt->fetchColumn();
}

/**
 * (NÂNG CẤP) Lấy tất cả các yêu cầu đang chờ xử lý (có phân trang).
 *
 * @param PDO $pdo
 * @param int $limit
 * @param int $offset
 * @return array
 */
function get_pending_requests_paginated(PDO $pdo, int $limit, int $offset)
{
    $sql = "SELECT sr.*, u.full_name as requester_name, 
                   c.name AS class_name, s.schedule_date, s.start_time, s.end_time, 
                   sub.subject_name
            FROM schedule_requests sr
            JOIN users u ON sr.requester_id = u.id
            JOIN schedules s ON sr.schedule_id = s.id
            JOIN subjects sub ON s.subject_id = sub.id
            LEFT JOIN classes c ON s.class_id = c.id
            WHERE sr.status = 'pending'
            ORDER BY sr.created_at ASC";
            
    // Ép kiểu $limit và $offset thành SỐ NGUYÊN để đảm bảo an toàn
    $limit_int = (int) $limit;
    $offset_int = (int) $offset;
    
    // Chèn TRỰC TIẾP $limit và $offset vào SQL
    $sql .= " LIMIT $limit_int OFFSET $offset_int";

    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * Lấy các yêu cầu đang chờ (phiên bản cũ, dùng cho dashboard).
 * @param PDO $pdo
 * @param int|null $limit
 * @return array
 */
function get_pending_requests(PDO $pdo, $limit = null)
{
    $sql = "SELECT sr.*, u.full_name as requester_name, 
                   c.name AS class_name, s.schedule_date, s.start_time, s.end_time, 
                   sub.subject_name
            FROM schedule_requests sr
            JOIN users u ON sr.requester_id = u.id
            JOIN schedules s ON sr.schedule_id = s.id
            JOIN subjects sub ON s.subject_id = sub.id
            LEFT JOIN classes c ON s.class_id = c.id
            WHERE sr.status = 'pending'
            ORDER BY sr.created_at ASC";

    if ($limit !== null) {
        $sql .= " LIMIT " . intval($limit);
    }

    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * Thêm một yêu cầu thay đổi lịch trình mới.
 * @param PDO $pdo
 * @return bool
 */
function add_schedule_request(PDO $pdo, $schedule_id, $requester_id, $request_type, $new_date, $new_start_time, $new_end_time, $new_location, $reason)
{
    $sql = "INSERT INTO schedule_requests (schedule_id, requester_id, request_type, new_date, new_start_time, new_end_time, new_location, reason) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([
        $schedule_id,
        $requester_id,
        $request_type,
        empty($new_date) ? null : $new_date,
        empty($new_start_time) ? null : $new_start_time,
        empty($new_end_time) ? null : $new_end_time,
        empty($new_location) ? null : $new_location,
        $reason
    ]);
}

/**
 * Lấy một yêu cầu bằng ID.
 * @param PDO $pdo
 * @param int $request_id
 * @return array|false
 */
function get_request_by_id(PDO $pdo, $request_id)
{
    $stmt = $pdo->prepare("SELECT * FROM schedule_requests WHERE id = ?");
    $stmt->execute([$request_id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

/**
 * Cập nhật trạng thái của một yêu cầu.
 * @param PDO $pdo
 * @param int $request_id
 * @param string $status 'approved' hoặc 'rejected'
 * @return bool
 */
function update_request_status(PDO $pdo, $request_id, $status)
{
    $stmt = $pdo->prepare("UPDATE schedule_requests SET status = ? WHERE id = ?");
    return $stmt->execute([$status, $request_id]);
}

/**
 * Lấy các yêu cầu gần đây của một giảng viên (để làm thông báo).
 * @param PDO $pdo
 * @param int $lecturer_id
 * @param int $limit Số lượng yêu cầu muốn lấy
 * @return array
 */
function get_requests_by_lecturer(PDO $pdo, $lecturer_id, $limit = 5)
{
    $sql = "SELECT sr.status, sr.request_type, sr.reason, sr.created_at, 
                   sub.subject_name, c.name AS class_name
            FROM schedule_requests sr
            JOIN schedules s ON sr.schedule_id = s.id
            JOIN subjects sub ON s.subject_id = sub.id
            LEFT JOIN classes c ON s.class_id = c.id
            WHERE sr.requester_id = ?
            ORDER BY sr.created_at DESC
            LIMIT ?";

    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(1, $lecturer_id, PDO::PARAM_INT);
    $stmt->bindValue(2, $limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>