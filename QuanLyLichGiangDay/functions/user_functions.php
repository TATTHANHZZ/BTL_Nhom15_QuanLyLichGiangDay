<?php
// /functions/user_functions.php
// CODE HOÀN CHỈNH - ĐÃ SỬA LỖI TÌM KIẾM (LIKE) VÀ BỔ SUNG ĐẦY ĐỦ CÁC HÀM

function get_all_admins($pdo) {
    $stmt = $pdo->query("SELECT id, username, full_name, email, role FROM users WHERE role = 'admin'");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function get_user_by_id($pdo, $user_id) {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = :user_id");
    $stmt->execute([':user_id' => $user_id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

/**
 * Lấy TẤT CẢ giảng viên (dùng cho dropdown trong modal)
 * (Hàm này RẤT CẦN THIẾT cho các modal ở trang khác)
 */
function get_all_lecturers($pdo, $faculty_id = null) {
    try {
        $sql = "SELECT id, full_name FROM users WHERE role = 'lecturer'";
        $params = [];

        if ($faculty_id) {
            $sql .= " AND faculty_id = :faculty_id";
            $params[':faculty_id'] = $faculty_id;
        }

        $sql .= " ORDER BY full_name ASC";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Lỗi get_all_lecturers: " . $e->getMessage());
        return [];
    }
}


// === SỬA LỖI TÌM KIẾM (FULLTEXT) BẰNG CÁCH ĐỔI SANG DÙNG LIKE ===

function count_all_lecturers($pdo, $search_term = '') {
    if (!empty($search_term)) {
        // Dùng LIKE thay vì MATCH...AGAINST
        $sql = "SELECT COUNT(id) FROM users 
                WHERE role = 'lecturer' 
                AND (full_name LIKE :search 
                     OR username LIKE :search 
                     OR email LIKE :search)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':search' => '%' . $search_term . '%']);
    } else {
        $sql = "SELECT COUNT(id) FROM users WHERE role = 'lecturer'";
        $stmt = $pdo->query($sql);
    }
    return $stmt->fetchColumn();
}

function get_all_lecturers_paginated($pdo, $limit, $offset, $search_term = '') {
    $sql = "SELECT u.id, u.username, u.full_name, u.email, u.faculty_id, f.name as faculty_name
            FROM users u 
            LEFT JOIN faculties f ON u.faculty_id = f.id 
            WHERE u.role = 'lecturer'";
    
    $params = [];
    
    if (!empty($search_term)) {
        // Dùng LIKE thay vì MATCH...AGAINST
        $sql .= " AND (u.full_name LIKE :search 
                       OR u.username LIKE :search 
                       OR u.email LIKE :search)";
        $params[':search'] = '%' . $search_term . '%';
    }
    
    // === SỬA LỖI SQL SYNTAX (LIMIT/OFFSET) ===
    $limit = (int) $limit;
    $offset = (int) $offset;
    $sql .= " ORDER BY u.full_name ASC LIMIT $limit OFFSET $offset";
    // === KẾT THÚC SỬA LỖI ===
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params); // Chỉ execute với :search (nếu có)
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// === HẾT PHẦN SỬA LỖI TÌM KIẾM ===


// === BỔ SUNG 3 HÀM BỊ THIẾU (SỬA LỖI "UNKNOWN FUNCTION") ===

/**
 * Thêm một người dùng mới (giảng viên) vào CSDL.
 */
function add_user($pdo, $username, $password, $full_name, $email, $role, $faculty_id, $phone, $office_location, $bio) {
    try {
        $sql = "INSERT INTO users (username, password, full_name, email, role, faculty_id, phone, office_location, bio, created_at) 
                VALUES (:username, :password, :full_name, :email, :role, :faculty_id, :phone, :office_location, :bio, NOW())";
        
        $stmt = $pdo->prepare($sql);
        
        return $stmt->execute([
            ':username' => $username,
            ':password' => $password, // Giả định lưu mật khẩu thô
            ':full_name' => $full_name,
            ':email' => $email,
            ':role' => $role,
            ':faculty_id' => $faculty_id,
            ':phone' => $phone,
            ':office_location' => $office_location,
            ':bio' => $bio
        ]);
    } catch (PDOException $e) {
        error_log("Lỗi add_user: " . $e->getMessage());
        return false;
    }
}

/**
 * Cập nhật thông tin chi tiết của một giảng viên.
 */
function update_user_details($pdo, $user_id, $full_name, $email, $faculty_id, $phone, $office_location, $bio, $password) {
    try {
        if (!empty($password)) {
            // Cập nhật cả mật khẩu
            $sql = "UPDATE users SET 
                        full_name = :full_name, 
                        email = :email, 
                        faculty_id = :faculty_id, 
                        phone = :phone, 
                        office_location = :office_location, 
                        bio = :bio,
                        password = :password 
                    WHERE id = :user_id";
            
            $params = [
                ':full_name' => $full_name,
                ':email' => $email,
                ':faculty_id' => $faculty_id,
                ':phone' => $phone,
                ':office_location' => $office_location,
                ':bio' => $bio,
                ':password' => $password, // Cập nhật mật khẩu thô
                ':user_id' => $user_id
            ];
        } else {
            // Không cập nhật mật khẩu
            $sql = "UPDATE users SET 
                        full_name = :full_name, 
                        email = :email, 
                        faculty_id = :faculty_id, 
                        phone = :phone, 
                        office_location = :office_location, 
                        bio = :bio 
                    WHERE id = :user_id";
            
            $params = [
                ':full_name' => $full_name,
                ':email' => $email,
                ':faculty_id' => $faculty_id,
                ':phone' => $phone,
                ':office_location' => $office_location,
                ':bio' => $bio,
                ':user_id' => $user_id
            ];
        }
        
        $stmt = $pdo->prepare($sql);
        return $stmt->execute($params);

    } catch (PDOException $e) {
        error_log("Lỗi update_user_details: " . $e->getMessage());
        return false;
    }
}

/**
 * Xóa một người dùng (giảng viên) khỏi CSDL.
 */
function delete_user($pdo, $user_id) {
    try {
        $user = get_user_by_id($pdo, $user_id);
        if (!$user || $user['role'] === 'admin') {
            return false;
        }

        $sql = "DELETE FROM users WHERE id = :user_id AND role != 'admin'";
        $stmt = $pdo->prepare($sql);
        
        return $stmt->execute([':user_id' => $user_id]);
    } catch (PDOException $e) {
        error_log("Lỗi delete_user: " . $e->getMessage());
        return false;
    }
}

?>