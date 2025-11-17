<?php
// /functions/schedule_functions.php
// ĐÃ SỬA LỖI CÚ PHÁP SQL (LIMIT/OFFSET)

/**
 * ==================================================================
 * === ĐÃ SỬA: Lọc theo KHOẢNG NGÀY (TUẦN) ===
 * ==================================================================
 *
 * Đếm tổng số lịch trình, hỗ trợ lọc và tìm kiếm.
 * Đã chuyển sang dùng tham số định danh (:name)
 */
function count_all_schedules(PDO $pdo, int $semester_id, $search = '', $faculty_id = null, $start_date = null, $end_date = null)
{
    $base_sql = "SELECT COUNT(s.id)
            FROM schedules AS s
            JOIN users AS u ON s.lecturer_id = u.id
            JOIN subjects AS sub ON s.subject_id = sub.id
            LEFT JOIN classes AS c ON s.class_id = c.id
            LEFT JOIN rooms AS r ON s.room_id = r.id
            WHERE s.semester_id = :semester_id";

    $params = [':semester_id' => $semester_id];

    if (!empty($faculty_id)) {
        $base_sql .= " AND u.faculty_id = :faculty_id";
        $params[':faculty_id'] = $faculty_id;
    }
    
    if (!empty($start_date) && !empty($end_date)) {
        $base_sql .= " AND s.schedule_date BETWEEN :start_date AND :end_date";
        $params[':start_date'] = $start_date;
        $params[':end_date'] = $end_date;
    }

    if (!empty($search)) {
        $search_term = "%" . $search . "%";
        $base_sql .= " AND (u.full_name LIKE :search1 OR sub.subject_name LIKE :search2 OR c.name LIKE :search3 OR r.name LIKE :search4)";
        $params[':search1'] = $search_term;
        $params[':search2'] = $search_term;
        $params[':search3'] = $search_term;
        $params[':search4'] = $search_term;
    }

    $stmt = $pdo->prepare($base_sql);
    $stmt->execute($params);
    return (int) $stmt->fetchColumn();
}


/**
 * ==================================================================
 * === ĐÃ SỬA: Lọc theo KHOẢNG NGÀY (TUẦN) ===
 * ==================================================================
 *
 * Lấy lịch trình theo trang, hỗ trợ lọc và tìm kiếm.
 * Đã chuyển sang dùng tham số định danh (:name)
 */
function get_schedules_paginated(PDO $pdo, int $semester_id, int $limit, int $offset, $search = '', $faculty_id = null, $start_date = null, $end_date = null)
{
    $base_sql = "SELECT s.id, s.schedule_date, s.start_time, s.end_time,
                   u.full_name AS lecturer_name, u.faculty_id,
                   sub.subject_name,
                   c.name AS class_name,
                   r.name AS room_name
            FROM schedules AS s
            JOIN users AS u ON s.lecturer_id = u.id
            JOIN subjects AS sub ON s.subject_id = sub.id
            LEFT JOIN classes AS c ON s.class_id = c.id
            LEFT JOIN rooms AS r ON s.room_id = r.id
            WHERE s.semester_id = :semester_id";

    $params = [':semester_id' => $semester_id];

    if (!empty($faculty_id)) {
        $base_sql .= " AND u.faculty_id = :faculty_id";
        $params[':faculty_id'] = $faculty_id;
    }

    if (!empty($start_date) && !empty($end_date)) {
        $base_sql .= " AND s.schedule_date BETWEEN :start_date AND :end_date";
        $params[':start_date'] = $start_date;
        $params[':end_date'] = $end_date;
    }

    if (!empty($search)) {
        $search_term = "%" . $search . "%";
        $base_sql .= " AND (u.full_name LIKE :search1 OR sub.subject_name LIKE :search2 OR c.name LIKE :search3 OR r.name LIKE :search4)";
        $params[':search1'] = $search_term;
        $params[':search2'] = $search_term;
        $params[':search3'] = $search_term;
        $params[':search4'] = $search_term;
    }

    // === SỬA LỖI SQL (BẮT ĐẦU) ===
    // Ép kiểu $limit và $offset thành SỐ NGUYÊN để đảm bảo an toàn
    $limit_int = (int) $limit;
    $offset_int = (int) $offset;
    
    // Chèn TRỰC TIẾP $limit và $offset vào SQL thay vì dùng tham số
    $order_sql = " ORDER BY s.schedule_date, s.start_time ASC LIMIT $limit_int OFFSET $offset_int";
    // === SỬA LỖI SQL (KẾT THÚC) ===
    
    $sql = $base_sql . $order_sql;
    $stmt = $pdo->prepare($sql);

    // Gán các tham số còn lại
    foreach ($params as $key => $value) {
        $stmt->bindValue($key, $value);
    }
    
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


/**
 * Lấy lịch trình của một giảng viên (theo cấu trúc MỚI).
 */
function get_schedules_by_lecturer(PDO $pdo, $lecturer_id)
{
    $sql = "SELECT s.id, s.schedule_date, s.start_time, s.end_time,
                   sub.subject_name, sub.subject_code,
                   c.name AS class_name,
                   r.name AS room_name
            FROM schedules AS s
            JOIN subjects AS sub ON s.subject_id = sub.id
            LEFT JOIN classes AS c ON s.class_id = c.id
            LEFT JOIN rooms AS r ON s.room_id = r.id
            WHERE s.lecturer_id = ?
            ORDER BY s.schedule_date, s.start_time ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$lecturer_id]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * Lấy thông tin một lịch trình bằng ID (theo cấu trúc MỚI).
 */
function get_schedule_by_id(PDO $pdo, $id)
{
    $stmt = $pdo->prepare("SELECT id, semester_id, lecturer_id, subject_id, schedule_date, class_id, room_id, start_time, end_time 
                          FROM schedules WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

/**
 * Thêm một lịch trình mới (theo cấu trúc MỚI).
 */
function add_schedule(PDO $pdo, $semester_id, $lecturer_id, $subject_id, $schedule_date, $class_id, $room_id, $start_time, $end_time)
{
    $sql = "INSERT INTO schedules (semester_id, lecturer_id, subject_id, schedule_date, class_id, room_id, start_time, end_time) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $class_id_to_insert = !empty($class_id) ? $class_id : null;
    $room_id_to_insert = !empty($room_id) ? $room_id : null;
    return $stmt->execute([$semester_id, $lecturer_id, $subject_id, $schedule_date, $class_id_to_insert, $room_id_to_insert, $start_time, $end_time]);
}

/**
 * Cập nhật một lịch trình (theo cấu trúc MỚI).
 */
function update_schedule(PDO $pdo, $id, $lecturer_id, $subject_id, $schedule_date, $class_id, $room_id, $start_time, $end_time)
{
    $sql = "UPDATE schedules SET 
                lecturer_id = ?, subject_id = ?, schedule_date = ?, 
                class_id = ?, room_id = ?, start_time = ?, end_time = ? 
            WHERE id = ?";
    $class_id_to_update = !empty($class_id) ? $class_id : null;
    $room_id_to_update = !empty($room_id) ? $room_id : null;
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$lecturer_id, $subject_id, $schedule_date, $class_id_to_update, $room_id_to_update, $start_time, $end_time, $id]);
}

/**
 * Xóa một lịch trình.
 */
function delete_schedule(PDO $pdo, $id)
{
    $sql = "DELETE FROM schedules WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$id]);
}

/**
 * Kiểm tra xung đột lịch (cho Giảng viên, Lớp, HOẶC Phòng).
 */
function checkScheduleConflict(PDO $pdo, $lecturer_id, $class_id, $room_id, $schedule_date, $start_time, $end_time, $exclude_schedule_id = null)
{
    // Đã chuyển sang dùng tham số định danh
    $sql = "SELECT s.*, u.full_name AS lecturer_name, c.name AS class_name, r.name AS room_name
            FROM schedules s
            LEFT JOIN users u ON s.lecturer_id = u.id
            LEFT JOIN classes c ON s.class_id = c.id
            LEFT JOIN rooms r ON s.room_id = r.id
            WHERE s.schedule_date = :schedule_date
            AND s.start_time < :end_time
            AND s.end_time > :start_time
            AND (s.lecturer_id = :lecturer_id";
    
    $params = [
        ':schedule_date' => $schedule_date,
        ':end_time' => $end_time,
        ':start_time' => $start_time,
        ':lecturer_id' => $lecturer_id
    ];

    if (!empty($class_id)) {
        $sql .= " OR s.class_id = :class_id";
        $params[':class_id'] = $class_id;
    }
    if (!empty($room_id)) {
        $sql .= " OR s.room_id = :room_id";
        $params[':room_id'] = $room_id;
    }
    $sql .= ")";
    if ($exclude_schedule_id !== null) {
        $sql .= " AND s.id != :exclude_id";
        $params[':exclude_id'] = $exclude_schedule_id;
    }
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $conflict = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($conflict) {
        if ($conflict['lecturer_id'] == $lecturer_id) {
            return "Xung đột: Giảng viên '{$conflict['lecturer_name']}' đã có lịch vào thời gian này.";
        }
        if (!empty($class_id) && $conflict['class_id'] == $class_id) {
            return "Xung đột: Lớp '{$conflict['class_name']}' đã có lịch vào thời gian này.";
        }
        if (!empty($room_id) && $conflict['room_id'] == $room_id) {
            return "Xung đột: Phòng '{$conflict['room_name']}' đã được sử dụng vào thời gian này.";
        }
    }
    return false;
}

/**
 * Chỉ kiểm tra xung đột PHÒNG HỌC tại một thời điểm cụ thể.
 * @param PDO $pdo
 * @return string|false
 */
function checkRoomAvailability(PDO $pdo, $room_id, $schedule_date, $start_time, $end_time, $exclude_schedule_id = null)
{
    // Đã chuyển sang dùng tham số định danh
    $sql = "SELECT s.id, c.name AS class_name, u.full_name AS lecturer_name
            FROM schedules s
            LEFT JOIN classes c ON s.class_id = c.id
            LEFT JOIN users u ON s.lecturer_id = u.id
            WHERE s.room_id = :room_id
            AND s.schedule_date = :schedule_date
            AND s.start_time < :end_time
            AND s.end_time > :start_time";

    $params = [
        ':room_id' => $room_id,
        ':schedule_date' => $schedule_date,
        ':end_time' => $end_time,
        ':start_time' => $start_time
    ];

    if ($exclude_schedule_id !== null) {
        $sql .= " AND s.id != :exclude_id";
        $params[':exclude_id'] = $exclude_schedule_id;
    }

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $conflict = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($conflict) {
        $class_info = $conflict['class_name'] ? "Lớp '{$conflict['class_name']}'" : "GV '{$conflict['lecturer_name']}'";
        return "ĐÃ CÓ LỚP: Phòng này đang được $class_info sử dụng.";
    }

    return false; // Phòng trống
}
?>