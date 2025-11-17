<?php
// /functions/class_functions.php
// ĐÃ SỬA LỖI CÚ PHÁP SQL (LIMIT/OFFSET)

require_once __DIR__ . '/db_connection.php';

/**
 * ==================================================================
 * === HÀM MỚI: Kiểm tra tên lớp trùng lặp trong 1 khoa ===
 * ==================================================================
 *
 * @param PDO $pdo
 * @param string $name Tên lớp cần kiểm tra
 * @param int $faculty_id ID của khoa
 * @param int|null $exclude_id ID của lớp cần bỏ qua (dùng khi CẬP NHẬT)
 * @return bool True nếu tên đã tồn tại, False nếu chưa
 */
function check_class_name_exists(PDO $pdo, $name, $faculty_id, $exclude_id = null)
{
    $sql = "SELECT id FROM classes WHERE name = :name AND faculty_id = :faculty_id";
    $params = [
        ':name' => $name,
        ':faculty_id' => $faculty_id
    ];

    if ($exclude_id !== null) {
        $sql .= " AND id != :exclude_id";
        $params[':exclude_id'] = $exclude_id;
    }

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetch() !== false;
}

/**
 * ==================================================================
 * === ĐÃ SỬA: Thêm logic kiểm tra trùng lặp (Yêu cầu 1) ===
 * ==================================================================
 *
 * @return bool|string True nếu thành công, 'duplicate_name' nếu trùng
 */
function add_class(PDO $pdo, $name, $faculty_id)
{
    // Yêu cầu 1: Kiểm tra trùng tên
    if (check_class_name_exists($pdo, $name, $faculty_id)) {
        return 'duplicate_name';
    }

    $sql = "INSERT INTO classes (name, faculty_id) VALUES (?, ?)";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$name, $faculty_id]);
}

/**
 * ==================================================================
 * === ĐÃ SỬA: Thêm logic kiểm tra trùng lặp (Yêu cầu 1) ===
 * ==================================================================
 *
 * @return bool|string True nếu thành công, 'duplicate_name' nếu trùng
 */
function update_class(PDO $pdo, $id, $name, $faculty_id)
{
    // Yêu cầu 1: Kiểm tra trùng tên (loại trừ chính nó)
    if (check_class_name_exists($pdo, $name, $faculty_id, $id)) {
        return 'duplicate_name';
    }

    $sql = "UPDATE classes SET name = ?, faculty_id = ? WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$name, $faculty_id, $id]);
}

/**
 * ==================================================================
 * === ĐÃ SỬA: Thêm logic lọc (Yêu cầu 2) ===
 * ==================================================================
 */
function count_all_classes(PDO $pdo, $faculty_id = null)
{
    $sql = "SELECT COUNT(id) FROM classes";
    $params = [];

    if (!empty($faculty_id)) {
        $sql .= " WHERE faculty_id = :faculty_id";
        $params[':faculty_id'] = $faculty_id;
    }

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return (int) $stmt->fetchColumn();
}

/**
 * ==================================================================
 * === ĐÃ SỬA: Thêm logic lọc (Yêu cầu 2) ===
 * ==================================================================
 *
 * Lấy danh sách lớp (đã JOIN với khoa) có phân trang và lọc
 */
function get_classes_paginated(PDO $pdo, int $limit, int $offset, $faculty_id = null)
{
    $sql = "SELECT c.id, c.name, c.faculty_id, f.name AS faculty_name 
            FROM classes AS c
            JOIN faculties AS f ON c.faculty_id = f.id";
    $params = [];

    if (!empty($faculty_id)) {
        $sql .= " WHERE c.faculty_id = :faculty_id";
        $params[':faculty_id'] = $faculty_id;
    }

    // === SỬA LỖI SQL (BẮT ĐẦU) ===
    $limit_int = (int) $limit;
    $offset_int = (int) $offset;
    $sql .= " ORDER BY c.name ASC LIMIT $limit_int OFFSET $offset_int";
    // === SỬA LỖI SQL (KẾT THÚC) ===
    
    $stmt = $pdo->prepare($sql);

    // Bind các tham số lọc (nếu có)
    foreach ($params as $key => $value) {
        $stmt->bindValue($key, $value);
    }
    
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * Lấy 1 lớp bằng ID (dùng cho modal sửa)
 */
function get_class_by_id(PDO $pdo, $id)
{
    $stmt = $pdo->prepare("SELECT * FROM classes WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

/**
 * Lấy tất cả các lớp (dùng cho dropdown)
 */
function get_all_classes(PDO $pdo)
{
    $stmt = $pdo->query("SELECT c.id, c.name, f.name AS faculty_name 
                         FROM classes AS c 
                         JOIN faculties AS f ON c.faculty_id = f.id
                         ORDER BY f.name, c.name");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * Xóa một lớp học
 */
function delete_class(PDO $pdo, $id)
{
    try {
        $sql = "DELETE FROM classes WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([$id]);
    } catch (PDOException $e) {
        // Lỗi nếu lớp đang được sử dụng (ràng buộc khóa ngoại)
        return false;
    }
}
?>