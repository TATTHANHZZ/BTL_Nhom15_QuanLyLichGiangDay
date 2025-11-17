<?php
// ... (PHẦN REQUIRE VÀ LOGIC PHÂN TRANG GIỮ NGUYÊN) ...
require_once '../../functions/auth.php';
require_once '../../functions/db_connection.php';
require_once '../../functions/announcement_functions.php';
require_once '../../functions/pagination_functions.php'; 
require_role('admin');

// Đánh dấu đã xem
get_or_update_last_seen($pdo, $_SESSION['user_id'], true);

$items_per_page = 10;
$current_page = (int)($_GET['page'] ?? 1);

$total_announcements = count_admin_announcements($pdo);
$total_pages = (int)ceil($total_announcements / $items_per_page);
$total_pages = $total_pages > 0 ? $total_pages : 1;

if ($current_page > $total_pages) { $current_page = $total_pages; }
if ($current_page < 1) { $current_page = 1; }

$offset = ($current_page - 1) * $items_per_page;

$announcements = get_admin_announcements_paginated($pdo, $items_per_page, $offset);

$page_title = "Quản Lý Thông Báo";
require_once '../_templates/_header.php';
?>

<?php require_once '../_templates/_sidebar_admin.php'; ?>

<div class="main-content">
    <div class="page-header">
        <h1><i class="fa-solid fa-bullhorn"></i> <?php echo htmlspecialchars($page_title); ?></h1>
        <p>Gửi thông báo chung hoặc xem và quản lý tất cả thông báo.</p>
    </div>

    <?php if (isset($_SESSION['success_message'])): ?>
        <div class="alert alert-success"><?php echo $_SESSION['success_message']; unset($_SESSION['success_message']); ?></div>
    <?php endif; ?>
    <?php if (isset($_SESSION['error_message'])): ?>
        <div class="alert alert-danger"><?php echo $_SESSION['error_message']; unset($_SESSION['error_message']); ?></div>
    <?php endif; ?>

    <div class="card">
        <div class="card-header">
            <h2><i class="fa-solid fa-list-ul"></i> Toàn Bộ Thông Báo</h2>
            <button type="button" class="btn btn-primary" onclick="openAddModal()">
                <i class="fa-solid fa-plus-square"></i> Tạo Thông Báo Mới
            </button>
        </div>
        <div class="card-body">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Tiêu Đề</th>
                        <th>Người Gửi</th>
                        <th>Người Nhận</th>
                        <th>Ngày Gửi</th>
                        <th style="width: 120px;">Hành Động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($announcements)): ?>
                        <tr><td colspan="5" style="text-align: center;">Không có thông báo nào.</td></tr>
                    <?php else: ?>
                        <?php foreach ($announcements as $ann): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($ann['title']); ?></td>
                            <td><?php echo htmlspecialchars($ann['author_name']); ?></td>
                            <td>
                                <?php if ($ann['recipient_name']): ?>
                                    <?php echo htmlspecialchars($ann['recipient_name']); ?> (Cá nhân)
                                <?php else: ?>
                                    <span style="color: var(--primary-color); font-weight: bold;">(THÔNG BÁO CHUNG)</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo date('d/m/Y H:i', strtotime($ann['created_at'])); ?></td>
                            <td>
                                <button type="button" class="btn btn-sm btn-icon btn-view" onclick="openViewModal(<?php echo $ann['id']; ?>)">
                                    <span class="btn-text">Xem</span>
                                </button>
                                
                                <form action="../../handle/announcement_process.php" method="post" style="display:inline-block;">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="announcement_id" value="<?php echo $ann['id']; ?>">
                                    <button type="submit" class="btn btn-sm btn-icon btn-delete">
                                        <span class="btn-text">Xóa</span>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>

            <?php 
                // Hàm này cần tồn tại trong pagination_functions.php
                // echo render_pagination_controls($current_page, $total_pages, 'manage_announcements.php'); 
            ?>

        </div>
    </div>
</div> 

<div id="addModal" class="modal">
    <div class="modal-content">
        <span class="close-btn" onclick="closeAddModal()">&times;</span>
        <h2><i class="fa-solid fa-plus-square"></i> Tạo Thông Báo Chung Mới</h2>
        <div class="card-body" style="padding: 0; padding-top: 20px;">
            <form action="../../handle/announcement_process.php" method="post">
                <input type="hidden" name="action" value="create">
                <div class="form-group">
                    <label for="title">Tiêu đề (*)</label>
                    <input type="text" name="title" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="content">Nội dung (*)</label>
                    <textarea name="content" rows="5" class="form-control" required></textarea>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-paper-plane"></i> Đăng Thông Báo
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<div id="viewModal" class="modal">
    <div class="modal-content">
        <span class="close-btn" onclick="closeViewModal()">&times;</span>
        <h2><i class="fa-solid fa-eye"></i> Chi Tiết Thông Báo</h2>
        <div id="view-details-container" class="card-body" style="padding: 0; padding-top: 20px;">
            <p style="text-align: center;">Vui lòng chờ...</p>
        </div>
    </div>
</div>

<script>
    // --- CÁC HÀM XỬ LÝ MODAL (Đảm bảo lấy phần tử mới nhất) ---

    function openAddModal() { 
        const addModal = document.getElementById('addModal'); 
        if(addModal) addModal.style.display = 'block'; 
    }
    
    function closeAddModal() { 
        const addModal = document.getElementById('addModal');
        if(addModal) addModal.style.display = 'none'; 
    }

    function closeViewModal() { 
        const viewModal = document.getElementById('viewModal');
        if(viewModal) viewModal.style.display = 'none'; 
    }
    
    // Xử lý đóng khi click ra ngoài
    window.onclick = function (event) { 
        const addModal = document.getElementById('addModal');
        const viewModal = document.getElementById('viewModal');
        if (addModal && event.target === addModal) { closeAddModal(); }
        if (viewModal && event.target === viewModal) { closeViewModal(); }
    }

    // --- LOGIC TẢI DỮ LIỆU BẰNG AJAX ---
    async function openViewModal(id) {
        const viewModal = document.getElementById('viewModal');
        const detailsContainer = document.getElementById('view-details-container');
        
        detailsContainer.innerHTML = '<p style="text-align: center;">Đang tải dữ liệu...</p>';
        if(viewModal) viewModal.style.display = 'block'; // Hiển thị modal

        try {
            // SỬ DỤNG ĐÚNG ĐƯỜNG DẪN TƯƠNG ĐỐI
            const response = await fetch(`../../handle/announcement_process.php?action=view&announcement_id=${id}&ajax=1`);
            
            if (!response.ok) {
                throw new Error('Lỗi mạng hoặc 404 khi tải chi tiết.');
            }
            
            const data = await response.json();

            if (data.status === 'success') {
                const ann = data.announcement;
                
                // Hiển thị nội dung chi tiết
                const htmlContent = `
                    <p><strong>Tiêu Đề:</strong> ${ann.title ? ann.title : 'N/A'}</p>
                    <p><strong>Người Gửi:</strong> ${ann.author_name ? ann.author_name : 'N/A'}</p>
                    <p><strong>Người Nhận:</strong> ${ann.recipient_name ? `${ann.recipient_name} (Cá nhân)` : '<span style="color: var(--primary-color); font-weight: bold;">(THÔNG BÁO CHUNG)</span>'}</p>
                    <p><strong>Ngày Gửi:</strong> ${new Date(ann.created_at).toLocaleString('vi-VN', { year: 'numeric', month: '2-digit', day: '2-digit', hour: '2-digit', minute: '2-digit' })}</p>
                    <hr>
                    <p><strong>Nội Dung:</strong></p>
                    <div style="white-space: pre-wrap; background-color: var(--background-light); color: var(--text-color); padding: 10px; border-radius: 5px; border: 1px solid var(--border-color);">
                        ${ann.content ? ann.content.replace(/</g, "&lt;").replace(/>/g, "&gt;").replace(/\n/g, "<br>") : 'Không có nội dung'}
                    </div>
                `;
                
                detailsContainer.innerHTML = htmlContent;

            } else {
                detailsContainer.innerHTML = `<div class="alert alert-danger">${data.message || 'Không thể tải thông tin chi tiết.'}</div>`;
            }

        } catch (error) {
            console.error('Lỗi khi tải chi tiết thông báo:', error);
            detailsContainer.innerHTML = `<div class="alert alert-danger">Đã xảy ra lỗi không mong muốn: ${error.message}</div>`;
        }
    }
</script>

<?php require_once '../_templates/_footer.php'; ?>
