<?php
// /functions/semester_functions.php
// ĐÃ SỬA LỖI SQL (LIMIT/OFFSET) VÀ BỔ SUNG CÁC HÀM BỊ THIẾU

/**
 * (HÀM MỚI) Đếm tổng số học kỳ.
 * @param PDO $pdo
 * @return int
 */
function count_all_semesters(PDO $pdo)
{
    $stmt = $pdo->query("SELECT COUNT(id) FROM semesters");
    return (int) $stmt->fetchColumn();
}

/**
 * (HÀM MỚI) Lấy học kỳ theo trang (phân trang).
 * @param PDO $pdo
 * @param int $limit
 * @param int $offset
 * @return array
 */
function get_semesters_paginated(PDO $pdo, int $limit, int $offset)
{
    // === SỬA LỖI SQL (BẮT ĐẦU) ===
    $limit_int = (int) $limit;
    $offset_int = (int) $offset;
    
    $sql = "SELECT * FROM semesters ORDER BY start_date DESC LIMIT $limit_int OFFSET $offset_int";
    // === SỬA LỖI SQL (KẾT THÚC) ===

    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * Lấy tất cả các học kỳ (cho dropdown).
 * @param PDO $pdo
 * @return array
 */
function get_all_semesters(PDO $pdo)
{
    $stmt = $pdo->query("SELECT * FROM semesters ORDER BY start_date DESC");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * Thêm một học kỳ mới.
 * @param PDO $pdo
 * @param string $name
 * @param string $start_date
 * @param string $end_date
 * @return bool
 */
function add_semester(PDO $pdo, $name, $start_date, $end_date)
{
    try {
        $sql = "INSERT INTO semesters (name, start_date, end_date) VALUES (?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([$name, $start_date, $end_date]);
    } catch (PDOException $e) {
        // Lỗi nếu trùng tên
        return false;
    }
}

/**
 * Kích hoạt một học kỳ và vô hiệu hóa các học kỳ khác.
 * @param PDO $pdo
 * @param int $id
 * @return bool
 */
function set_active_semester(PDO $pdo, $id)
{
    try {
        $pdo->beginTransaction();
        // Vô hiệu hóa tất cả các học kỳ khác
        $stmt_deactivate = $pdo->prepare("UPDATE semesters SET is_active = 0");
        $stmt_deactivate->execute();

        // Kích hoạt học kỳ được chọn
        $stmt_activate = $pdo->prepare("UPDATE semesters SET is_active = 1 WHERE id = ?");
        $stmt_activate->execute([$id]);

        $pdo->commit();
        return true;
    } catch (Exception $e) {
        $pdo->rollBack();
        return false;
    }
}

/**
 * Lấy học kỳ đang được kích hoạt.
 * @param PDO $pdo
 * @return array|false
 */
function get_active_semester(PDO $pdo)
{
    $stmt = $pdo->query("SELECT * FROM semesters WHERE is_active = 1 LIMIT 1");
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

/**
 * ==================================================================
 * === HÀM MỚI ĐỂ TẠO DANH SÁCH TUẦN ===
 * ==================================================================
 */
function generate_week_list_from_range($start_date_str, $end_date_str) {
    $week_list = [];
    
    if (!$start_date_str || !$end_date_str) {
        return $week_list;
    }

    try {
        $start_date = new DateTime($start_date_str);
        $end_date = new DateTime($end_date_str);
    } catch (Exception $e) {
        return $week_list;
    }

    if ($start_date->format('N') != 1) {
        $start_date->modify('monday this week');
    }

    $week_number = 1;

    while ($start_date <= $end_date) {
        $current_week_end = clone $start_date;
        $current_week_end->modify('sunday this week');

        $display_start = $start_date->format('d/m/Y');
        $display_end = $current_week_end->format('d/m/Y');
        
        $value_start = $start_date->format('Y-m-d');
        $value_end = $current_week_end->format('Y-m-d');

        $text = "Tuần $week_number [Từ $display_start -- Đến $display_end]";
        $value = $value_start . '_' . $value_end;

        $week_list[] = [
            'value' => $value,
            'text' => $text
        ];

        $start_date->modify('next monday');
        $week_number++;
    }

    return $week_list;
}

// === BỔ SUNG CÁC HÀM BỊ THIẾU (SỬA LỖI "UNKNOWN FUNCTION") ===

/**
 * Lấy thông tin một học kỳ bằng ID.
 * (Hàm này bị thiếu)
 * @param PDO $pdo
 * @param int $id
 * @return array|false
 */
function get_semester_by_id(PDO $pdo, $id)
{
    $stmt = $pdo->prepare("SELECT * FROM semesters WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

/**
 * Cập nhật thông tin học kỳ.
 * (Hàm này bị thiếu)
 * @param PDO $pdo
 * @param int $id
 * @param string $name
 * @param string $start_date
 * @param string $end_date
 * @return bool
 */
function update_semester(PDO $pdo, $id, $name, $start_date, $end_date)
{
    try {
        $sql = "UPDATE semesters SET name = ?, start_date = ?, end_date = ? WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([$name, $start_date, $end_date, $id]);
    } catch (PDOException $e) {
        // Lỗi nếu trùng tên
        error_log("Lỗi update_semester: " . $e->getMessage());
        return false;
    }
}

/**
 * Xóa một học kỳ.
 * (Hàm này bị thiếu)
 * @param PDO $pdo
 * @param int $id
 * @return bool
 */
function delete_semester(PDO $pdo, $id)
{
    try {
        $sql = "DELETE FROM semesters WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([$id]);
    } catch (PDOException $e) {
        // Lỗi nếu học kỳ đang được sử dụng (ràng buộc khóa ngoại)
        error_log("Lỗi delete_semester: " . $e->getMessage());
        return false;
    }
}

?>