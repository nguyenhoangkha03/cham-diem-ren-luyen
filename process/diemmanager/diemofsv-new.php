<?php 
    if(!isset($_SESSION['ADMIN']) && !isset($_SESSION['BCH'])){
        echo '<script>window.location.href = "index.php";</script>';
        exit;
    }
    
    require './database/bangdiemCls.php';
    $bangdiem = new Bangdiem();

    $idsv = $_GET['idsv'];
    $hocky = $_GET['hocky'];
    $namhoc = $_GET['namhoc'];
    $getsv = $sinhvien->SinhVienGetById($idsv);
    $getlop = $lop->LopGetbyId($getsv->ID_LOP);
    $getAllBD = $bangdiem->BangdiemGetbyIdSV($idsv);
    $count = 0;
    
    // Calculate statistics
    $totalScores = count($getAllBD);
    $completedScores = 0;
    $avgScore = 0;
    $highestScore = 0;
    
    foreach($getAllBD as $bd) {
        if($bd->TONGDIEMKHOA != null && $bd->TONGDIEMKHOA > 0) {
            $completedScores++;
            $avgScore += $bd->TONGDIEMKHOA;
            if($bd->TONGDIEMKHOA > $highestScore) {
                $highestScore = $bd->TONGDIEMKHOA;
            }
        }
    }
    
    $avgScore = $completedScores > 0 ? round($avgScore / $completedScores, 1) : 0;
    
    // Get score classification
    function getScoreClass($score) {
        if($score >= 90) return 'excellent';
        if($score >= 80) return 'good';
        if($score >= 65) return 'fair';
        return 'poor';
    }
    
    function getScoreBadge($score) {
        if($score >= 90) return 'Xuất sắc';
        if($score >= 80) return 'Tốt';
        if($score >= 65) return 'Khá';
        if($score >= 50) return 'Trung bình';
        return 'Yếu';
    }
?>

<style>
/* Breadcrumb */
.breadcrumb {
    display: flex;
    align-items: center;
    gap: var(--space-2);
    margin-bottom: var(--space-6);
    font-size: var(--text-sm);
}

.breadcrumb a {
    color: var(--primary-500);
    text-decoration: none;
    display: flex;
    align-items: center;
    gap: var(--space-2);
}

.breadcrumb a:hover {
    text-decoration: underline;
}

.breadcrumb-separator {
    color: var(--text-secondary);
}

/* Student Info Card */
.student-info-card {
    background: linear-gradient(135deg, rgba(25, 118, 210, 0.08) 0%, rgba(66, 165, 245, 0.04) 100%);
    padding: var(--space-6);
    border-radius: var(--radius-xl);
    margin-bottom: var(--space-6);
    border: 1px solid rgba(25, 118, 210, 0.15);
}

.student-info-content {
    display: flex;
    align-items: center;
    gap: var(--space-6);
}

.student-avatar-large {
    width: 120px;
    height: 120px;
    border-radius: var(--radius-xl);
    object-fit: cover;
    border: 4px solid white;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

.student-details h2 {
    font-size: var(--text-2xl);
    font-weight: var(--font-bold);
    color: var(--text-primary);
    margin-bottom: var(--space-2);
}

.student-meta {
    display: flex;
    gap: var(--space-4);
    align-items: center;
    flex-wrap: wrap;
    margin-top: var(--space-3);
}

.meta-badge {
    display: inline-flex;
    align-items: center;
    gap: var(--space-2);
    padding: var(--space-2) var(--space-3);
    background: white;
    border-radius: var(--radius-md);
    font-size: var(--text-sm);
    color: var(--text-secondary);
    border: 1px solid var(--border-color);
}

.meta-badge i {
    color: var(--primary-500);
}

/* Stats Grid */
.stats-grid-4 {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: var(--space-4);
    margin-bottom: var(--space-6);
}

.stat-card {
    background: var(--bg-surface);
    padding: var(--space-5);
    border-radius: var(--radius-lg);
    border: 1px solid var(--border-color);
    text-align: center;
    transition: all 0.3s ease;
}

.stat-card:hover {
    transform: translateY(-4px);
    box-shadow: var(--shadow-lg);
}

.stat-icon-circle {
    width: 56px;
    height: 56px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto var(--space-3);
}

.stat-icon-circle.primary { background: var(--primary-100); color: var(--primary-600); }
.stat-icon-circle.success { background: var(--success-100); color: var(--success-600); }
.stat-icon-circle.warning { background: var(--warning-100); color: var(--warning-600); }
.stat-icon-circle.info { background: var(--info-100); color: var(--info-600); }

.stat-value-large {
    font-size: var(--text-4xl);
    font-weight: var(--font-extrabold);
    color: var(--text-primary);
    margin-bottom: var(--space-1);
}

.stat-label-large {
    font-size: var(--text-sm);
    color: var(--text-secondary);
    font-weight: var(--font-medium);
}

/* Score Table Specific */
.score-cell {
    font-weight: var(--font-semibold);
    font-size: var(--text-lg);
}

.score-cell.excellent { color: var(--success-600); }
.score-cell.good { color: var(--info-600); }
.score-cell.fair { color: var(--warning-600); }
.score-cell.poor { color: var(--error-600); }

.score-badge {
    display: inline-block;
    padding: var(--space-1) var(--space-3);
    border-radius: var(--radius-full);
    font-size: var(--text-xs);
    font-weight: var(--font-semibold);
}

.score-badge.excellent { background: var(--success-100); color: var(--success-700); }
.score-badge.good { background: var(--info-100); color: var(--info-700); }
.score-badge.fair { background: var(--warning-100); color: var(--warning-700); }
.score-badge.poor { background: var(--error-100); color: var(--error-700); }

.semester-badge {
    display: inline-flex;
    align-items: center;
    gap: var(--space-2);
    padding: var(--space-2) var(--space-3);
    background: var(--primary-50);
    color: var(--primary-700);
    border-radius: var(--radius-md);
    font-weight: var(--font-semibold);
}

/* Empty State */
.empty-state-scores {
    text-align: center;
    padding: var(--space-16) var(--space-6);
    background: var(--neutral-50);
    border-radius: var(--radius-xl);
    border: 2px dashed var(--border-color);
}

.empty-icon-large {
    width: 120px;
    height: 120px;
    color: var(--text-disabled);
    margin: 0 auto var(--space-6);
}

.empty-state-scores h3 {
    font-size: var(--text-2xl);
    font-weight: var(--font-bold);
    color: var(--text-primary);
    margin-bottom: var(--space-3);
}

.empty-state-scores p {
    font-size: var(--text-base);
    color: var(--text-secondary);
    max-width: 500px;
    margin: 0 auto var(--space-6);
}

/* Action Buttons in Table */
.table-action-group {
    display: flex;
    gap: var(--space-2);
    justify-content: flex-end;
}

/* Responsive */
@media (max-width: 768px) {
    .student-info-content {
        flex-direction: column;
        text-align: center;
    }
    
    .stats-grid-4 {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .student-meta {
        justify-content: center;
    }
    
    .table-action-group {
        flex-direction: column;
    }
}
</style>

<!-- Breadcrumb -->
<div class="breadcrumb">
    <a href="index.php?request=scoreView">
        <i data-feather="clipboard"></i>
        Bảng điểm
    </a>
    <span class="breadcrumb-separator">/</span>
    <a href="index.php?request=managerScoreLop">
        <i data-feather="layers"></i>
        Quản lý điểm lớp
    </a>
    <span class="breadcrumb-separator">/</span>
    <a href="index.php?request=managerScoreSV&idlop=<?php echo $getsv->ID_LOP; ?>&hocky=<?php echo $hocky; ?>&namhoc=<?php echo $namhoc; ?>">
        <i data-feather="users"></i>
        <?php echo $getlop->TENLOP; ?>
    </a>
    <span class="breadcrumb-separator">/</span>
    <span><?php echo $getsv->HOTEN; ?></span>
</div>

<!-- Page Header -->
<div class="page-header">
    <div class="page-header-left">
        <h1 class="page-title">Lịch sử điểm rèn luyện</h1>
        <p class="page-description">Xem tất cả bảng điểm của sinh viên qua các học kỳ</p>
    </div>
    <div class="page-header-right">
        <button class="btn btn-outline" onclick="window.location.href='index.php?request=managerScoreSV&idlop=<?php echo $getsv->ID_LOP; ?>&hocky=<?php echo $hocky; ?>&namhoc=<?php echo $namhoc; ?>'">
            <i data-feather="arrow-left"></i>
            <span>Quay lại</span>
        </button>
        <button class="btn btn-success" onclick="exportScores()">
            <i data-feather="download"></i>
            <span>Xuất PDF</span>
        </button>
    </div>
</div>

<!-- Student Info Card -->
<div class="student-info-card">
    <div class="student-info-content">
        <img src="data:image/png;base64,<?php echo $getsv->HINHANH; ?>" 
             alt="<?php echo $getsv->HOTEN; ?>" 
             class="student-avatar-large">
        <div class="student-details">
            <h2><?php echo $getsv->HOTEN; ?></h2>
            <div class="student-meta">
                <div class="meta-badge">
                    <i data-feather="hash"></i>
                    <span>MSSV: <strong><?php echo $getsv->MASOSV; ?></strong></span>
                </div>
                <div class="meta-badge">
                    <i data-feather="book"></i>
                    <span>Lớp: <strong><?php echo $getlop->TENLOP; ?></strong></span>
                </div>
                <div class="meta-badge">
                    <i data-feather="calendar"></i>
                    <span>Khóa: <strong><?php echo $getlop->KHOAHOC; ?></strong></span>
                </div>
                <?php if($getsv->GIOITINH == 1): ?>
                <div class="meta-badge">
                    <i data-feather="user"></i>
                    <span>Nam</span>
                </div>
                <?php else: ?>
                <div class="meta-badge">
                    <i data-feather="user"></i>
                    <span>Nữ</span>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Statistics -->
<div class="stats-grid-4">
    <div class="stat-card">
        <div class="stat-icon-circle primary">
            <i data-feather="file-text"></i>
        </div>
        <div class="stat-value-large"><?php echo $totalScores; ?></div>
        <div class="stat-label-large">Tổng bảng điểm</div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon-circle success">
            <i data-feather="check-circle"></i>
        </div>
        <div class="stat-value-large"><?php echo $completedScores; ?></div>
        <div class="stat-label-large">Đã hoàn thành</div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon-circle warning">
            <i data-feather="bar-chart-2"></i>
        </div>
        <div class="stat-value-large"><?php echo $avgScore; ?></div>
        <div class="stat-label-large">Điểm trung bình</div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon-circle info">
            <i data-feather="trending-up"></i>
        </div>
        <div class="stat-value-large"><?php echo $highestScore; ?></div>
        <div class="stat-label-large">Điểm cao nhất</div>
    </div>
</div>

<!-- Scores Table -->
<?php if($totalScores > 0): ?>
<div class="table-container">
    <div class="table-header">
        <div class="table-header-left">
            <h3>Danh sách bảng điểm</h3>
            <span class="badge badge-info"><?php echo $totalScores; ?> học kỳ</span>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th width="50">STT</th>
                    <th width="150">Học kỳ</th>
                    <th width="150">Năm học</th>
                    <th width="120" class="text-center">Điểm SV</th>
                    <th width="120" class="text-center">Điểm lớp</th>
                    <th width="120" class="text-center">Điểm khoa</th>
                    <th width="150" class="text-center">Xếp loại</th>
                    <th width="200" class="text-right">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($getAllBD as $bd): 
                    $finalScore = $bd->TONGDIEMKHOA ?? 0;
                    $scoreClass = getScoreClass($finalScore);
                    $scoreBadge = getScoreBadge($finalScore);
                ?>
                <tr>
                    <td><?php echo ++$count; ?></td>
                    <td>
                        <div class="semester-badge">
                            <i data-feather="book-open"></i>
                            <span>Học kỳ <?php echo $bd->HOCKY; ?></span>
                        </div>
                    </td>
                    <td>
                        <strong><?php echo $bd->NAMHOC; ?></strong>
                    </td>
                    <td class="text-center">
                        <?php if($bd->TONGDIEMSV != null && $bd->TONGDIEMSV > 0): ?>
                            <span class="score-cell"><?php echo $bd->TONGDIEMSV; ?></span>
                        <?php else: ?>
                            <span class="text-secondary">--</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-center">
                        <?php if($bd->TONGDIEMLOP != null && $bd->TONGDIEMLOP > 0): ?>
                            <span class="score-cell"><?php echo $bd->TONGDIEMLOP; ?></span>
                        <?php else: ?>
                            <span class="text-secondary">--</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-center">
                        <?php if($finalScore > 0): ?>
                            <span class="score-cell <?php echo $scoreClass; ?>"><?php echo $finalScore; ?></span>
                        <?php else: ?>
                            <span class="text-secondary">--</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-center">
                        <?php if($finalScore > 0): ?>
                            <span class="score-badge <?php echo $scoreClass; ?>"><?php echo $scoreBadge; ?></span>
                        <?php else: ?>
                            <span class="badge badge-secondary">Chưa hoàn thành</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-right">
                        <div class="table-action-group">
                            <button class="btn btn-sm btn-primary watch-title" data-idbd="<?php echo $bd->ID_BD; ?>" title="Xem chi tiết">
                                <i data-feather="eye"></i>
                                <span>Xem chi tiết</span>
                            </button>
                            <?php if(isset($_SESSION['ADMIN'])): ?>
                            <button class="btn btn-sm btn-error delete-score" data-idbd="<?php echo $bd->ID_BD; ?>" title="Xóa bảng điểm">
                                <i data-feather="trash-2"></i>
                            </button>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php else: ?>
<div class="empty-state-scores">
    <i data-feather="inbox" class="empty-icon-large"></i>
    <h3>Chưa có bảng điểm nào</h3>
    <p>Sinh viên này chưa có bảng điểm rèn luyện trong hệ thống. Bảng điểm sẽ được tạo tự động khi có đợt chấm mới.</p>
    <button class="btn btn-primary" onclick="window.location.href='index.php?request=managerScoreSV&idlop=<?php echo $getsv->ID_LOP; ?>&hocky=<?php echo $hocky; ?>&namhoc=<?php echo $namhoc; ?>'">
        <i data-feather="arrow-left"></i>
        <span>Quay lại danh sách</span>
    </button>
</div>
<?php endif; ?>

<script>
// View score detail
document.querySelectorAll('.watch-title').forEach(btn => {
    btn.addEventListener('click', function() {
        const idbd = this.getAttribute('data-idbd');
        window.location.href = `index.php?request=scoreWatch&idbd=${idbd}`;
    });
});

// Delete score
document.querySelectorAll('.delete-score').forEach(btn => {
    btn.addEventListener('click', function() {
        const idbd = this.getAttribute('data-idbd');
        if(confirm('Bạn có chắc chắn muốn xóa bảng điểm này? Hành động này không thể hoàn tác!')) {
            window.location.href = `./process/bangdiem/bangdiemAct.php?reqact=delete&idbd=${idbd}`;
        }
    });
});

// Export scores
function exportScores() {
    App.showToast('Tính năng xuất PDF đang được phát triển', 'info');
}

// Initialize Feather Icons
feather.replace();
</script>
