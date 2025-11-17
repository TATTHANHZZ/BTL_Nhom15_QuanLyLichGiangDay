<?php
// /functions/dashboard_functions.php

/**
 * Lấy các số liệu thống kê tổng quan cho Admin Dashboard.
 * @param PDO $pdo
 * @param int|null $active_semester_id ID của học kỳ đang hoạt động
 * @return array
 */
function get_admin_dashboard_stats(PDO $pdo, $active_semester_id)
{
    $stats = [];

    // Đếm tổng số giảng viên
    $stmt_lecturers = $pdo->query("SELECT COUNT(id) FROM users WHERE role = 'lecturer'");
    $stats['total_lecturers'] = $stmt_lecturers->fetchColumn();

    // Đếm tổng số môn học
    $stmt_subjects = $pdo->query("SELECT COUNT(id) FROM subjects");
    $stats['total_subjects'] = $stmt_subjects->fetchColumn();

    // Đếm tổng số lịch trình trong học kỳ hiện tại
    if ($active_semester_id) {
        $stmt_schedules = $pdo->prepare("SELECT COUNT(id) FROM schedules WHERE semester_id = ?");
        $stmt_schedules->execute([$active_semester_id]);
        $stats['total_schedules'] = $stmt_schedules->fetchColumn();
    } else {
        $stats['total_schedules'] = 0;
    }

    return $stats;
}

/**
 * Lấy lịch trình của ngày hôm nay cho tất cả giảng viên trong học kỳ.
 * === ĐÃ SỬA LỖI ===
 * Đã thay s.class_name bằng c.name AS class_name
 * @param PDO $pdo
 * @param int $active_semester_id
 * @return array
 */
function get_today_schedules_for_admin(PDO $pdo, $active_semester_id)
{
    // SỬA LỖI: Chọn c.name (từ bảng classes) thay vì s.class_name
    $sql = "SELECT c.name as class_name, s.start_time, s.end_time, r.name as room_name, u.full_name AS lecturer_name, sub.subject_name
            FROM schedules s
            JOIN users u ON s.lecturer_id = u.id
            JOIN subjects sub ON s.subject_id = sub.id
            LEFT JOIN classes c ON s.class_id = c.id
            LEFT JOIN rooms r ON s.room_id = r.id
            WHERE s.semester_id = ? AND s.schedule_date = CURDATE()
            ORDER BY s.start_time";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$active_semester_id]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * Lấy tiết học sắp tới gần nhất của một giảng viên.
 * (Đã sửa ở lần trước, giữ nguyên)
 * @param PDO $pdo
 * @param int $lecturer_id
 * @return array|false
 */
function get_lecturer_next_schedule(PDO $pdo, $lecturer_id)
{
    $sql = "SELECT s.*, sub.subject_name, c.name AS class_name, r.name AS room_name
            FROM schedules s
            JOIN subjects sub ON s.subject_id = sub.id
            LEFT JOIN classes c ON s.class_id = c.id
            LEFT JOIN rooms r ON s.room_id = r.id
            WHERE s.lecturer_id = ?
            AND (
                s.schedule_date > CURDATE() 
                OR (s.schedule_date = CURDATE() AND s.start_time > CURTIME())
            )
            ORDER BY s.schedule_date ASC, s.start_time ASC
            LIMIT 1";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$lecturer_id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

/**
 * Kiểm tra lớp học sắp diễn ra của một giảng viên (trong vòng 30 phút tới).
 * (Đã sửa ở lần trước, giữ nguyên)
 * @param PDO $pdo
 * @param int $lecturer_id
 * @param int $minutes_before
 * @return array|false
 */
function get_upcoming_class_reminder(PDO $pdo, $lecturer_id, $minutes_before = 30)
{
    $sql = "SELECT c.name AS class_name, s.start_time, r.name AS room_name, sub.subject_name
            FROM schedules s
            JOIN subjects sub ON s.subject_id = sub.id
            LEFT JOIN classes c ON s.class_id = c.id
            LEFT JOIN rooms r ON s.room_id = r.id
            WHERE s.lecturer_id = :lecturer_id
              AND s.schedule_date = CURDATE()
              AND s.start_time > CURTIME()
              AND s.start_time <= ADDTIME(CURTIME(), :reminder_time)
            ORDER BY s.start_time
            LIMIT 1";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':lecturer_id' => $lecturer_id,
        ':reminder_time' => "00:$minutes_before:00"
    ]);

    return $stmt->fetch(PDO::FETCH_ASSOC);
}
/**
 * Lấy dữ liệu biểu đồ: Đếm Giảng viên theo Khoa.
 * @param PDO $pdo
 * @return array
 */
function get_chart_lecturers_by_faculty(PDO $pdo)
{
    $sql = "SELECT f.name, COUNT(u.id) AS count 
            FROM faculties f
            LEFT JOIN users u ON f.id = u.faculty_id AND u.role = 'lecturer'
            GROUP BY f.id
            ORDER BY f.name ASC";
    $stmt = $pdo->query($sql);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * Lấy dữ liệu biểu đồ: Đếm Lịch trình theo Khoa (trong học kỳ).
 * @param PDO $pdo
 * @param int|null $semester_id
 * @return array
 */
function get_chart_schedule_by_faculty(PDO $pdo, $semester_id)
{
    if (!$semester_id) {
        return [];
    }

    $sql = "SELECT f.name, COUNT(s.id) AS count
            FROM schedules s
            JOIN users u ON s.lecturer_id = u.id
            JOIN faculties f ON u.faculty_id = f.id
            WHERE s.semester_id = :semester_id
            GROUP BY f.id
            ORDER BY count DESC";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':semester_id' => $semester_id]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * Lấy dữ liệu biểu đồ: Đếm Yêu cầu theo Trạng thái (trong học kỳ).
 * @param PDO $pdo
 * @param int|null $semester_id
 * @return array
 */
function get_chart_request_stats(PDO $pdo, $semester_id)
{
    if (!$semester_id) {
        return [];
    }
    
    $sql = "SELECT sr.status, COUNT(sr.id) AS count 
            FROM schedule_requests sr
            JOIN schedules s ON sr.schedule_id = s.id
            WHERE s.semester_id = :semester_id
            GROUP BY sr.status";
            
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':semester_id' => $semester_id]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * === HÀM MỚI CHO BIỂU ĐỒ (KẾT THÚC) ===
 * ==================================================================
 */
/**
 * ==================================================================
 * === HÀM MỚI: LẤY CÁC LỊCH ĐANG DIỄN RA ===
 * ==================================================================
 *
 * Lấy danh sách các lịch đang diễn ra NGAY BÂY GIỜ.
 * @param PDO $pdo
 * @param int $active_semester_id
 * @return array
 */
function get_current_schedules_for_admin(PDO $pdo, $active_semester_id)
{
    $sql = "SELECT c.name as class_name, r.name as room_name, u.full_name AS lecturer_name, sub.subject_name
            FROM schedules s
            JOIN users u ON s.lecturer_id = u.id
            JOIN subjects sub ON s.subject_id = sub.id
            LEFT JOIN classes c ON s.class_id = c.id
            LEFT JOIN rooms r ON s.room_id = r.id
            WHERE s.semester_id = ? 
              AND s.schedule_date = CURDATE()
              AND s.start_time <= CURTIME()
              AND s.end_time > CURTIME()
            ORDER BY r.name, s.start_time";
            
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$active_semester_id]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

?>
?>