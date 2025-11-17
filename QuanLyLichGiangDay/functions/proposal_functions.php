<?php
// /functions/proposal_functions.php
// (FILE NÀY ĐÃ CHÍNH XÁC - KHÔNG CẦN SỬA)

/**
 * (HÀM QUAN TRỌNG) Đếm tổng số đề xuất đang chờ.
 * @param PDO $pdo
 * @return int
 */
function count_pending_proposals(PDO $pdo)
{
    $stmt = $pdo->query("SELECT COUNT(id) FROM schedule_proposals WHERE status = 'pending'");
    return (int) $stmt->fetchColumn();
}

/**
 * (NÂNG CẤP) Admin lấy các đề xuất đang chờ (có phân trang).
 * @param PDO $pdo
 * @param int $limit
 * @param int $offset
 * @return array
 */
function get_pending_proposals_paginated(PDO $pdo, int $limit, int $offset)
{
    $sql = "SELECT p.*, u.full_name AS lecturer_name, s.subject_name, c.name AS class_name, r.name AS room_name
            FROM schedule_proposals p
            JOIN users u ON p.lecturer_id = u.id
            JOIN subjects s ON p.subject_id = s.id
            LEFT JOIN classes c ON p.class_id = c.id
            LEFT JOIN rooms r ON p.room_id = r.id
            WHERE p.status = 'pending'
            ORDER BY p.created_at ASC";
            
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
 * Giảng viên thêm một đề xuất lịch trình mới.
 * @param PDO $pdo
 * @return bool
 */
function add_schedule_proposal(PDO $pdo, $lecturer_id, $semester_id, $subject_id, $class_id, $room_id, $schedule_date, $start_time, $end_time)
{
    $sql = "INSERT INTO schedule_proposals (lecturer_id, semester_id, subject_id, class_id, room_id, schedule_date, start_time, end_time) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $class_id_to_insert = !empty($class_id) ? $class_id : null;
    $room_id_to_insert = !empty($room_id) ? $room_id : null;
    return $stmt->execute([$lecturer_id, $semester_id, $subject_id, $class_id_to_insert, $room_id_to_insert, $schedule_date, $start_time, $end_time]);
}

/**
 * Admin lấy tất cả các đề xuất đang chờ (phiên bản cũ, không phân trang).
 * @param PDO $pdo
 * @return array
 */
function get_pending_proposals(PDO $pdo)
{
    $sql = "SELECT p.*, u.full_name AS lecturer_name, s.subject_name, c.name AS class_name, r.name AS room_name
            FROM schedule_proposals p
            JOIN users u ON p.lecturer_id = u.id
            JOIN subjects s ON p.subject_id = s.id
            LEFT JOIN classes c ON p.class_id = c.id
            LEFT JOIN rooms r ON p.room_id = r.id
            WHERE p.status = 'pending'
            ORDER BY p.created_at ASC";
    return $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * Lấy một đề xuất bằng ID.
 * @param PDO $pdo
 * @param int $id
 * @return array|false
 */
function get_proposal_by_id(PDO $pdo, $id)
{
    $stmt = $pdo->prepare("SELECT * FROM schedule_proposals WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

/**
 * Admin từ chối một đề xuất.
 * @param PDO $pdo
 * @param int $id
 * @param string $reason
 * @return bool
 */
function reject_proposal(PDO $pdo, $id, $reason)
{
    $sql = "UPDATE schedule_proposals SET status = 'rejected', rejection_reason = ? WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$reason, $id]);
}

/**
 * Admin phê duyệt một đề xuất.
 * (Đây là hàm phức tạp nhất: vừa cập nhật status, vừa thêm vào bảng schedules)
 * @param PDO $pdo
 * @param array $proposal
 * @return bool
 */
function approve_proposal(PDO $pdo, $proposal)
{
    // Nạp hàm add_schedule
    if (!function_exists('add_schedule')) {
        require_once 'schedule_functions.php';
    }

    try {
        $pdo->beginTransaction();

        // 1. Thêm lịch trình mới vào bảng `schedules`
        $add_success = add_schedule(
            $pdo,
            $proposal['semester_id'],
            $proposal['lecturer_id'],
            $proposal['subject_id'],
            $proposal['schedule_date'],
            $proposal['class_id'],
            $proposal['room_id'],
            $proposal['start_time'],
            $proposal['end_time']
        );

        if (!$add_success) {
            throw new Exception("Không thể thêm vào bảng schedules.");
        }

        // 2. Cập nhật trạng thái của đề xuất
        $sql = "UPDATE schedule_proposals SET status = 'approved' WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$proposal['id']]);

        $pdo->commit();
        return true;

    } catch (Exception $e) {
        $pdo->rollBack();
        error_log($e->getMessage()); // Ghi lại lỗi
        return false;
    }
}
?>