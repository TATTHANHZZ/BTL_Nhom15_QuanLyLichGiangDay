<?php
require_once '../../functions/auth.php';
require_once '../../functions/db_connection.php';
require_once '../../functions/semester_functions.php';
require_once '../../functions/subject_functions.php';
require_once '../../functions/class_functions.php';
require_once '../../functions/room_functions.php';
require_once '../../functions/schedule_functions.php'; 
require_role('lecturer');

if (!function_exists('get_all_classes')) {
    function get_all_classes($pdo) {
        $sql = "SELECT c.id, c.name, COALESCE(f.name, '') AS faculty_name FROM classes c LEFT JOIN faculties f ON c.faculty_id = f.id ORDER BY c.name";
        $stmt = $pdo->prepare($sql); $stmt->execute(); return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
$active_semester = get_active_semester($pdo);
$all_subjects = get_all_subjects($pdo);
$all_classes = get_all_classes($pdo);
$all_rooms = get_all_rooms($pdo);

$page_title = "Đăng Ký Lịch Giảng Dạy";
require_once '../_templates/_header.php';
?>

<style>
    .status-message { font-size: 0.9em; font-weight: bold; padding: 5px; margin-top: 5px; border-radius: 4px; display: none; }
    .status-available { color: #28a745; background-color: #d4edda; }
    .status-conflict { color: #dc3545; background-color: #f8d7da; }
    .status-error { color: #721c24; background-color: #f8d7da; }
    .status-idle { display: none; }
</style>

<?php require_once '../_templates/_sidebar_lecturer.php'; ?>

<div class="main-content">
    <div class="page-header">
        <h1><i class="fa-solid fa-calendar-plus"></i> <?php echo htmlspecialchars($page_title); ?></h1>
        <?php if ($active_semester): ?>
            <p>Học kỳ hiện tại: <strong style="color: var(--primary-color);"><?php echo htmlspecialchars($active_semester['name']); ?></strong></p>
        <?php else: ?>
            <div class="alert alert-warning">Chưa có học kỳ nào được kích hoạt. Bạn không thể đăng ký lịch vào lúc này.</div>
        <?php endif; ?>
    </div>

    <?php if (isset($_SESSION['success_message'])): ?>
        <div class="alert alert-success"><?php echo $_SESSION['success_message']; unset($_SESSION['success_message']); ?></div>
    <?php endif; ?>
    <?php if (isset($_SESSION['error_message'])): ?>
        <div class="alert alert-danger"><?php echo $_SESSION['error_message']; unset($_SESSION['error_message']); ?></div>
    <?php endif; ?>
    
    <?php if ($active_semester): ?>
        <div class="card">
            <div class="card-header">
                <h2><i class="fa-solid fa-pen-to-square"></i> Điền thông tin đề xuất</h2>
            </div>
            <div class="card-body">
                <form action="../../handle/proposal_process.php" method="post" id="proposalForm">
                    <input type="hidden" name="action" value="submit_proposal">

                    <div class="form-grid-3">
                        <div class="form-group">
                            <label for="subject_id">Môn Học (*)</label>
                            <select id="subject_id" name="subject_id" class="form-control" required>
                                <option value="">-- Chọn Môn Học --</option>
                                <?php foreach ($all_subjects as $subject): ?>
                                    <option value="<?php echo $subject['id']; ?>"><?php echo htmlspecialchars($subject['subject_name']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="class_id">Lớp</label>
                            <select id="class_id" name="class_id" class="form-control schedule-check-trigger">
                                <option value="">-- (Không bắt buộc) --</option>
                                <?php foreach ($all_classes as $class): ?>
                                    <option value="<?php echo $class['id']; ?>"><?php echo htmlspecialchars($class['name'] . ' (' . $class['faculty_name'] . ')'); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="room_id">Phòng Học</label>
                            <select id="room_id" name="room_id" class="form-control schedule-check-trigger">
                                <option value="">-- (Không bắt buộc) --</option>
                                <?php foreach ($all_rooms as $room): ?>
                                    <option value="<?php echo $room['id']; ?>"><?php echo htmlspecialchars($room['name'] . ' (' . $room['building'] . ')'); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <span id="room_status" class="status-message"></span>
                        </div>
                        <div class="form-group">
                            <label for="schedule_date">Ngày Dạy (*)</label>
                            <input type="date" id="schedule_date" name="schedule_date" class="form-control schedule-check-trigger" required>
                        </div>
                        <div class="form-group">
                            <label for="start_time">Giờ Bắt Đầu (*)</label>
                            <input type="time" id="start_time" name="start_time" class="form-control schedule-check-trigger" required>
                        </div>
                        <div class="form-group">
                            <label for="end_time">Giờ Kết Thúc (*)</label>
                            <input type="time" id="end_time" name="end_time" class="form-control schedule-check-trigger" required>
                        </div>
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            <i class="fa-solid fa-paper-plane"></i> Gửi Đề Xuất Cho Admin
                        </button>
                    </div>
                </form>
            </div>
        </div>
    <?php endif; ?>
</div>

<script>
    // JavaScript kiểm tra phòng (Giữ nguyên)
    document.addEventListener('DOMContentLoaded', function () {
        const formFields = document.querySelectorAll('#proposalForm .schedule-check-trigger');
        const statusSpan = document.getElementById('room_status');
        async function checkRoomAvailability() {
            const roomId = document.getElementById('room_id').value;
            const scheduleDate = document.getElementById('schedule_date').value;
            const startTime = document.getElementById('start_time').value;
            const endTime = document.getElementById('end_time').value;
            if (!roomId || !scheduleDate || !startTime || !endTime) {
                statusSpan.style.display = 'none'; return;
            }
            if (startTime >= endTime) {
                statusSpan.textContent = 'Lỗi: Giờ kết thúc phải sau giờ bắt đầu.';
                statusSpan.className = 'status-message status-error';
                statusSpan.style.display = 'block'; return;
            }
            statusSpan.textContent = 'Đang kiểm tra...'; statusSpan.className = 'status-message'; statusSpan.style.display = 'block';
            try {
                const url = `../../handle/ajax_check_room.php?room_id=${roomId}&schedule_date=${scheduleDate}&start_time=${startTime}&end_time=${endTime}`;
                const response = await fetch(url);
                const data = await response.json();
                if (response.ok) {
                    if (data.status === 'available') { statusSpan.textContent = data.message; statusSpan.className = 'status-message status-available'; } 
                    else { statusSpan.textContent = data.message; statusSpan.className = 'status-message status-conflict'; }
                } else {
                    statusSpan.textContent = 'Lỗi khi kiểm tra: ' + (data.message || 'Không rõ'); statusSpan.className = 'status-message status-error';
                }
            } catch (error) {
                statusSpan.textContent = 'Lỗi kết nối máy chủ.'; statusSpan.className = 'status-message status-error';
            }
        }
        formFields.forEach(field => { field.addEventListener('change', checkRoomAvailability); });
    });
</script>

<?php require_once '../_templates/_footer.php'; ?>