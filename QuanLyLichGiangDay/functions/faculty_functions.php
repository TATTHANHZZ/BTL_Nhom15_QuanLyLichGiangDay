<?php
// /functions/faculty_functions.php
// ĐÃ SỬA LỖI CÚ PHÁP SQL (LIMIT/OFFSET)

/**
 * (HÀM MỚI) Đếm tổng số khoa.
 * @param PDO $pdo
 * @return int
 */
function count_all_faculties(PDO $pdo)
{
    $stmt = $pdo->query("SELECT COUNT(id) FROM faculties");
    return (int) $stmt->fetchColumn();
}

/**
 * (HÀM MỚI) Lấy khoa theo trang (phân trang).
 * @param PDO $pdo
 * @param int $limit Số lượng mục mỗi trang
 * @param int $offset Vị trí bắt đầu
 * @return array
 */
function get_faculties_paginated(PDO $pdo, int $limit, int $offset)
{
    // === SỬA LỖI SQL (BẮT ĐẦU) ===
    $limit_int = (int) $limit;
    $offset_int = (int) $offset;
    
    $sql = "SELECT * FROM faculties ORDER BY name ASC LIMIT $limit_int OFFSET $offset_int";
    // === SỬA LỖI SQL (KẾT THÚC) ===
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * Lấy tất cả các khoa (để dùng cho dropdown hoặc các mục đích khác).
 * @param PDO $pdo
 * @return array
 */
function get_all_faculties(PDO $pdo)
{
    $stmt = $pdo->query("SELECT * FROM faculties ORDER BY name ASC");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * Thêm một khoa mới.
 * @param PDO $pdo
 * @param string $name
 * @return bool
 */
function add_faculty(PDO $pdo, $name)
{
    try {
        $sql = "INSERT INTO faculties (name) VALUES (?)";
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([$name]);
    } catch (PDOException $e) {
        // Lỗi nếu trùng tên
        return false;
    }
}

/**
 * Cập nhật tên khoa.
 * @param PDO $pdo
 * @param int $id
 * @param string $name
 * @return bool
 */
function update_faculty(PDO $pdo, $id, $name)
{
    try {
        $sql = "UPDATE faculties SET name = ? WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([$name, $id]);
    } catch (PDOException $e) {
        return false;
    }
}

/**
 * Xóa một khoa.
 * @param PDO $pdo
 * @param int $id
 * @return bool
 */
function delete_faculty(PDO $pdo, $id)
{
    try {
        $sql = "DELETE FROM faculties WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([$id]);
    } catch (PDOException $e) {
        // Lỗi nếu khoa đang được sử dụng (ràng buộc khóa ngoại)
        return false;
    }
}
?>