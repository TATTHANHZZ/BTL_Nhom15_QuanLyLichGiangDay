<?php
// /views/admin/dashboard.php
// ĐÃ NÂNG CẤP: Thêm lại Biểu đồ Gantt chi tiết (theo phòng)

// 1. NẠP CÁC FILE CHỨC NĂNG CẦN THIẾT
require_once __DIR__ . '/../../functions/auth.php';
require_once __DIR__ . '/../../functions/db_connection.php';
require_once __DIR__ . '/../../functions/dashboard_functions.php'; 
require_once __DIR__ . '/../../functions/semester_functions.php'; 
require_once __DIR__ . '/../../functions/faculty_functions.php'; 

require_role('admin'); 
$page_title = "Bảng Điều Khiển Admin"; 

// 2. LẤY DỮ LIỆU ĐỘNG TỪ DATABASE
$active_semester = get_active_semester($pdo); 
$active_semester_id = $active_semester ? $active_semester['id'] : null;

// Lấy các thẻ thống kê
$stats = get_admin_dashboard_stats($pdo, $active_semester_id); 
$total_faculties = count_all_faculties($pdo); 

// Lấy dữ liệu cho các biểu đồ
$chart_schedules_by_faculty = get_chart_schedule_by_faculty($pdo, $active_semester_id);
$chart_request_stats = get_chart_request_stats($pdo, $active_semester_id);

// Lấy dữ liệu cho BIỂU ĐỒ MẬT ĐỘ + BIỂU ĐỒ GANTT (tất cả lịch hôm nay)
$todays_schedules = [];
if ($active_semester_id) {
    $todays_schedules = get_today_schedules_for_admin($pdo, $active_semester_id);
}

// (Không cần hàm get_current_schedules_for_admin nữa)

// 3. NẠP HEADER
include __DIR__ . '/../_templates/_header.php'; 

// 4. NẠP SIDEBAR
include __DIR__ . '/../_templates/_sidebar_admin.php'; 
?>

<div class="main-content">
    
    <div class="page-header">
        <h1>Chào mừng Admin, <?php echo htmlspecialchars($_SESSION['username'] ?? 'Quản Trị Viên'); ?>!</h1>
        
        <?php if ($active_semester): ?>
            <p>Tổng quan hệ thống cho <strong style="color: var(--primary-color);"><?php echo htmlspecialchars($active_semester['name']); ?></strong></p>
        <?php else: ?>
            <p style="color: var(--warning-color);">
                <i class="fa-solid fa-triangle-exclamation"></i> Hiện chưa có học kỳ nào được kích hoạt. Vui lòng <a href="manage_semesters.php">kích hoạt</a> một học kỳ.
            </p>
        <?php endif; ?>
        <p style="color: var(--light-text-color); font-size: 0.9em;">Hôm nay là: <?php echo date('l, d/m/Y'); ?></p>
    </div>

    <div class="dashboard-stats-grid">
        <div class="card stat-card">
            <div class="stat-icon" style="background-color: #dbe4ff;">
                <i class="fa-solid fa-users" style="color: #4a69bd;"></i>
            </div>
            <div class="stat-info">
                <h3><?php echo $stats['total_lecturers'] ?? 0; ?></h3> 
                <p>Giảng Viên</p>
            </div>
        </div>
        <div class="card stat-card">
            <div class="stat-icon" style="background-color: #d4edda;">
                <i class="fa-solid fa-building-columns" style="color: #28a745;"></i>
            </div>
            <div class="stat-info">
                <h3><?php echo $total_faculties; ?></h3>
                <p>Khoa</p>
            </div>
        </div>
        <div class="card stat-card">
            <div class="stat-icon" style="background-color: #fff3cd;">
                <i class="fa-solid fa-calendar-days" style="color: #ffc107;"></i>
            </div>
            <div class="stat-info">
                <h3><?php echo $stats['total_schedules'] ?? 0; ?></h3>
                <p>Lịch Trình (Học kỳ này)</p>
            </div>
        </div>
    </div> 

    
    <div class="dashboard-chart-grid">
        
        <div class="card chart-container-large">
            <div class="card-header">
                <h2><i class="fa-solid fa-chart-bar"></i> Mật độ Lịch giảng Hôm Nay (<?php echo date('d/m/Y'); ?>)</h2>
            </div>
            <div class="card-body">
                <canvas id="todayScheduleChart"></canvas>
            </div>
        </div>
        
        <div class="card chart-container-small">
            <div class="card-header">
                <h2><i class="fa-solid fa-inbox"></i> Tình trạng Yêu cầu</h2>
            </div>
            <div class="card-body">
                <canvas id="requestStatsChart"></canvas>
            </div>
        </div>

        <div class="card chart-container-full">
            <div class="card-header">
                <h2><i class="fa-solid fa-person-chalkboard"></i> Chi tiết Lịch giảng theo Phòng (Hôm nay)</h2>
            </div>
            <div class="card-body table-container"> 
                <canvas id="ganttScheduleChart"></canvas>
            </div>
        </div>

        <div class="card chart-container-full">
             <div class="card-header">
                <h2><i class="fa-solid fa-chart-column"></i> Khối lượng giảng dạy (Học kỳ)</h2>
            </div>
            <div class="card-body">
                <canvas id="schedulesByFacultyChart"></canvas>
            </div>
        </div>

    </div>


</div> <script>
(function() { 
    if (typeof Chart === 'undefined') {
        console.error('Chart.js chưa được tải.');
        return;
    }

    // 1. Biến để lưu trữ các đối tượng biểu đồ
    let todayChart, requestChart, scheduleChart, ganttChart; // Thêm ganttChart

    // 2. Lấy dữ liệu PHP
    const chartData = {
        todaySchedules: <?php echo json_encode($todays_schedules); ?>, 
        schedulesByFaculty: <?php echo json_encode($chart_schedules_by_faculty); ?>,
        requestStats: <?php echo json_encode($chart_request_stats); ?>
    };
    
    // 3. Hàm tạo màu (mới)
    const dynamicColors = (count) => {
        const colors = [];
        const baseColors = [
            'rgba(74, 105, 189, 0.7)', 'rgba(40, 167, 69, 0.7)', 'rgba(255, 193, 7, 0.7)',
            'rgba(220, 53, 69, 0.7)', 'rgba(23, 162, 184, 0.7)', 'rgba(108, 117, 125, 0.7)',
            'rgba(111, 66, 193, 0.7)', 'rgba(253, 126, 20, 0.7)'
        ];
        for (let i = 0; i < count; i++) {
            colors.push(baseColors[i % baseColors.length]);
        }
        return colors;
    };

    // 4. HÀM Lấy màu sắc dựa trên theme
    function getThemeColors() {
        const isDarkMode = document.documentElement.getAttribute('data-theme') === 'dark';
        return {
            textColor: isDarkMode ? 'rgba(255, 255, 255, 0.8)' : 'rgba(0, 0, 0, 0.7)',
            gridColor: isDarkMode ? 'rgba(255, 255, 255, 0.1)' : 'rgba(0, 0, 0, 0.1)',
            tooltipBg: isDarkMode ? 'rgba(0,0,0,0.8)' : 'rgba(255,255,255,0.9)',
            tooltipTitle: isDarkMode ? '#fff' : '#000',
            tooltipBody: isDarkMode ? '#fff' : '#000'
        };
    }

    // 5. HÀM KHỞI TẠO BIỂU ĐỒ
    function initCharts() {
        const colors = getThemeColors();
        
        Chart.defaults.font.family = "'Segoe UI', 'Roboto', 'Helvetica Neue', 'Arial', sans-serif";
        Chart.defaults.plugins.legend.position = 'bottom';

        
        // === BIỂU ĐỒ 1: MẬT ĐỘ LỊCH GIẢNG (Giữ nguyên) ===
        const ctxTodaySchedule = document.getElementById('todayScheduleChart');
        if (ctxTodaySchedule) {
            
            const hourlyLoad = new Array(24).fill(0); 
            const parseTime = (timeStr) => {
                const [hours] = timeStr.split(':');
                return parseInt(hours);
            };

            chartData.todaySchedules.forEach(s => {
                const startHour = parseTime(s.start_time);
                const endHour = parseTime(s.end_time); 
                for (let h = startHour; h < endHour; h++) {
                    if (h >= 0 && h < 24) { hourlyLoad[h]++; }
                }
            });

            const chartLabels = [];
            const chartDataPoints = [];
            let hasData = false;
            for (let h = 6; h <= 18; h++) {
                chartLabels.push(`${h}:00`);
                const load = hourlyLoad[h];
                chartDataPoints.push(load);
                if (load > 0) hasData = true;
            }

            if (hasData) {
                todayChart = new Chart(ctxTodaySchedule, {
                    type: 'bar', 
                    data: {
                        labels: chartLabels,
                        datasets: [{
                            label: 'Số lớp đang diễn ra',
                            data: chartDataPoints,
                            backgroundColor: 'rgba(74, 105, 189, 0.7)',
                            borderColor: 'rgba(74, 105, 189, 1)',
                            borderWidth: 1,
                            maxBarThickness: 50 
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            x: { ticks: { color: colors.textColor }, grid: { display: false } },
                            y: { 
                                beginAtZero: true,
                                ticks: { color: colors.textColor, precision: 0 },
                                title: { display: true, text: 'Số lớp', color: colors.textColor },
                                grid: { color: colors.gridColor }
                            }
                        },
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                backgroundColor: colors.tooltipBg, 
                                titleColor: colors.tooltipTitle, 
                                bodyColor: colors.tooltipBody
                            }
                        }
                    }
                });
            } else {
                const ctx = ctxTodaySchedule.getContext('2d');
                ctx.textAlign = 'center'; ctx.textBaseline = 'middle';
                ctx.font = '16px ' + Chart.defaults.font.family;
                ctx.fillStyle = colors.textColor;
                ctx.fillText("Không có lịch giảng dạy nào hôm nay.", ctxTodaySchedule.width / 2, ctxTodaySchedule.height / 2);
            }
        }
        
        
        // === BIỂU ĐỒ 2: Tình trạng Yêu cầu (Giữ nguyên) ===
        const ctxRequests = document.getElementById('requestStatsChart');
        if (ctxRequests) {
            const labels = chartData.requestStats.map(item => {
                if (item.status === 'pending') return 'Chờ duyệt';
                if (item.status === 'approved') return 'Đã duyệt';
                if (item.status === 'rejected') return 'Bị từ chối';
                return item.status;
            });
            const data = chartData.requestStats.map(item => item.count);
            const colorsMap = {
                'pending': 'rgba(255, 193, 7, 0.7)',
                'approved': 'rgba(40, 167, 69, 0.7)',
                'rejected': 'rgba(220, 53, 69, 0.7)'
            };
            const backgroundColors = chartData.requestStats.map(item => colorsMap[item.status] || 'rgba(108, 117, 125, 0.7)');

            if (chartData.requestStats.length > 0) {
                requestChart = new Chart(ctxRequests, {
                    type: 'doughnut',
                    data: {
                        labels: labels,
                        datasets: [{
                            label: 'Số Yêu cầu',
                            data: data,
                            backgroundColor: backgroundColors,
                            hoverOffset: 4
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { labels: { color: colors.textColor } },
                            tooltip: {
                                backgroundColor: colors.tooltipBg, 
                                titleColor: colors.tooltipTitle, 
                                bodyColor: colors.tooltipBody 
                            }
                        }
                    }
                });
            } else {
                const ctx = ctxRequests.getContext('2d');
                ctx.textAlign = 'center'; ctx.textBaseline = 'middle';
                ctx.font = '16px ' + Chart.defaults.font.family;
                ctx.fillStyle = colors.textColor;
                ctx.fillText("Chưa có dữ liệu.", ctxRequests.width / 2, ctxRequests.height / 2);
            }
        }

        // === BIỂU ĐỒ 3: GANTT CHI TIẾT (BIỂU ĐỒ MỚI) ===
        const ctxGanttSchedule = document.getElementById('ganttScheduleChart');
        if (ctxGanttSchedule) {
            
            const yLabels = [];
            const ganttData = [];
            const backgroundColors = [];
            const colorPalette = dynamicColors(20);
            let colorIndex = 0;

            const parseGanttTime = (timeStr) => {
                const [hours, minutes] = timeStr.split(':');
                return parseInt(hours) + parseInt(minutes) / 60;
            };

            const schedulesByRoom = {};
            chartData.todaySchedules.forEach(s => {
                const room = s.room_name || 'Phòng Khác';
                if (!schedulesByRoom[room]) { schedulesByRoom[room] = []; }
                schedulesByRoom[room].push(s);
            });
            
            const sortedRooms = Object.keys(schedulesByRoom).sort();

            sortedRooms.forEach(roomName => {
                yLabels.push(roomName); 
                schedulesByRoom[roomName].forEach(s => {
                    ganttData.push({
                        x: [parseGanttTime(s.start_time), parseGanttTime(s.end_time)],
                        y: roomName,
                        lecturer: s.lecturer_name,
                        subject: s.subject_name,
                        class: s.class_name || 'N/A',
                        timeStr: `${s.start_time.substring(0,5)} - ${s.end_time.substring(0,5)}`
                    });
                    backgroundColors.push(colorPalette[colorIndex % colorPalette.length]);
                    colorIndex++;
                });
            });

            // Tự động đặt chiều cao
            const barHeightPerRoom = 40; 
            const minChartHeight = 400; 
            const roomCount = yLabels.length;
            let newChartHeight = roomCount * barHeightPerRoom + 50;
            if (newChartHeight < minChartHeight) newChartHeight = minChartHeight;
            ctxGanttSchedule.style.height = `${newChartHeight}px`;

            if (ganttData.length > 0) {
                ganttChart = new Chart(ctxGanttSchedule, {
                    type: 'bar', 
                    data: {
                        labels: yLabels,
                        datasets: [{
                            label: 'Lịch học',
                            data: ganttData,
                            backgroundColor: backgroundColors,
                        }]
                    },
                    options: {
                        indexAxis: 'y',
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            x: { 
                                type: 'linear', min: 7, max: 18,
                                ticks: { callback: function(value) { return value + ':00'; }, color: colors.textColor },
                                title: { display: true, text: 'Giờ trong ngày', color: colors.textColor },
                                grid: { color: colors.gridColor } 
                            },
                            y: { 
                                ticks: { color: colors.textColor, padding: 5 }, 
                                grid: { display: false }
                            }
                        },
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                backgroundColor: colors.tooltipBg, 
                                titleColor: colors.tooltipTitle, 
                                bodyColor: colors.tooltipBody,
                                callbacks: {
                                    title: function(context) { return context[0].label; },
                                    label: function(context) { return `GV: ${context.raw.lecturer}`; },
                                    afterLabel: function(context) {
                                        return [
                                            `Môn: ${context.raw.subject}`,
                                            `Lớp: ${context.raw.class}`,
                                            `Giờ: ${context.raw.timeStr}`
                                        ];
                                    }
                                }
                            }
                        }
                    }
                });
            } else {
                ctxGanttSchedule.style.height = '350px';
                const ctx = ctxGanttSchedule.getContext('2d');
                ctx.textAlign = 'center'; ctx.textBaseline = 'middle';
                ctx.font = '16px ' + Chart.defaults.font.family;
                ctx.fillStyle = colors.textColor;
                ctx.fillText("Không có lịch giảng dạy nào hôm nay.", ctxGanttSchedule.width / 2, ctxGanttSchedule.height / 2);
            }
        }

        // === BIỂU ĐỒ 4: Lịch giảng theo Khoa (Giữ nguyên) ===
        const ctxSchedules = document.getElementById('schedulesByFacultyChart');
        if (ctxSchedules) {
            const labels = chartData.schedulesByFaculty.map(item => item.name);
            const data = chartData.schedulesByFaculty.map(item => item.count);

            if (chartData.schedulesByFaculty.length > 0) {
                scheduleChart = new Chart(ctxSchedules, {
                    type: 'bar',
                    data: {
                        labels: labels,
                        datasets: [{
                            label: 'Tổng số lịch giảng',
                            data: data,
                            backgroundColor: 'rgba(74, 105, 189, 0.7)',
                            borderColor: 'rgba(74, 105, 189, 1)',
                            borderWidth: 1
                        }]
                    },
                    options: {
                        indexAxis: 'y',
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            x: { ticks: { color: colors.textColor }, grid: { color: colors.gridColor } },
                            y: { ticks: { color: colors.textColor }, grid: { display: false } }
                        },
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                backgroundColor: colors.tooltipBg, 
                                titleColor: colors.tooltipTitle, 
                                bodyColor: colors.tooltipBody 
                            }
                        }
                    }
                });
            } else {
                ctxSchedules.style.height = '350px';
                const ctx = ctxSchedules.getContext('2d');
                ctx.textAlign = 'center'; ctx.textBaseline = 'middle';
                ctx.font = '16px ' + Chart.defaults.font.family;
                ctx.fillStyle = colors.textColor;
                ctx.fillText("Chưa có dữ liệu.", ctxSchedules.width / 2, ctxSchedules.height / 2);
            }
        }
    } // --- Kết thúc hàm initCharts ---

    // 6. HÀM CẬP NHẬT MÀU SẮC
    function updateChartColors() {
        const colors = getThemeColors();

        // Cập nhật biểu đồ 1 (Mật độ)
        if (todayChart) {
            const chartOptions = todayChart.options;
            chartOptions.scales.y.ticks.color = colors.textColor;
            chartOptions.scales.y.title.color = colors.textColor;
            chartOptions.scales.y.grid.color = colors.gridColor;
            chartOptions.scales.x.ticks.color = colors.textColor;
            chartOptions.plugins.tooltip.backgroundColor = colors.tooltipBg;
            chartOptions.plugins.tooltip.titleColor = colors.tooltipTitle;
            chartOptions.plugins.tooltip.bodyColor = colors.tooltipBody;
            todayChart.update();
        }
        
        // Cập nhật biểu đồ 2 (Yêu cầu)
        if (requestChart) {
            const chartOptions = requestChart.options;
            chartOptions.plugins.legend.labels.color = colors.textColor;
            chartOptions.plugins.tooltip.backgroundColor = colors.tooltipBg;
            chartOptions.plugins.tooltip.titleColor = colors.tooltipTitle;
            chartOptions.plugins.tooltip.bodyColor = colors.tooltipBody;
            requestChart.update();
        }

        // Cập nhật biểu đồ 3 (Gantt)
        if (ganttChart) {
            const chartOptions = ganttChart.options;
            chartOptions.scales.x.ticks.color = colors.textColor;
            chartOptions.scales.x.title.color = colors.textColor;
            chartOptions.scales.x.grid.color = colors.gridColor;
            chartOptions.scales.y.ticks.color = colors.textColor;
            chartOptions.plugins.tooltip.backgroundColor = colors.tooltipBg;
            chartOptions.plugins.tooltip.titleColor = colors.tooltipTitle;
            chartOptions.plugins.tooltip.bodyColor = colors.tooltipBody;
            ganttChart.update();
        }
        
        // Cập nhật biểu đồ 4 (Khối lượng)
        if (scheduleChart) {
            const chartOptions = scheduleChart.options;
            chartOptions.scales.x.ticks.color = colors.textColor;
            chartOptions.scales.x.grid.color = colors.gridColor;
            chartOptions.scales.y.ticks.color = colors.textColor;
            chartOptions.plugins.tooltip.backgroundColor = colors.tooltipBg;
            chartOptions.plugins.tooltip.titleColor = colors.tooltipTitle;
            chartOptions.plugins.tooltip.bodyColor = colors.tooltipBody;
            scheduleChart.update();
        }
    }

    // 7. CHẠY HÀM
    
    // Chạy lần đầu khi tải trang
    initCharts(); 

    // Lắng nghe sự kiện "themeChanged" từ _footer.php
    document.addEventListener('themeChanged', updateChartColors);

})();
</script>
<?php
// 6. NẠP FOOTER MỚI
include __DIR__ . '/../_templates/_footer.php'; 
?>