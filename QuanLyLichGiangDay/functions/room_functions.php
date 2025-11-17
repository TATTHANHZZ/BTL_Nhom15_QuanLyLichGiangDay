<?php
// /functions/room_functions.php
// ĐÃ SỬA LỖI CÚ PHÁP SQL (LIMIT/OFFSET)

/**
 * Lấy tất cả các phòng học (theo thứ tự tòa nhà, tên).
 * @param PDO $pdo
 * @return array
 */
function get_all_rooms(PDO $pdo)
{
    $stmt = $pdo->query("SELECT * FROM rooms ORDER BY building, name ASC");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * Lấy một TRANG của các phòng học (phân trang).
 * @param PDO $pdo
 * @param int $limit Số lượng mỗi trang
 * @param int $offset Vị trí bắt đầu
 * @return array
 */
function get_all_rooms_paginated(PDO $pdo, int $limit, int $offset)
{
    // === SỬA LỖI SQL (BẮT ĐẦU) ===
    $limit_int = (int) $limit;
    $offset_int = (int) $offset;
    
    $sql = "SELECT * FROM rooms ORDER BY id DESC LIMIT $limit_int OFFSET $offset_int";
    // === SỬA LỖI SQL (KẾT THÚC) ===
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * Đếm tổng số phòng học.
 * @param PDO $pdo
 * @return int
 */
function count_all_rooms(PDO $pdo)
{
    $stmt = $pdo->query("SELECT COUNT(id) FROM rooms");
    return (int) $stmt->fetchColumn();
}

/**
 * Lấy thông tin một phòng học bằng ID.
 * @param PDO $pdo
 * @param int $id
 * @return array|false
 */
function get_room_by_id(PDO $pdo, $id)
{
    $stmt = $pdo->prepare("SELECT * FROM rooms WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

/**
 * Thêm một phòng học mới.
 * @param PDO $pdo
 * @param string $name Tên phòng (ví dụ: 301-A2)
 * @param string $building Tòa nhà (ví dụ: A2)
 * @return bool
 */
function add_room(PDO $pdo, $name, $building)
{
    try {
        $sql = "INSERT INTO rooms (name, building) VALUES (?, ?)";
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([$name, $building]);
    } catch (PDOException $e) {
        error_log("Lỗi thêm phòng: " . $e->getMessage());
        return false;
    }
}

/**
 * Cập nhật thông tin phòng học.
 * @param PDO $pdo
 * @param int $id
 * @param string $name
 * @param string $building
 * @return bool
 */
function update_room(PDO $pdo, $id, $name, $building)
{
    try {
        $sql = "UPDATE rooms SET name = ?, building = ? WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([$name, $building, $id]);
    } catch (PDOException $e) {
        error_log("Lỗi cập nhật phòng: " . $e->getMessage());
        return false;
    }
}

/**
 * Xóa một phòng học.
 * @param PDO $pdo
 * @param int $id
 * @return bool
 */
function delete_room(PDO $pdo, $id)
{
    try {
        $sql = "DELETE FROM rooms WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([$id]);
    } catch (PDOException $e) {
        error_log("Lỗi xóa phòng: " . $e->getMessage());
        return false;
    }
}

/**
 * Tìm ID của một phòng dựa vào tên chính xác hoặc tương đối.
 * @param PDO $pdo
 * @param string $name
 * @return int|false
 */
function get_room_id_by_name(PDO $pdo, $name)
{
    // Tìm tên chính xác trước
    $stmt = $pdo->prepare("SELECT id FROM rooms WHERE name = ? LIMIT 1");
    $stmt->execute([$name]);
    $result = $stmt->fetchColumn();

    if ($result) {
        return (int)$result;
    }

    // Nếu không có, thử tìm tương đối
    $stmt = $pdo->prepare("SELECT id FROM rooms WHERE name LIKE ? LIMIT 1");
    $stmt->execute(['%' . $name . '%']);
    $result = $stmt->fetchColumn();
    
    return $result ? (int)$result : false;
}
?>