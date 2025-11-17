<?php
session_start();
require_once '../../functions/auth.php';
require_once '../../functions/db_connection.php';
require_once '../../functions/schedule_functions.php';
require_once '../../functions/room_functions.php';
require_role('lecturer');

$schedules_from_db = get_schedules_by_lecturer($pdo, $_SESSION['user_id']);
$all_rooms = get_all_rooms($pdo);
$calendar_events = [];

foreach ($schedules_from_db as $schedule) {
    if (empty($schedule['schedule_date'])) { continue; }
    $start_datetime = $schedule['schedule_date'] . 'T' . $schedule['start_time'];
    $end_datetime = $schedule['schedule_date'] . 'T' . $schedule['end_time'];
    $calendar_events[] = [
        'id' => $schedule['id'],
        'title' => $schedule['subject_name'],
        'start' => $start_datetime,
        'end' => $end_datetime,
        'extendedProps' => [
            'class_name' => $schedule['class_name'] ?? 'N/A',
            'room_name' => $schedule['room_name'] ?? 'N/A',
            'fullDate' => date('d/m/Y', strtotime($schedule['schedule_date'])),
            'timeRange' => date('H:i', strtotime($schedule['start_time'])) . ' - ' . date('H:i', strtotime($schedule['end_time'])),
            'original_date' => $schedule['schedule_date'],
            'original_start_time' => $schedule['start_time'],
            'original_end_time' => $schedule['end_time'],
            'original_room_name' => $schedule['room_name'] ?? ''
        ]
    ];
}
$events_json = json_encode($calendar_events);

$page_title = "Lịch Giảng Dạy Của Tôi";
require_once '../_templates/_header.php';
?>

<?php require_once '../_templates/_sidebar_lecturer.php'; ?>

<style>
    /* CSS của bạn giữ nguyên, không thay đổi */
    .modal-details p { margin: 5px 0; font-size: 1.1em; }
    .modal-details strong { min-width: 80px; display: inline-block; }
    .status-message { font-size: 0.9em; font-weight: bold; padding: 5px; margin-top: 5px; border-radius: 4px; display: none; }
    .status-available { color: #28a745; background-color: #d4edda; }
    .status-conflict { color: #dc3545; background-color: #f8d7da; }
    .status-error { color: #721c24; background-color: #f8d7da; }
    .status-idle { display: none; }
    .fc-event-main-frame { white-space: normal !important; }
    .fc-event-title { font-weight: bold !important; }
    .fc-event-time { font-weight: bold; }
    .fc-dayGridMonth-view .event-details { display: none; }
    .event-content { padding: 2px 4px; font-size: 0.85em; cursor: pointer; line-height: 1.4; }
</style>

<div class="main-content">
    <div class="page-header">
        <h1><i class="fa-solid fa-calendar-week"></i> <?php echo htmlspecialchars($page_title); ?></h1>
        <p>Xem lịch giảng dạy của bạn theo tuần, tháng hoặc ngày.</p>
    </div>

    <?php if (isset($_SESSION['success_message'])): ?>
        <div class="alert alert-success">
            <?php echo $_SESSION['success_message']; unset($_SESSION['success_message']); ?>
        </div>
    <?php endif; ?>
    <?php if (isset($_SESSION['error_message'])): ?>
        <div class="alert alert-danger"><?php echo $_SESSION['error_message']; unset($_SESSION['error_message']); ?>
        </div>
    <?php endif; ?>

    <div class="card">
        <div class="card-body">
            <div id="calendar"></div>
        </div>
    </div>
</div>
<div id="viewEventModal" class="modal">
    <div class="modal-content">
        <span class="close-btn" onclick="closeViewModal()">&times;</span>
        <h2><i class="fa-solid fa-calendar-day"></i> Chi Tiết Lịch Giảng Dạy</h2>
        <div class="modal-details" style="margin-top: 20px; margin-bottom: 25px;">
            <p><strong>Môn học:</strong> <span id="event_title"></span></p>
            <p><strong>Lớp:</strong> <span id="event_class"></span></p>
            <p><strong>Phòng:</strong> <span id="event_room"></span></p>
            <p><strong>Ngày:</strong> <span id="event_date"></span></p>
            <p><strong>Thời gian:</strong> <span id="event_time"></span></p>
        </div>
        <button id="openRequestModalBtn" class="btn btn-primary">
            <i class="fa-solid fa-paper-plane"></i> Yêu Cầu Thay Đổi
        </button>
        <button onclick="closeViewModal()" class="btn btn-secondary">
            <i class="fa-solid fa-times"></i> Đóng
        </button>
    </div>
</div>

<div id="requestModal" class="modal">
    <div class="modal-content">
        <span class="close-btn" onclick="closeRequestModal()">&times;</span>
        <h2><i class="fa-solid fa-paper-plane"></i> Gửi Yêu Cầu Thay Đổi</h2>
        <form action="../../handle/request_process.php" method="post" id="requestForm">
            <input type="hidden" name="action" value="submit_request">
            <input type="hidden" id="modal_schedule_id" name="schedule_id">

            <div class="form-group">
                <label>Lịch trình gốc:</label>
                <p id="original_schedule_info" style="font-weight: bold; color: var(--primary-color);"></p>
            </div>
            <div class="form-group">
                <label for="request_type">Loại yêu cầu (*)</label>
                <select name="request_type" id="request_type" class="form-control" onchange="toggleRequestFields()" required>
                    <option value="Dạy bù">Dạy bù (Đổi ngày/giờ)</option>
                    <option value="Đổi phòng">Đổi phòng (Giữ nguyên ngày/giờ)</option>
                    <option value="Lý do khác">Lý do khác (Chỉ gửi lý do)</option>
                </select>
            </div>
            <div id="request_fields_wrapper">
                <p><strong>Thông tin đề xuất (chỉ điền những mục cần thay đổi):</strong></p>
                <div class="form-grid-2">
                    <div class="form-group request-field" id="field_new_date">
                        <label>Ngày mới</label>
                        <input type="date" id="new_date" name="new_date" class="form-control schedule-check-trigger">
                    </div>
                    <div class="form-group request-field" id="field_new_location">
                        <label>Địa điểm mới (Phòng)</label>
                        <select id="new_location" name="new_location" class="form-control schedule-check-trigger">
                            <option value="">-- Chọn phòng mới --</option>
                            <?php foreach ($all_rooms as $room): ?>
                                <option value="<?php echo $room['id']; ?>"><?php echo htmlspecialchars($room['name'] . ' (' . $room['building'] . ')'); ?></option>
                            <?php endforeach; ?>
                        </select>
                        <span id="room_status" class="status-message"></span>
                    </div>
                    <div class="form-group request-field" id="field_new_start_time">
                        <label>Giờ bắt đầu mới</label>
                        <input type="time" id="new_start_time" name="new_start_time" class="form-control schedule-check-trigger">
                    </div>
                    <div class="form-group request-field" id="field_new_end_time">
                        <label>Giờ kết thúc mới</label>
                        <input type="time" id="new_end_time" name="new_end_time" class="form-control schedule-check-trigger">
                    </div>
                </div>
            </div>
            <div class="form-group">
                <label for="reason">Lý do chi tiết (*)</label>
                <textarea name="reason" class="form-control" rows="3" required></textarea>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-paper-plane"></i> Gửi Yêu Cầu
                </button>
            </div>
        </form>
    </div>
</div>

<script data-ajax-script="true">
    // ==============================================================
    // === SỬA LỖI 1: Biến thành `window.` để _footer có thể dọn dẹp ===
    // ==============================================================
    window.originalEventData = {}; 
    
    var calendarEl = document.getElementById('calendar');
    var viewModal = document.getElementById('viewEventModal');
    var requestModal = document.getElementById('requestModal');
    var openRequestBtn = document.getElementById('openRequestModalBtn');
    
    if (calendarEl) {
        // Gán vào `window.calendar`
        window.calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            headerToolbar: { left: 'prev,next today', center: 'title', right: 'dayGridMonth,timeGridWeek,timeGridDay,listWeek' },
            locale: 'vi', firstDay: 1, eventTimeFormat: { hour: '2-digit', minute: '2-digit', hour12: false },
            nowIndicator: true, slotMinTime: '06:00:00', slotMaxTime: '22:00:00',
            eventClick: function (info) {
                const event = info.event; const props = event.extendedProps;
                
                // ==============================================================
                // === SỬA LỖI 2: Dùng `window.originalEventData` ===
                // ==============================================================
                window.originalEventData = { id: event.id, date: props.original_date, start: props.original_start_time, end: props.original_end_time, room_name: props.room_name };
                
                if (document.getElementById('event_title')) {
                    document.getElementById('event_title').textContent = event.title;
                    document.getElementById('event_class').textContent = props.class_name;
                    document.getElementById('event_room').textContent = props.room_name;
                    document.getElementById('event_date').textContent = props.fullDate;
                    document.getElementById('event_time').textContent = props.timeRange;
                }
                let originalInfo = `${event.title} - Lớp ${props.class_name} (lúc ${props.timeRange})`;
                if (openRequestBtn) {
                    openRequestBtn.setAttribute('data-id', event.id);
                    openRequestBtn.setAttribute('data-info', originalInfo);
                }
                if (viewModal) viewModal.style.display = 'block';
            },
            eventContent: function (arg) {
                let class_name = arg.event.extendedProps.class_name;
                let room_name = arg.event.extendedProps.room_name;
                let timeText = arg.timeText; let title = arg.event.title;
                if (arg.view.type === 'dayGridMonth') {
                    return { html: `<div class="event-content" style="overflow: hidden; text-overflow: ellipsis; white-space: nowrap;"><b>${timeText}</b> - ${title}</div>` };
                }
                return { html: `<div class="event-content"><b>${timeText}</b><br><b>${title}</b><div class="event-details"><i>Lớp: ${class_name}</i><br><i>Phòng: ${room_name}</i></div></div>` };
            },
            events: <?php echo $events_json; ?>
        });
        window.calendar.render();
    } // kết thúc if (calendarEl)

    if (openRequestBtn) {
        openRequestBtn.addEventListener('click', function () {
            const scheduleId = this.getAttribute('data-id');
            const originalInfo = this.getAttribute('data-info');
            document.getElementById('modal_schedule_id').value = scheduleId;
            document.getElementById('original_schedule_info').innerText = originalInfo;
            document.getElementById('requestForm').reset();
            toggleRequestFields();
            closeViewModal();
            if (requestModal) requestModal.style.display = 'block';
        });
    }
    
    document.querySelectorAll('#requestModal .schedule-check-trigger').forEach(field => {
        field.addEventListener('change', checkRoomAvailabilityOnRequest);
    });

    function toggleRequestFields() {
        const type = document.getElementById('request_type').value;
        const dateField = document.getElementById('field_new_date');
        const startTimeField = document.getElementById('field_new_start_time');
        const endTimeField = document.getElementById('field_new_end_time');
        const locationField = document.getElementById('field_new_location');
        const statusSpan = document.getElementById('room_status');
        dateField.style.display = 'none'; startTimeField.style.display = 'none'; endTimeField.style.display = 'none'; locationField.style.display = 'none'; statusSpan.style.display = 'none';
        if (type === 'Dạy bù') {
            dateField.style.display = 'block'; startTimeField.style.display = 'block'; endTimeField.style.display = 'block'; locationField.style.display = 'block';
        } else if (type === 'Đổi phòng') {
            locationField.style.display = 'block';
        }
    }
    async function checkRoomAvailabilityOnRequest() {
        const type = document.getElementById('request_type').value;
        const statusSpan = document.getElementById('room_status');
        let roomId = document.getElementById('new_location').value;
        let scheduleDate = document.getElementById('new_date').value;
        let startTime = document.getElementById('new_start_time').value;
        let endTime = document.getElementById('new_end_time').value;
        if (type === 'Đổi phòng') {
            // ==============================================================
            // === SỬA LỖI 3: Dùng `window.originalEventData` ===
            // ==============================================================
            scheduleDate = window.originalEventData.date; 
            startTime = window.originalEventData.start; 
            endTime = window.originalEventData.end;
        }
        if (!roomId || !scheduleDate || !startTime || !endTime) {
            statusSpan.style.display = 'none'; return;
        }
        if (startTime >= endTime) {
            statusSpan.textContent = 'Lỗi: Giờ kết thúc phải sau giờ bắt đầu.'; statusSpan.className = 'status-message status-error'; statusSpan.style.display = 'block'; return;
        }
        statusSpan.textContent = 'Đang kiểm tra...'; statusSpan.className = 'status-message'; statusSpan.style.display = 'block';
        try {
            // ==============================================================
            // === SỬA LỖI 4: Dùng `window.originalEventData` ===
            // ==============================================================
            const excludeId = window.originalEventData.id;
            const url = `../../handle/ajax_check_room.php?room_id=${roomId}&schedule_date=${scheduleDate}&start_time=${startTime}&end_time=${endTime}&exclude_id=${excludeId}`;
            const response = await fetch(url);
            const data = await response.json();
            if (response.ok) {
                statusSpan.textContent = data.message; statusSpan.className = `status-message status-${data.status}`;
            } else {
                statusSpan.textContent = 'Lỗi khi kiểm tra: ' + (data.message || 'Không rõ'); statusSpan.className = 'status-message status-error';
            }
        } catch (error) {
            statusSpan.textContent = 'Lỗi kết nối máy chủ.'; statusSpan.className = 'status-message status-error';
        }
    }
    var viewModal = document.getElementById('viewEventModal');
    var requestModal = document.getElementById('requestModal');
    function closeViewModal() { if (viewModal) viewModal.style.display = 'none'; }
    function closeRequestModal() { if (requestModal) requestModal.style.display = 'none'; }
    window.onclick = function (event) {
        if (event.target == viewModal) { closeViewModal(); }
        if (event.target == requestModal) { closeRequestModal(); }
    }
</script>

<?php require_once '../_templates/_footer.php'; ?>