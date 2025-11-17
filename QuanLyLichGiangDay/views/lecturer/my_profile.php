<?php
require_once '../../functions/auth.php';
require_once '../../functions/db_connection.php';
require_once '../../functions/user_functions.php';
require_role('lecturer');

$user_data = get_user_by_id($pdo, $_SESSION['user_id']);

$page_title = "Hồ Sơ Của Tôi";
require_once '../_templates/_header.php';
?>

<?php require_once '../_templates/_sidebar_lecturer.php'; ?>

<div class="main-content">
    <div class="page-header">
        <h1><i class="fa-solid fa-user-circle"></i> <?php echo htmlspecialchars($page_title); ?></h1>
        <p>Cập nhật thông tin cá nhân và mật khẩu của bạn.</p>
    </div>

    <?php if (isset($_SESSION['success_message'])): ?>
        <div class="alert alert-success"><?php echo $_SESSION['success_message']; unset($_SESSION['success_message']); ?></div>
    <?php endif; ?>
    <?php if (isset($_SESSION['error_message'])): ?>
        <div class="alert alert-danger"><?php echo $_SESSION['error_message']; unset($_SESSION['error_message']); ?></div>
    <?php endif; ?>

    <div class="card">
        <div class="card-header">
            <h2><i class="fa-solid fa-pen-to-square"></i> Cập nhật thông tin cá nhân</h2>
        </div>
        <div class="card-body">
            <form action="../../handle/profile_process.php" method="post">
                <input type="hidden" name="action" value="update_details">
                <div class="form-grid-2">
                    <div class="form-group">
                        <label for="full_name">Họ và Tên (*)</label>
                        <input type="text" name="full_name" class="form-control" value="<?php echo htmlspecialchars($user_data['full_name']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email (*)</label>
                        <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($user_data['email']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="phone">Số điện thoại</label>
                        <input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($user_data['phone']); ?>">
                    </div>
                    <div class="form-group">
                        <label for="office_location">Văn phòng</label>
                        <input type="text" name="office_location" class="form-control" value="<?php echo htmlspecialchars($user_data['office_location']); ?>">
                    </div>
                </div>
                <div class="form-group">
                    <label for="bio">Tiểu sử / Ghi chú</label>
                    <textarea name="bio" rows="3" class="form-control"><?php echo htmlspecialchars($user_data['bio']); ?></textarea>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-save"></i> Lưu thay đổi
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h2><i class="fa-solid fa-key"></i> Thay đổi mật khẩu</h2>
        </div>
        <div class="card-body">
            <form action="../../handle/profile_process.php" method="post">
                <input type="hidden" name="action" value="change_password">
                <div class="form-grid-3">
                    <div class="form-group">
                        <label for="current_password">Mật khẩu hiện tại (*)</label>
                        <input type="password" name="current_password" class="form-control" required placeholder="••••••••">
                    </div>
                    <div class="form-group">
                        <label for="new_password">Mật khẩu mới (*)</label>
                        <input type="password" name="new_password" class="form-control" required minlength="6" placeholder="••••••••">
                    </div>
                    <div class="form-group">
                        <label for="confirm_password">Xác nhận mật khẩu mới (*)</label>
                        <input type="password" name="confirm_password" class="form-control" required placeholder="••••••••">
                    </div>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-lock"></i> Đổi mật khẩu
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once '../_templates/_footer.php'; ?>