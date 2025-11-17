<?php
// /functions/announcement_functions.php

/**
 * (HÀM MỚI) Đếm tổng số thông báo cho Admin (cả chung và cá nhân).
 * @param PDO $pdo
 * @return int
 */
function count_admin_announcements(PDO $pdo)
{
    $stmt = $pdo->query("SELECT COUNT(id) FROM announcements");
    return (int) $stmt->fetchColumn();
}

/**
 * (HÀM MỚI) Lấy thông báo theo trang cho Admin (cả chung và cá nhân).
 * @param PDO $pdo
 * @param int $limit
 * @param int $offset
 * @return array
 */
function get_admin_announcements_paginated(PDO $pdo, int $limit, int $offset)
{
    $sql = "SELECT a.*, u_author.full_name AS author_name, u_recipient.full_name AS recipient_name
            FROM announcements a
            JOIN users u_author ON a.author_id = u_author.id
            LEFT JOIN users u_recipient ON a.recipient_id = u_recipient.id
            ORDER BY a.created_at DESC
            LIMIT :limit OFFSET :offset";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * Tạo một thông báo CHUNG (cho tất cả mọi người).
 * @param PDO $pdo
 * @param int $author_id ID của người tạo (Admin)
 * @param string $title Tiêu đề
 * @param string $content Nội dung
 * @return bool
 */
function create_announcement(PDO $pdo, $author_id, $title, $content)
{
    // Thêm trường 'recipient_id' là NULL để đánh dấu đây là thông báo chung
    $sql = "INSERT INTO announcements (author_id, title, content, recipient_id) VALUES (?, ?, ?, NULL)";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$author_id, $title, $content]);
}

/**
 * Tạo một thông báo CÁ NHÂN (chỉ cho một người dùng cụ thể).
 * @param PDO $pdo
 * @param int $recipient_id ID của người nhận
 * @param string $title Tiêu đề
 * @param string $content Nội dung
 * @return bool
 */
function create_announcement_for_user(PDO $pdo, $recipient_id, $title, $content)
{
    // author_id = 1 (Giả sử hệ thống/Admin luôn là người gửi)
    $author_id = 1;
    $sql = "INSERT INTO announcements (author_id, title, content, recipient_id) VALUES (?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$author_id, $title, $content, $recipient_id]);
}

/**
 * Lấy tất cả thông báo CHUNG (cho giảng viên xem).
 * @param PDO $pdo
 * @return array
 */
function get_all_announcements(PDO $pdo)
{
    $sql = "SELECT a.*, u.full_name AS author_name 
            FROM announcements a
            JOIN users u ON a.author_id = u.id
            WHERE a.recipient_id IS NULL -- Chỉ lấy thông báo chung
            ORDER BY a.created_at DESC";
    return $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * Lấy tất cả thông báo CÁ NHÂN của một người dùng.
 * @param PDO $pdo
 * @param int $user_id
 * @return array
 */
function get_personal_announcements(PDO $pdo, $user_id)
{
    $sql = "SELECT a.*, u.full_name AS author_name 
            FROM announcements a
            JOIN users u ON a.author_id = u.id
            WHERE a.recipient_id = ? -- Chỉ lấy thông báo của người này
            ORDER BY a.created_at DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$user_id]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * Xóa một thông báo.
 */
function delete_announcement(PDO $pdo, $id)
{
    $sql = "DELETE FROM announcements WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$id]);
}

/**
 * Lấy thông tin chi tiết của một thông báo bằng ID (ĐÃ SỬA TÊN VÀ NỘI DUNG)
 */
function get_announcement_with_recipient_by_id(PDO $pdo, $id)
{
    $sql = "SELECT a.*, u_author.full_name AS author_name, u_recipient.full_name AS recipient_name
            FROM announcements a
            JOIN users u_author ON a.author_id = u_author.id
            LEFT JOIN users u_recipient ON a.recipient_id = u_recipient.id
            WHERE a.id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// --- HỆ THỐNG "ĐÃ XEM" ---

/**
 * Lấy hoặc cập nhật thời điểm xem thông báo cuối cùng của người dùng.
 */
function get_or_update_last_seen(PDO $pdo, $user_id, $update_now = false)
{
    if ($update_now) {
        $sql = "INSERT INTO user_last_seen (user_id, last_seen_announcements) VALUES (?, NOW()) ON DUPLICATE KEY UPDATE last_seen_announcements = NOW()";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$user_id]);
        return date('Y-m-d H:i:s');
    } else {
        $stmt = $pdo->prepare("SELECT last_seen_announcements FROM user_last_seen WHERE user_id = ?");
        $stmt->execute([$user_id]);
        $result = $stmt->fetchColumn();
        return $result ?: '2000-01-01 00:00:00';
    }
}

/**
 * Đếm số thông báo MỚI (cả chung và cá nhân) sau thời điểm người dùng xem lần cuối.
 */
function count_new_announcements_since(PDO $pdo, $user_id, $last_seen_timestamp)
{
    // Đếm cả thông báo chung (recipient_id IS NULL) VÀ thông báo cá nhân (recipient_id = ?)
    $sql = "SELECT COUNT(id) FROM announcements 
            WHERE created_at > ? 
            AND (recipient_id IS NULL OR recipient_id = ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$last_seen_timestamp, $user_id]);
    return (int) $stmt->fetchColumn();
}
/**
 * Lấy thông tin chi tiết của một thông báo bằng ID.
 * (Hàm này đang bị thiếu)
 */
function get_announcement_by_id(PDO $pdo, $id)
{
    $sql = "SELECT a.*, u.full_name AS author_name
            FROM announcements a
            LEFT JOIN users u ON a.author_id = u.id
            WHERE a.id = ?";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
?>