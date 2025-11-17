<?php
// /views/admin/manage_schedule.php
// ĐÃ NÂNG CẤP AJAX, SỬA LỖI PHÂN TRANG VÀ SỬA LỖI SCRIPT

require_once '../../functions/auth.php';
require_once '../../functions/db_connection.php';
require_once '../../functions/schedule_functions.php';
require_once '../../functions/user_functions.php';
require_once '../../functions/subject_functions.php';
require_once '../../functions/semester_functions.php';
require_once '../../functions/faculty_functions.php';
require_once '../../functions/class_functions.php';
require_once '../../functions/room_functions.php';
require_once '../../functions/pagination_functions.php';
require_role('admin');

$active_semester = get_active_semester($pdo);
$search_term = $_GET['search'] ?? '';
$faculty_filter = $_GET['faculty_filter'] ?? null;

$selected_week_range = $_GET['week'] ?? '';
$filter_start_date = null;
$filter_end_date = null;

if (!empty($selected_week_range) && strpos($selected_week_range, '_') !== false) {
    list($filter_start_date, $filter_end_date) = explode('_', $selected_week_range);
}

$week_list = [];
if ($active_semester) {
    $week_list = generate_week_list_from_range(
        $active_semester['start_date'], 
        $active_semester['end_date']
    );
}

// === LOGIC PHÂN TRANG ===
$items_per_page = 10;
$current_page = (int)($_GET['page'] ?? 1);
$total_schedules = 0;

if ($active_semester) {
    $total_schedules = count_all_schedules(
        $pdo, 
        $active_semester['id'], 
        $search_term, 
        $faculty_filter, 
        $filter_start_date,
        $filter_end_date
    );
}

$total_pages = (int)ceil($total_schedules / $items_per_page);
$total_pages = $total_pages > 0 ? $total_pages : 1;

if ($current_page > $total_pages) { $current_page = $total_pages; }
if ($current_page < 1) { $current_page = 1; }

$offset = ($current_page - 1) * $items_per_page;
// === KẾT THÚC LOGIC ===

$schedules = [];
if ($active_semester) {
    $schedules = get_schedules_paginated(
        $pdo, 
        $active_semester['id'], 
        $items_per_page, 
        $offset, 
        $search_term, 
        $faculty_filter, 
        $filter_start_date,
        $filter_end_date
    );
}

$all_lecturers = get_all_lecturers($pdo);
$all_faculties = get_all_faculties($pdo);
$all_subjects = get_all_subjects($pdo);
$all_classes = get_all_classes($pdo);
$all_rooms = get_all_rooms($pdo);

$page_title = "Quản Lý Lịch Học";

// === AJAX CHECK ===
$is_ajax_request = isset($_GET['ajax']) && $_GET['ajax'] == '1';
if (!$is_ajax_request) {
    require_once '../_templates/_header.php';
    require_once '../_templates/_sidebar_admin.php';
}
// === END AJAX CHECK ===
?>

<div class="main-content">

    <style>
        .filter-form { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; align-items: flex-end; padding: 20px; background-color: var(--background-color); border-radius: 8px; margin-bottom: 20px;}
        .filter-form .form-group { margin-bottom: 0; }
        .filter-form .btn-group { display: flex; gap: 10px; flex-wrap: wrap; }
        .status-message { font-size: 0.9em; font-weight: bold; padding: 5px; margin-top: 5px; border-radius: 4px; display: none; }
        .status-available { color: #28a745; background-color: #d4edda; }
        .status-conflict { color: #dc3545; background-color: #f8d7da; }
        .status-error { color: #721c24; background-color: #f8d7da; }
        .status-idle { display: none; }
    </style>
    
    <div class="page-header">
        <h1><i class="fa-solid fa-calendar-days"></i> <?php echo htmlspecialchars($page_title ?? 'Quản Lý Lịch Học'); ?></h1>
        <?php if ($active_semester): ?>
            <p>Học kỳ hiện tại: <strong style="color: var(--primary-color);"><?php echo htmlspecialchars($active_semester['name']); ?></strong></p>
        <?php else: ?>
            <div class="alert alert-warning">Chưa có học kỳ nào được kích hoạt. Vui lòng vào <a href="manage_semesters.php">Quản Lý Học Kỳ</a> để kích hoạt.</div>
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
                <h2><i class="fa-solid fa-list-ul"></i> Danh Sách Lịch Học</h2>
                <button type="button" class="btn btn-primary" onclick="openAddModal()">
                    <i class="fa-solid fa-plus"></i> Thêm Lịch Học Mới
                </button>
            </div>
            <div class="card-body">
                
                <form action="manage_schedule.php" method="get" class="filter-form">
                    
                    <div class="form-group">
                        <label>Lọc theo Khoa</label>
                        <select name="faculty_filter" class="form-control">
                            <option value="">-- Tất cả Khoa --</option>
                            <?php foreach ($all_faculties as $faculty): ?>
                                <option value="<?php echo $faculty['id']; ?>" <?php echo ($faculty_filter == $faculty['id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($faculty['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Lọc theo Tuần</label>
                        <select name="week" class="form-control">
                            <option value="">-- Chọn tuần --</option>
                            <?php foreach ($week_list as $week): ?>
                                <option value="<?php echo $week['value']; ?>" <?php echo ($selected_week_range == $week['value']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($week['text']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Tìm kiếm Tự do</label>
                        <input type="text" name="search" class="form-control" placeholder="Tên GV, môn, lớp, phòng..." value="<?php echo htmlspecialchars($search_term); ?>">
                    </div>
                    
                    <div class="form-group btn-group">
                        <button type="submit" class="btn btn-primary"><i class="fa-solid fa-filter"></i> Lọc / Tìm</button>
                        <a href="manage_schedule.php" class="btn btn-secondary"><i class="fa-solid fa-times"></i> Xóa</a>
                    </div>
                </form>
                <table class="data-table" style="margin-top: 20px;">
                    <thead>
                        <tr>
                            <th>Giảng Viên</th>
                            <th>Môn Học</th>
                            <th>Lớp</th>
                            <th>Ngày Dạy</th>
                            <th>Giờ Học</th>
                            <th>Phòng Học</th>
                            <th style="width: 120px;">Hành Động</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($schedules)): ?>
                            <tr><td colspan="7" style="text-align: center;">Không tìm thấy kết quả phù hợp.</td></tr>
                        <?php else: ?>
                            <?php foreach ($schedules as $schedule): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($schedule['lecturer_name']); ?></td>
                                    <td><?php echo htmlspecialchars($schedule['subject_name']); ?></td>
                                    <td><?php echo htmlspecialchars($schedule['class_name'] ?? 'N/A'); ?></td>
                                    <td><?php if ($schedule['schedule_date']) echo date('d/m/Y', strtotime($schedule['schedule_date'])); else echo '<span style="color: red;">N/A</span>'; ?></td>
                                    <td><?php echo date('H:i', strtotime($schedule['start_time'])); ?> - <?php echo date('H:i', strtotime($schedule['end_time'])); ?></td>
                                    <td><?php echo htmlspecialchars($schedule['room_name'] ?? 'N/A'); ?></td>
                                    <td>
                                        <?php $schedule_data_for_modal = get_schedule_by_id($pdo, $schedule["id"]); ?>
                                        <button type="button" class="btn btn-sm btn-icon btn-edit" <?php if (empty($schedule_data_for_modal['schedule_date'])) echo 'disabled title="Không thể sửa dữ liệu cũ"'; ?> onclick='openEditModal(<?php echo json_encode($schedule_data_for_modal); ?>)'>
                                            <span class="btn-text">Sửa</span>
                                        </button>
                                        <form action="../../handle/schedule_process.php" method="post" style="display:inline;">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="schedule_id" value="<?php echo $schedule['id']; ?>">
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
                // === SỬA LỖI PHÂN TRANG AJAX (BẮT ĐẦU) ===
                $original_get = $_GET; 
                if (isset($_GET['ajax'])) {
                    unset($_GET['ajax']);
                }
                
                echo render_pagination_controls($current_page, $total_pages, 'manage_schedule.php'); 
                
                $_GET = $original_get; 
                // === SỬA LỖI PHÂN TRANG AJAX (KẾT THÚC) ===
                ?>

            </div>
        </div>
    <?php endif; ?>
</div> 

<div id="addModal" class="modal">
    <div class="modal-content large">
        <span class="close-btn" onclick="closeAddModal()">&times;</span>
        <h2><i class="fa-solid fa-plus-square"></i> Thêm Lịch Học Mới</h2>
        <div class="card-body" style="padding: 0; padding-top: 20px;">
            <form action="../../handle/schedule_process.php" method="post" id="addScheduleForm">
                <input type="hidden" name="action" value="add">
                <div class="form-grid-2" style="margin-bottom: 20px;">
                    <div class="form-group"><label for="add_faculty">Lọc Giảng viên theo Khoa</label><select id="add_faculty" class="form-control" onchange="loadLecturers(this.value, 'add_lecturer_id')"><option value="">-- Chọn Khoa để lọc (hoặc xem tất cả) --</option><?php foreach ($all_faculties as $faculty): ?><option value="<?php echo $faculty['id']; ?>"><?php echo htmlspecialchars($faculty['name']); ?></option><?php endforeach; ?></select></div>
                    <div class="form-group"><label for="add_lecturer_id">Giảng Viên (*)</label><select id="add_lecturer_id" name="lecturer_id" class="form-control" required><option value="">-- Chọn Giảng Viên --</option><?php foreach ($all_lecturers as $lecturer): ?><option value="<?php echo $lecturer['id']; ?>"><?php echo htmlspecialchars($lecturer['full_name']); ?></option><?php endforeach; ?></select></div>
                </div>
                <div class="form-grid-3">
                    <div class="form-group"><label for="add_subject_id">Môn Học (*)</label><select id="add_subject_id" name="subject_id" class="form-control" required><option value="">-- Chọn Môn Học --</option><?php foreach ($all_subjects as $subject): ?><option value="<?php echo $subject['id']; ?>"><?php echo htmlspecialchars($subject['subject_name']); ?></option><?php endforeach; ?></select></div>
                    <div class="form-group"><label for="add_class_id">Lớp</label><select id="add_class_id" name="class_id" class="form-control"><option value="">-- (Không bắt buộc) --</option><?php foreach ($all_classes as $class): ?><option value="<?php echo $class['id']; ?>"><?php echo htmlspecialchars($class['name'] . ' (' . $class['faculty_name'] . ')'); ?></option><?php endforeach; ?></select></div>
                    <div class="form-group"><label for="add_room_id">Phòng Học</label><select id="add_room_id" name="room_id" class="form-control schedule-check-trigger"><option value="">-- (Không bắt buộc) --</option><?php foreach ($all_rooms as $room): ?><option value="<?php echo $room['id']; ?>"><?php echo htmlspecialchars($room['name'] . ' (' . $room['building'] . ')'); ?></option><?php endforeach; ?></select><span id="add_room_status" class="status-message"></span></div>
                    <div class="form-group"><label for="add_schedule_date">Ngày Dạy (*)</label><input type="date" id="add_schedule_date" name="schedule_date" class="form-control schedule-check-trigger" required></div>
                    <div class="form-group"><label for="add_start_time">Giờ Bắt Đầu (*)</label><input type="time" id="add_start_time" name="start_time" class="form-control schedule-check-trigger" required></div>
                    <div class="form-group"><label for="add_end_time">Giờ Kết Thúc (*)</label><input type="time" id="add_end_time" name="end_time" class="form-control schedule-check-trigger" required></div>
                </div>
                <div class="form-actions"><button type="submit" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Thêm Lịch Học</button></div>
            </form>
        </div>
    </div>
</div>

<div id="editScheduleModal" class="modal">
    <div class="modal-content large">
        <span class="close-btn" onclick="closeEditModal()">&times;</span>
        <h2><i class="fa-solid fa-pen-to-square"></i> Chỉnh Sửa Lịch Học</h2>
        <div class="card-body" style="padding: 0; padding-top: 20px;">
            <form action="../../handle/schedule_process.php" method="post" id="editScheduleForm">
                <input type="hidden" name="action" value="edit"><input type="hidden" id="edit_schedule_id" name="schedule_id">
                <div class="form-grid-2" style="margin-bottom: 20px;">
                    <div class="form-group"><label for="edit_faculty">Lọc Giảng viên theo Khoa</label><select id="edit_faculty" class="form-control" onchange="loadLecturers(this.value, 'edit_lecturer_id')"><option value="">-- Chọn Khoa để lọc --</option><?php foreach ($all_faculties as $faculty): ?><option value="<?php echo $faculty['id']; ?>"><?php echo htmlspecialchars($faculty['name']); ?></option><?php endforeach; ?></select></div>
                    <div class="form-group"><label for="edit_lecturer_id">Giảng Viên (*)</label><select id="edit_lecturer_id" name="lecturer_id" class="form-control" required><option value="">-- Chọn Giảng Viên --</option><?php foreach ($all_lecturers as $lecturer): ?><option value="<?php echo $lecturer['id']; ?>"><?php echo htmlspecialchars($lecturer['full_name']); ?></option><?php endforeach; ?></select></div>
                </div>
                <div class="form-grid-3">
                    <div class="form-group"><label for="edit_subject_id">Môn Học (*)</label><select id="edit_subject_id" name="subject_id" class="form-control" required><?php foreach ($all_subjects as $subject): ?><option value="<?php echo $subject['id']; ?>"><?php echo htmlspecialchars($subject['subject_name']); ?></option><?php endforeach; ?></select></div>
                    <div class="form-group"><label for="edit_class_id">Lớp</label><select id="edit_class_id" name="class_id" class="form-control"><option value="">-- (Không bắt buộc) --</option><?php foreach ($all_classes as $class): ?><option value="<?php echo $class['id']; ?>"><?php echo htmlspecialchars($class['name'] . ' (' . $class['faculty_name'] . ')'); ?></option><?php endforeach; ?></select></div>
                    <div class="form-group"><label for="edit_room_id">Phòng Học</label><select id="edit_room_id" name="room_id" class="form-control schedule-check-trigger-edit"><option value="">-- (Không bắt buộc) --</option><?php foreach ($all_rooms as $room): ?><option value="<?php echo $room['id']; ?>"><?php echo htmlspecialchars($room['name'] . ' (' . $room['building'] . ')'); ?></option><?php endforeach; ?></select><span id="edit_room_status" class="status-message"></span></div>
                    <div class="form-group"><label for="edit_schedule_date">Ngày Dạy (*)</label><input type="date" id="edit_schedule_date" name="schedule_date" class="form-control schedule-check-trigger-edit" required></div>
                    <div class="form-group"><label for="edit_start_time">Giờ Bắt Đầu (*)</label><input type="time" id="edit_start_time" name="start_time" class="form-control schedule-check-trigger-edit" required></div>
                    <div class="form-group"><label for="edit_end_time">Giờ Kết Thúc (*)</label><input type="time" id="edit_end_time" name="end_time" class="form-control schedule-check-trigger-edit" required></div>
                </div>
                <div class="form-actions"><button type="submit" class="btn btn-primary"><i class="fa-solid fa-save"></i> Lưu Thay Đổi</button></div>
            </form>
        </div>
    </div>
</div>

<script>
(function() {
    // === 1. LẤY CÁC PHẦN TỬ MODAL ===
    const addModal = document.getElementById('addModal');
    const editModal = document.getElementById('editScheduleModal');

    // === 2. HÀM MỞ/ĐÓNG MODAL ===
    window.openAddModal = function() { 
        if (addModal) addModal.style.display = 'block'; 
    }
    window.closeAddModal = function() { 
        if (addModal) addModal.style.display = 'none'; 
    }
    
    window.openEditModal = function(schedule) {
        if (!schedule || !schedule.schedule_date) { 
            alert("Không thể sửa dữ liệu lịch Học này. Dữ liệu có thể bị lỗi hoặc quá cũ."); 
            return; 
        }
        
        if (editModal) {
            document.getElementById('edit_schedule_id').value = schedule.id;
            document.getElementById('edit_lecturer_id').value = schedule.lecturer_id;
            document.getElementById('edit_subject_id').value = schedule.subject_id;
            document.getElementById('edit_class_id').value = schedule.class_id || '';
            document.getElementById('edit_room_id').value = schedule.room_id || '';
            document.getElementById('edit_schedule_date').value = schedule.schedule_date;
            document.getElementById('edit_start_time').value = schedule.start_time;
            document.getElementById('edit_end_time').value = schedule.end_time;
            document.getElementById('edit_faculty').value = ''; 
            editModal.style.display = 'block';
            checkRoomAvailability('edit');
        }
    }
    
    window.closeEditModal = function() { 
        if (editModal) editModal.style.display = 'none'; 
    }

    // Đóng modal khi bấm ra ngoài
    if (addModal) {
        addModal.addEventListener('click', function(event) {
            if (event.target === addModal) {
                closeAddModal();
            }
        });
    }
    if (editModal) {
        editModal.addEventListener('click', function(event) {
            if (event.target === editModal) {
                closeEditModal();
            }
        });
    }

    // === 3. HÀM AJAX ĐỂ TẢI GIẢNG VIÊN THEO KHOA ===
    window.loadLecturers = async function(facultyId, lecturerSelectId) { 
        const lecturerSelect = document.getElementById(lecturerSelectId);
        if (!lecturerSelect) return;
        lecturerSelect.innerHTML = '<option value="">-- Đang tải... --</option>'; 
        lecturerSelect.disabled = true; 
        
        let url = `../../handle/ajax_get_lecturers.php`; 
        if (facultyId) { 
            url += `?faculty_id=${facultyId}`; 
        } 
        
        try { 
            const response = await fetch(url); 
            if (!response.ok) throw new Error('Network response was not ok'); 
            
            const lecturers = await response.json(); 
            lecturerSelect.innerHTML = ''; 
            
            if (lecturers.length === 0) { 
                lecturerSelect.innerHTML = '<option value="">-- Không có giảng viên --</option>'; 
            } else { 
                lecturerSelect.innerHTML = '<option value="">-- Chọn Giảng Viên --</option>'; 
                lecturers.forEach(lecturer => { 
                    const option = document.createElement('option'); 
                    option.value = lecturer.id; 
                    option.textContent = lecturer.full_name; 
                    lecturerSelect.appendChild(option); 
                }); 
            } 
        } catch (error) { 
            console.error('Lỗi khi tải danh sách giảng viên:', error); 
            lecturerSelect.innerHTML = '<option value="">-- Lỗi tải danh sách --</option>'; 
        } 
        lecturerSelect.disabled = false; 
    }
    
    // Gán sự kiện cho 2 dropdown lọc khoa
    const addFaculty = document.getElementById('add_faculty');
    const editFaculty = document.getElementById('edit_faculty');
    if (addFaculty) {
        addFaculty.addEventListener('change', function () { 
            loadLecturers(this.value, 'add_lecturer_id'); 
        });
    }
    if (editFaculty) {
        editFaculty.addEventListener('change', function () { 
            loadLecturers(this.value, 'edit_lecturer_id'); 
        });
    }

    // === 4. HÀM AJAX ĐỂ KIỂM TRA TÌNH TRẠNG PHÒNG ===
    window.checkRoomAvailability = async function(prefix = 'add') { 
        const roomIdEl = document.getElementById(`${prefix}_room_id`);
        const scheduleDateEl = document.getElementById(`${prefix}_schedule_date`);
        const startTimeEl = document.getElementById(`${prefix}_start_time`);
        const endTimeEl = document.getElementById(`${prefix}_end_time`);
        const statusSpan = document.getElementById(`${prefix}_room_status`); 

        if (!roomIdEl || !scheduleDateEl || !startTimeEl || !endTimeEl || !statusSpan) return;

        const roomId = roomIdEl.value;
        const scheduleDate = scheduleDateEl.value;
        const startTime = startTimeEl.value;
        const endTime = endTimeEl.value;
        
        const excludeId = (prefix === 'edit') ? document.getElementById('edit_schedule_id').value : null; 
        
        if (!roomId || !scheduleDate || !startTime || !endTime) { 
            statusSpan.textContent = ''; 
            statusSpan.className = 'status-message status-idle'; 
            statusSpan.style.display = 'none'; 
            return; 
        } 
        
        if (startTime >= endTime) { 
            statusSpan.textContent = 'Lỗi: Giờ kết thúc phải sau giờ bắt đầu.'; 
            statusSpan.className = 'status-message status-error'; 
            statusSpan.style.display = 'block'; 
            return; 
        } 
        
        statusSpan.textContent = 'Đang kiểm tra...'; 
        statusSpan.className = 'status-message'; 
        statusSpan.style.display = 'block'; 
        
        try { 
            let url = `../../handle/ajax_check_room.php?room_id=${roomId}&schedule_date=${scheduleDate}&start_time=${startTime}&end_time=${endTime}`; 
            if (excludeId) { 
                url += `&exclude_id=${excludeId}`; 
            } 
            
            const response = await fetch(url); 
            const data = await response.json(); 
            
            if (response.ok) { 
                if (data.status === 'available') { 
                    statusSpan.textContent = data.message; 
                    statusSpan.className = 'status-message status-available'; 
                } else { 
                    statusSpan.textContent = data.message; 
                    statusSpan.className = 'status-message status-conflict'; 
                } 
            } else { 
                statusSpan.textContent = 'Lỗi khi kiểm tra: ' + (data.message || 'Không rõ'); 
                statusSpan.className = 'status-message status-error'; 
            } 
        } catch (error) { 
            console.error('Lỗi AJAX:', error); 
            statusSpan.textContent = 'Lỗi kết nối máy chủ.'; 
            statusSpan.className = 'status-message status-error'; 
        } 
    }
    
    // Gán sự kiện cho các trường trong modal Thêm
    document.querySelectorAll('.schedule-check-trigger').forEach(field => { 
        field.addEventListener('change', () => checkRoomAvailability('add')); 
    });
    
    // Gán sự kiện cho các trường trong modal Sửa
    document.querySelectorAll('.schedule-check-trigger-edit').forEach(field => { 
        field.addEventListener('change', () => checkRoomAvailability('edit')); 
    });
})();
</script>


<?php
// === AJAX CHECK ===
if (!$is_ajax_request) {
    require_once '../_templates/_footer.php';
}
// === END AJAX CHECK ===
?>