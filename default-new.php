<?php
    // Default Dashboard Page - Modern Design v2.0
    if(!isset($_SESSION['ADMIN']) && !isset($_SESSION['BCH']) && !isset($_SESSION['STUDENT']) && !isset($_SESSION['BCS'])){
        echo '<script>window.location.href = "login/index.php";</script>';
        exit;
    }

    // Get statistics
    $totalStudents = count($sinhvien->SinhVienGetAll());
    $totalClasses = count($lop->LopGetAll());

    // Get current scoring period
    require_once './database/bangdiemCls.php';
    $bangdiem = new Bangdiem();
    $currentPeriod = $bangdiem->BangdiemGetbyCheckNew();

    // Calculate average score and distribution
    $allScores = $bangdiem->BangdiemGetAll();
    $totalScore = 0;
    $scoreCount = 0;
    $excellent = 0; // >=90
    $good = 0;      // 80-89
    $fair = 0;      // 65-79
    $poor = 0;      // <65

    foreach($allScores as $score) {
        if($score->TONGDIEMKHOA != null && $score->TONGDIEMKHOA > 0) {
            $totalScore += $score->TONGDIEMKHOA;
            $scoreCount++;

            if($score->TONGDIEMKHOA >= 90) $excellent++;
            elseif($score->TONGDIEMKHOA >= 80) $good++;
            elseif($score->TONGDIEMKHOA >= 65) $fair++;
            else $poor++;
        }
    }
    $avgScore = $scoreCount > 0 ? round($totalScore / $scoreCount, 1) : 0;

    // Get recent activities (mock data for now)
    $recentActivities = [
        ['user' => 'Nguyễn Văn A', 'action' => 'đã nộp minh chứng', 'time' => '5 phút trước', 'type' => 'success'],
        ['user' => 'Trần Thị B', 'action' => 'đã cập nhật điểm', 'time' => '15 phút trước', 'type' => 'info'],
        ['user' => 'Lê Văn C', 'action' => 'đã tham gia hoạt động', 'time' => '1 giờ trước', 'type' => 'primary'],
    ];

    // Get user role
    $userRole = '';
    $isAdmin = false;
    if(isset($_SESSION['ADMIN'])) { $userRole = 'Quản trị viên'; $isAdmin = true; }
    else if(isset($_SESSION['BCH'])) { $userRole = 'Ban chấp hành'; $isAdmin = true; }
    else if(isset($_SESSION['BCS'])) $userRole = 'Ban cán sự';
    else $userRole = 'Sinh viên';
?>

<style>
/* Enhanced Page Header with Gradient */
.page-header {
    background: linear-gradient(135deg, rgba(25, 118, 210, 0.05) 0%, rgba(66, 165, 245, 0.02) 100%);
    padding: var(--space-8) var(--space-6);
    border-radius: var(--radius-2xl);
    margin-bottom: var(--space-8);
    border: 1px solid rgba(25, 118, 210, 0.1);
}

.page-title {
    background: linear-gradient(135deg, #1976d2 0%, #42a5f5 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin-bottom: var(--space-2);
}

/* Welcome Card */
.welcome-card {
    background: linear-gradient(135deg, #1976d2 0%, #2196f3 50%, #42a5f5 100%);
    color: white;
    padding: var(--space-8);
    border-radius: var(--radius-xl);
    margin-bottom: var(--space-6);
    position: relative;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(25, 118, 210, 0.2);
}

.welcome-card::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -20%;
    width: 400px;
    height: 400px;
    background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, transparent 70%);
    border-radius: 50%;
}

.welcome-card h2 {
    font-size: var(--text-4xl);
    font-weight: var(--font-bold);
    margin-bottom: var(--space-2);
    position: relative;
    z-index: 1;
}

.welcome-card p {
    font-size: var(--text-lg);
    opacity: 0.9;
    position: relative;
    z-index: 1;
}

.welcome-time {
    display: inline-block;
    background: rgba(255, 255, 255, 0.2);
    padding: var(--space-2) var(--space-4);
    border-radius: var(--radius-full);
    font-size: var(--text-sm);
    margin-top: var(--space-4);
    backdrop-filter: blur(10px);
}

/* Enhanced Stat Cards */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: var(--space-6);
    margin-bottom: var(--space-8);
}

.card-stat {
    position: relative;
    overflow: hidden;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    border: 1px solid rgba(0, 0, 0, 0.05);
}

.card-stat::before {
    content: '';
    position: absolute;
    top: 0;
    right: 0;
    width: 100px;
    height: 100px;
    background: radial-gradient(circle, rgba(255, 255, 255, 0.5) 0%, transparent 70%);
    opacity: 0;
    transition: opacity 0.3s ease;
}

.card-stat:hover::before {
    opacity: 1;
}

.card-stat:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
}

.stat-icon {
    background: linear-gradient(135deg, var(--icon-from), var(--icon-to));
    position: relative;
    overflow: hidden;
}

.stat-icon::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: linear-gradient(45deg, transparent, rgba(255, 255, 255, 0.3), transparent);
    transform: rotate(45deg);
    animation: shimmer 3s infinite;
}

@keyframes shimmer {
    0% { transform: translateX(-100%) rotate(45deg); }
    100% { transform: translateX(100%) rotate(45deg); }
}

.stat-value {
    font-size: var(--text-4xl);
    font-weight: var(--font-extrabold);
    background: linear-gradient(135deg, var(--text-primary) 0%, var(--neutral-600) 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

.card-stat:nth-child(1) { --icon-from: #1976d2; --icon-to: #42a5f5; }
.card-stat:nth-child(2) { --icon-from: #4caf50; --icon-to: #66bb6a; }
.card-stat:nth-child(3) { --icon-from: #ff9800; --icon-to: #ffb74d; }
.card-stat:nth-child(4) { --icon-from: #f44336; --icon-to: #ef5350; }

/* Chart Card */
.chart-card {
    background: white;
    border-radius: var(--radius-xl);
    padding: var(--space-6);
    box-shadow: var(--shadow-md);
    border: 1px solid rgba(0, 0, 0, 0.05);
    margin-bottom: var(--space-6);
}

.chart-container {
    position: relative;
    height: 300px;
    margin-top: var(--space-6);
}

/* Distribution Cards */
.distribution-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: var(--space-4);
    margin-top: var(--space-6);
}

.distribution-item {
    text-align: center;
    padding: var(--space-4);
    background: var(--neutral-50);
    border-radius: var(--radius-lg);
    border: 2px dashed var(--border-color);
    transition: all 0.3s ease;
}

.distribution-item:hover {
    border-color: var(--item-color);
    background: var(--item-bg);
    transform: translateY(-4px);
}

.distribution-item .count {
    font-size: var(--text-3xl);
    font-weight: var(--font-bold);
    color: var(--item-color);
    margin-bottom: var(--space-2);
}

.distribution-item:nth-child(1) { --item-color: #4caf50; --item-bg: rgba(76, 175, 80, 0.05); }
.distribution-item:nth-child(2) { --item-color: #2196f3; --item-bg: rgba(33, 150, 243, 0.05); }
.distribution-item:nth-child(3) { --item-color: #ff9800; --item-bg: rgba(255, 152, 0, 0.05); }
.distribution-item:nth-child(4) { --item-color: #f44336; --item-bg: rgba(244, 67, 54, 0.05); }

/* Recent Activities */
.activity-list {
    display: flex;
    flex-direction: column;
    gap: var(--space-4);
}

.activity-item {
    display: flex;
    align-items: center;
    gap: var(--space-4);
    padding: var(--space-4);
    background: var(--neutral-50);
    border-radius: var(--radius-lg);
    border-left: 4px solid var(--activity-color);
    transition: all 0.3s ease;
}

.activity-item:hover {
    background: white;
    box-shadow: var(--shadow-sm);
    transform: translateX(4px);
}

.activity-icon {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    background: var(--activity-bg);
    color: var(--activity-color);
    flex-shrink: 0;
}

.activity-item[data-type="success"] { --activity-color: #4caf50; --activity-bg: rgba(76, 175, 80, 0.1); }
.activity-item[data-type="info"] { --activity-color: #2196f3; --activity-bg: rgba(33, 150, 243, 0.1); }
.activity-item[data-type="primary"] { --activity-color: #1976d2; --activity-bg: rgba(25, 118, 210, 0.1); }

.activity-content {
    flex: 1;
}

.activity-time {
    font-size: var(--text-xs);
    color: var(--text-secondary);
    white-space: nowrap;
}

/* Quick Actions */
.quick-actions {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: var(--space-4);
}

.quick-action-btn {
    padding: var(--space-6);
    text-align: center;
    background: white;
    border: 2px solid var(--border-color);
    border-radius: var(--radius-xl);
    transition: all 0.3s ease;
    cursor: pointer;
}

.quick-action-btn:hover {
    border-color: var(--primary-500);
    background: var(--primary-50);
    transform: translateY(-4px);
    box-shadow: var(--shadow-lg);
}

.quick-action-btn svg {
    width: 32px;
    height: 32px;
    color: var(--primary-500);
    margin: 0 auto var(--space-3);
}

/* Responsive */
@media (max-width: 768px) {
    .distribution-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    .quick-actions {
        grid-template-columns: 1fr;
    }

    .welcome-card h2 {
        font-size: var(--text-2xl);
    }
}
</style>

<!-- Welcome Card -->
<?php if($getsinhvien != null): ?>
<div class="welcome-card">
    <h2>Xin chào, <?php echo explode(' ', $getsinhvien->HOTEN)[count(explode(' ', $getsinhvien->HOTEN))-1]; ?>! 👋</h2>
    <p>Chào mừng bạn quay lại hệ thống. Bạn đang đăng nhập với vai trò <strong><?php echo $userRole; ?></strong></p>
    <span class="welcome-time">
        <i data-feather="clock"></i>
        <?php echo date('H:i - d/m/Y'); ?>
    </span>
</div>
<?php endif; ?>

<!-- Page Header -->
<div class="page-header">
    <div class="page-header-left">
        <h1 class="page-title">Bảng điều khiển</h1>
        <p class="page-description">Tổng quan hệ thống đánh giá điểm rèn luyện sinh viên</p>
    </div>
    <?php if($isAdmin): ?>
    <div class="page-header-right">
        <button class="btn btn-outline" onclick="window.location.href='index.php?request=scoreView'">
            <i data-feather="download"></i>
            <span>Xuất báo cáo</span>
        </button>
        <button class="btn btn-primary" onclick="window.location.href='index.php?request=scoreView'">
            <i data-feather="plus"></i>
            <span>Tạo đợt chấm</span>
        </button>
    </div>
    <?php endif; ?>
</div>

<!-- Stats Grid -->
<div class="stats-grid">
    <!-- Total Students -->
    <div class="card card-stat">
        <div class="card-body">
            <div class="stat-icon bg-primary">
                <i data-feather="users"></i>
            </div>
            <div class="stat-content">
                <div class="stat-label">Tổng sinh viên</div>
                <div class="stat-value"><?php echo number_format($totalStudents); ?></div>
                <div class="stat-change positive">
                    <i data-feather="trending-up"></i>
                    Đang hoạt động
                </div>
            </div>
        </div>
    </div>

    <!-- Average Score -->
    <div class="card card-stat">
        <div class="card-body">
            <div class="stat-icon bg-success">
                <i data-feather="award"></i>
            </div>
            <div class="stat-content">
                <div class="stat-label">Điểm trung bình</div>
                <div class="stat-value"><?php echo $avgScore; ?></div>
                <div class="stat-change">
                    Toàn hệ thống
                </div>
            </div>
        </div>
    </div>

    <!-- Total Classes -->
    <div class="card card-stat">
        <div class="card-body">
            <div class="stat-icon bg-warning">
                <i data-feather="book-open"></i>
            </div>
            <div class="stat-content">
                <div class="stat-label">Tổng số lớp</div>
                <div class="stat-value"><?php echo number_format($totalClasses); ?></div>
                <div class="stat-change">
                    Khoa Luật Dân Sự
                </div>
            </div>
        </div>
    </div>

    <!-- Pending Items -->
    <div class="card card-stat">
        <div class="card-body">
            <div class="stat-icon bg-error">
                <i data-feather="alert-circle"></i>
            </div>
            <div class="stat-content">
                <div class="stat-label">Đang chờ duyệt</div>
                <div class="stat-value"><?php echo $poor; ?></div>
                <div class="stat-change negative">
                    Cần xử lý
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Score Distribution -->
<?php if($isAdmin && $scoreCount > 0): ?>
<div class="card chart-card">
    <div class="card-header">
        <h3 class="card-title">Phân bố điểm rèn luyện</h3>
        <span class="badge badge-info"><?php echo $scoreCount; ?> sinh viên đã chấm</span>
    </div>
    <div class="card-body">
        <div class="distribution-grid">
            <div class="distribution-item">
                <div class="count"><?php echo $excellent; ?></div>
                <div class="label">Xuất sắc</div>
                <small class="text-secondary">≥ 90 điểm</small>
            </div>
            <div class="distribution-item">
                <div class="count"><?php echo $good; ?></div>
                <div class="label">Tốt</div>
                <small class="text-secondary">80-89 điểm</small>
            </div>
            <div class="distribution-item">
                <div class="count"><?php echo $fair; ?></div>
                <div class="label">Khá</div>
                <small class="text-secondary">65-79 điểm</small>
            </div>
            <div class="distribution-item">
                <div class="count"><?php echo $poor; ?></div>
                <div class="label">Yếu</div>
                <small class="text-secondary">< 65 điểm</small>
            </div>
        </div>

        <div class="chart-container">
            <canvas id="scoreChart"></canvas>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Two Columns Layout -->
<div class="grid grid-cols-2 gap-6">
    <!-- Recent Activities -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Hoạt động gần đây</h3>
            <a href="#" class="text-link">Xem tất cả</a>
        </div>
        <div class="card-body">
            <div class="activity-list">
                <?php foreach($recentActivities as $activity): ?>
                <div class="activity-item" data-type="<?php echo $activity['type']; ?>">
                    <div class="activity-icon">
                        <i data-feather="check"></i>
                    </div>
                    <div class="activity-content">
                        <div><strong><?php echo $activity['user']; ?></strong> <?php echo $activity['action']; ?></div>
                        <div class="activity-time"><?php echo $activity['time']; ?></div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Thao tác nhanh</h3>
        </div>
        <div class="card-body">
            <div class="quick-actions">
                <div class="quick-action-btn" onclick="window.location.href='index.php?request=scoreView'">
                    <i data-feather="clipboard"></i>
                    <div class="font-semibold">Bảng điểm</div>
                    <small class="text-secondary">Xem & chấm điểm</small>
                </div>

                <?php if($isAdmin): ?>
                <div class="quick-action-btn" onclick="window.location.href='index.php?request=sinhvienView'">
                    <i data-feather="users"></i>
                    <div class="font-semibold">Sinh viên</div>
                    <small class="text-secondary">Quản lý SV</small>
                </div>
                <?php endif; ?>

                <div class="quick-action-btn" onclick="window.location.href='index.php?request=vbhdView'">
                    <i data-feather="image"></i>
                    <div class="font-semibold">Hoạt động</div>
                    <small class="text-secondary">Xem hoạt động</small>
                </div>

                <div class="quick-action-btn" onclick="window.location.href='index.php?request=profile'">
                    <i data-feather="user"></i>
                    <div class="font-semibold">Hồ sơ</div>
                    <small class="text-secondary">Thông tin cá nhân</small>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js for Score Distribution Chart -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
<?php if($isAdmin && $scoreCount > 0): ?>
// Score Distribution Chart
const ctx = document.getElementById('scoreChart');
if(ctx) {
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Xuất sắc (≥90)', 'Tốt (80-89)', 'Khá (65-79)', 'Yếu (<65)'],
            datasets: [{
                data: [<?php echo $excellent; ?>, <?php echo $good; ?>, <?php echo $fair; ?>, <?php echo $poor; ?>],
                backgroundColor: [
                    'rgba(76, 175, 80, 0.8)',
                    'rgba(33, 150, 243, 0.8)',
                    'rgba(255, 152, 0, 0.8)',
                    'rgba(244, 67, 54, 0.8)'
                ],
                borderColor: [
                    '#4caf50',
                    '#2196f3',
                    '#ff9800',
                    '#f44336'
                ],
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        padding: 20,
                        font: {
                            size: 13,
                            family: 'Inter'
                        }
                    }
                },
                tooltip: {
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    padding: 12,
                    titleFont: {
                        size: 14,
                        family: 'Inter'
                    },
                    bodyFont: {
                        size: 13,
                        family: 'Inter'
                    }
                }
            }
        }
    });
}
<?php endif; ?>

// Initialize Feather Icons
feather.replace();

// Animate stats on scroll
const observerOptions = {
    threshold: 0.5,
    rootMargin: '0px 0px -100px 0px'
};

const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.style.opacity = '1';
            entry.target.style.transform = 'translateY(0)';
        }
    });
}, observerOptions);

document.querySelectorAll('.card-stat, .chart-card, .activity-item').forEach(el => {
    el.style.opacity = '0';
    el.style.transform = 'translateY(20px)';
    el.style.transition = 'all 0.5s ease';
    observer.observe(el);
});
</script>
