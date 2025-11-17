<?php
// /functions/subject_functions.php
// ĐÃ NÂNG CẤP ĐỂ XỬ LÝ faculty_id

require_once __DIR__ . '/db_connection.php';

/**
 * (NÂNG CẤP) Lấy danh sách môn học (JOIN với Khoa) có phân trang + tìm kiếm.
 */
function get_all_subjects_paginated(PDO $pdo, int $limit, int $offset, string $search = '')
{
    // Thêm JOIN với bảng faculties
    $sql = "SELECT s.*, f.name AS faculty_name 
            FROM subjects s
            LEFT JOIN faculties f ON s.faculty_id = f.id";
    $params = [];

    if (!empty($search)) {
        // Thêm f.name vào tìm kiếm
        $sql .= " WHERE s.subject_code LIKE ? OR s.subject_name LIKE ? OR f.name LIKE ?";
        $params[] = "%" . $search . "%";
        $params[] = "%" . $search . "%";
        $params[] = "%" . $search . "%";
    }

    // Sửa lỗi SQL (LIMIT/OFFSET)
    $limit_int = (int) $limit;
    $offset_int = (int) $offset;
    $sql .= " ORDER BY s.id DESC LIMIT $limit_int OFFSET $offset_int";

    $stmt = $pdo->prepare($sql);

    foreach ($params as $index => $value) {
        $stmt->bindValue($index + 1, $value);
    }

    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * (NÂNG CẤP) Đếm tổng số môn học (có JOIN để tìm kiếm)
 */
function count_all_subjects(PDO $pdo, string $search = '')
{
    $sql = "SELECT COUNT(s.id) 
            FROM subjects s
            LEFT JOIN faculties f ON s.faculty_id = f.id";
    $params = [];

    if (!empty($search)) {
        $sql .= " WHERE s.subject_code LIKE ? OR s.subject_name LIKE ? OR f.name LIKE ?";
        $params[] = "%" . $search . "%";
        $params[] = "%" . $search . "%";
        $params[] = "%" . $search . "%";
    }

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return (int) $stmt->fetchColumn();
}

/**
 * (NÂNG CẤP) Lấy tất cả môn học, CÓ THỂ LỌC THEO KHOA.
 * (Hàm này sẽ dùng cho trang Đăng Ký Lịch của Giảng viên)
 */
function get_all_subjects(PDO $pdo, $faculty_id = null)
{
    $sql = "SELECT * FROM subjects";
    $params = [];

    if ($faculty_id !== null) {
        $sql .= " WHERE faculty_id = ?";
        $params[] = $faculty_id;
    }

    $sql .= " ORDER BY subject_name ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * Lấy thông tin môn học bằng ID.
 */
function get_subject_by_id(PDO $pdo, int $id)
{
    // Thêm faculty_id
    $stmt = $pdo->prepare("SELECT id, subject_code, subject_name, credits, faculty_id FROM subjects WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

/**
 * (NÂNG CẤP) Thêm môn học mới (với faculty_id)
 */
function add_subject(PDO $pdo, string $subject_code, string $subject_name, int $credits, $faculty_id)
{
    try {
        $sql = "INSERT INTO subjects (subject_code, subject_name, credits, faculty_id) VALUES (?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        // Chuyển ID rỗng thành NULL
        $faculty_id_to_insert = !empty($faculty_id) ? $faculty_id : null;
        return $stmt->execute([$subject_code, $subject_name, $credits, $faculty_id_to_insert]);
    } catch (PDOException $e) {
        return false;
    }
}

/**
 * (NÂNG CẤP) Cập nhật thông tin môn học (với faculty_id)
 */
function update_subject(PDO $pdo, int $id, string $subject_code, string $subject_name, int $credits, $faculty_id)
{
    try {
        $sql = "UPDATE subjects SET subject_code = ?, subject_name = ?, credits = ?, faculty_id = ? WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        // Chuyển ID rỗng thành NULL
        $faculty_id_to_update = !empty($faculty_id) ? $faculty_id : null;
        return $stmt->execute([$subject_code, $subject_name, $credits, $faculty_id_to_update, $id]);
    } catch (PDOException $e) {
        return false;
    }
}

/**
 * Xóa một môn học.
 */
function delete_subject(PDO $pdo, int $id)
{
    try {
        $sql = "DELETE FROM subjects WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([$id]);
    } catch (PDOException $e) {
        return false;
    }
}
?>