<?php
// /functions/lecturer_functions.php

/**
 * Lấy danh sách tất cả các giảng viên (ID và Tên) để hiển thị trong form.
 * @param PDO $pdo
 * @return array
 */
function get_all_lecturers(PDO $pdo)
{
    $stmt = $pdo->query("SELECT id, full_name FROM users WHERE role = 'lecturer' ORDER BY full_name ASC");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * Lấy danh sách giảng viên thuộc một khoa cụ thể.
 * @param PDO $pdo
 * @param int $faculty_id ID của khoa
 * @return array
 */
function get_lecturers_by_faculty_id(PDO $pdo, $faculty_id)
{
    $sql = "SELECT id, full_name 
            FROM users 
            WHERE role = 'lecturer' AND faculty_id = ? 
            ORDER BY full_name ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$faculty_id]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>