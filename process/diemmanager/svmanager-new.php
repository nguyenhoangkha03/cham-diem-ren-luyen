<?php 
    if(!isset($_SESSION['ADMIN']) && !isset($_SESSION['BCH'])){
        echo '<script>window.location.href = "index.php";</script>';
        exit;
    }
    
    $idlop = $_GET['idlop'];
    $hocky = $_GET['hocky'];
    $namhoc = $_GET['namhoc'];
    
    require './database/bangdiemCls.php';
    $bangdiem = new Bangdiem();
    $list_sinhvien = $sinhvien->SinhVienGetByIdLop($idlop);
    $getlop = $lop->LopGetbyId($idlop);
    $count = 0;
    
    // Calculate statistics
    $totalSV = count($list_sinhvien);
    $completedSV = 0;
    $pendingSV = 0;
    $notStartedSV = 0;
    
    foreach($list_sinhvien as $sv) {
        $getcheck = $bangdiem->BangdiemGetbyIdSVAndNHAndHK($sv->ID_SV, $namhoc, $hocky);
        if($getcheck != null) {
            if($getcheck->TONGDIEMKHOA != null && $getcheck->TONGDIEMKHOA != 0) {
                $completedSV++;
            } else if($getcheck->TONGDIEMSV != null) {
                $pendingSV++;
            } else {
                $notStartedSV++;
            }
        } else {
            $notStartedSV++;
        }
    }
    
    $completionRate = $totalSV > 0 ? round(($completedSV / $totalSV) * 100) : 0;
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

.page-info-bar {
    background: linear-gradient(135deg, rgba(25, 118, 210, 0.05) 0%, rgba(66, 165, 245, 0.02) 100%);
    padding: var(--space-6);
    border-radius: var(--radius-xl);
    margin-bottom: var(--space-6);
    border: 1px solid rgba(25, 118, 210, 0.1);
}

.page-info-content {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: var(--space-4);
}

.page-info-left h2 {
    font-size: var(--text-2xl);
    font-weight: var(--font-bold);
    color: var(--text-primary);
    margin-bottom: var(--space-2);
}

.page-info-meta {
    display: flex;
    gap: var(--space-4);
    align-items: center;
    flex-wrap: wrap;
}

.meta-item {
    display: flex;
    align-items: center;
    gap: var(--space-2);
    font-size: var(--text-sm);
    color: var(--text-secondary);
}

.meta-item i {
    color: var(--primary-500);
}

.stats-compact {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: var(--space-3);
    margin-bottom: var(--space-6);
}

.stat-compact {
    background: var(--bg-surface);
    padding: var(--space-4);
    border-radius: var(--radius-lg);
    border: 1px solid var(--border-color);
    text-align: center;
}

.stat-compact-value {
    font-size: var(--text-3xl);
    font-weight: var(--font-bold);
    color: var(--text-primary);
    margin-bottom: var(--space-1);
}

.stat-compact-label {
    font-size: var(--text-sm);
    color: var(--text-secondary);
}

.stat-compact.success .stat-compact-value { color: var(--success-500); }
.stat-compact.warning .stat-compact-value { color: var(--warning-500); }
.stat-compact.error .stat-compact-value { color: var(--error-500); }
.stat-compact.info .stat-compact-value { color: var(--info-500); }

.progress-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: var(--space-2);
    font-size: var(--text-sm);
}

.progress-bar-lg {
    width: 100%;
    height: 12px;
    background: var(--neutral-200);
    border-radius: var(--radius-full);
    overflow: hidden;
    margin-bottom: var(--space-6);
}

.progress-fill-lg {
    height: 100%;
    background: linear-gradient(90deg, var(--success-500), var(--success-400));
    transition: width 0.5s ease;
    display: flex;
    align-items: center;
    justify-content: flex-end;
    padding-right: 8px;
    color: white;
    font-size: var(--text-xs);
    font-weight: var(--font-semibold);
}

.student-avatar {
    width: 60px;
    height: 60px;
    border-radius: var(--radius-md);
    object-fit: cover;
    border: 2px solid var(--border-color);
}

.student-name {
    font-weight: var(--font-semibold);
    color: var(--text-primary);
    margin-bottom: var(--space-1);
}

.student-mssv {
    font-size: var(--text-sm);
    color: var(--text-secondary);
}

.score-display {
    font-size: var(--text-xl);
    font-weight: var(--font-bold);
}

.score-display.completed {
    color: var(--success-600);
}

.score-display.pending {
    color: var(--warning-600);
}

.status-btn {
    padding: var(--space-2) var(--space-4);
    border-radius: var(--radius-md);
    font-size: var(--text-sm);
    font-weight: var(--font-medium);
    border: none;
    cursor: pointer;
    transition: all 0.2s ease;
    display: inline-flex;
    align-items: center;
    gap: var(--space-2);
}

.status-btn.completed {
    background: var(--success-100);
    color: var(--success-700);
}

.status-btn.pending {
    background: var(--warning-100);
    color: var(--warning-700);
}

.status-btn.pending:hover {
    background: var(--warning-200);
    transform: translateY(-1px);
}

.status-btn.not-started {
    background: var(--error-100);
    color: var(--error-700);
    cursor: not-allowed;
}

.table-actions-group {
    display: flex;
    gap: var(--space-2);
}

/* Empty State */
.empty-state {
    text-align: center;
    padding: var(--space-12) var(--space-6);
    background: var(--bg-surface);
    border-radius: var(--radius-xl);
    border: 2px dashed var(--border-color);
}

.empty-icon {
    width: 80px;
    height: 80px;
    color: var(--text-disabled);
    margin: 0 auto var(--space-4);
}

.empty-state h3 {
    font-size: var(--text-xl);
    font-weight: var(--font-semibold);
    color: var(--text-primary);
    margin-bottom: var(--space-2);
}

.empty-state p {
    color: var(--text-secondary);
    margin-bottom: var(--space-6);
}

@media (max-width: 768px) {
    .page-info-content {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .stats-compact {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .table-actions-group {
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
    <span><?php echo $getlop->TENLOP; ?></span>
</div>

<!-- Page Header -->
<div class="page-header">
    <div class="page-header-left">
        <h1 class="page-title">Chấm điểm sinh viên</h1>
        <p class="page-description">Lớp <?php echo $getlop->TENLOP; ?> - HK<?php echo $hocky; ?> (<?php echo $namhoc; ?>)</p>
    </div>
    <div class="page-header-right">
        <button class="btn btn-outline" onclick="window.location.href='index.php?request=managerScoreLop'">
            <i data-feather="arrow-left"></i>
            <span>Quay lại</span>
        </button>
        <button class="btn btn-success print-score" data-value="<?php echo $idlop . ' ' . $hocky . ' ' . $namhoc; ?>">
            <i data-feather="printer"></i>
            <span>In bảng điểm</span>
        </button>
    </div>
</div>

<!-- Statistics -->
<div class="stats-compact">
    <div class="stat-compact info">
        <div class="stat-compact-value"><?php echo $totalSV; ?></div>
        <div class="stat-compact-label">Tổng sinh viên</div>
    </div>
    <div class="stat-compact success">
        <div class="stat-compact-value"><?php echo $completedSV; ?></div>
        <div class="stat-compact-label">Đã hoàn thành</div>
    </div>
    <div class="stat-compact warning">
        <div class="stat-compact-value"><?php echo $pendingSV; ?></div>
        <div class="stat-compact-label">Đang chấm</div>
    </div>
    <div class="stat-compact error">
        <div class="stat-compact-value"><?php echo $notStartedSV; ?></div>
        <div class="stat-compact-label">Chưa bắt đầu</div>
    </div>
</div>

<!-- Progress -->
<div class="progress-header">
    <span><strong>Tiến độ hoàn thành:</strong></span>
    <span><strong><?php echo $completionRate; ?>%</strong> (<?php echo $completedSV; ?>/<?php echo $totalSV; ?>)</span>
</div>
<div class="progress-bar-lg">
    <div class="progress-fill-lg" style="width: <?php echo $completionRate; ?>%">
        <?php if($completionRate > 10): ?>
            <?php echo $completionRate; ?>%
        <?php endif; ?>
    </div>
</div>

<!-- Students Table -->
<?php if($totalSV > 0): ?>
<div class="table-container">
    <div class="table-header">
        <div class="table-header-left">
            <h3>Danh sách sinh viên</h3>
            <span class="badge badge-info"><?php echo $totalSV; ?> sinh viên</span>
        </div>
        <div class="table-header-right">
            <div class="form-group" style="margin-bottom: 0;">
                <input type="text" class="form-control" id="searchStudent" placeholder="Tìm theo tên, MSSV..." onkeyup="searchStudent()">
            </div>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table" id="studentTable">
            <thead>
                <tr>
                    <th width="50">STT</th>
                    <th width="100">MSSV</th>
                    <th>Họ tên</th>
                    <th width="120">Ngày sinh</th>
                    <th width="80" class="text-center">Giới tính</th>
                    <th width="100" class="text-center">Ảnh</th>
                    <th width="100" class="text-center">Điểm</th>
                    <th width="180" class="text-center">Trạng thái</th>
                    <th width="200" class="text-right">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                foreach($list_sinhvien as $sv):
                    $getcheck = $bangdiem->BangdiemGetbyIdSVAndNHAndHK($sv->ID_SV, $namhoc, $hocky);
                    
                    // Determine status
                    $status = 'not-started';
                    $statusText = 'Chưa chấm';
                    $canMark = false;
                    $score = null;
                    
                    if($getcheck != null) {
                        if($getcheck->TONGDIEMKHOA != null && $getcheck->TONGDIEMKHOA != 0) {
                            $status = 'completed';
                            $statusText = 'Đã hoàn thành';
                            $score = $getcheck->TONGDIEMKHOA;
                        } else if($getcheck->TONGDIEMSV != null && $getcheck->TONGDIEMLOP != null) {
                            $status = 'pending';
                            $statusText = 'Lớp đã chấm';
                            $canMark = true;
                        } else if($getcheck->TONGDIEMSV != null) {
                            $status = 'pending';
                            $statusText = 'SV đã hoàn thành';
                            $canMark = true;
                        }
                    }
                ?>
                <tr>
                    <td><?php echo ++$count; ?></td>
                    <td><strong><?php echo $sv->MASOSV; ?></strong></td>
                    <td>
                        <div class="student-name"><?php echo $sv->HOTEN; ?></div>
                    </td>
                    <td><?php echo date('d/m/Y', strtotime($sv->NGAYSINH)); ?></td>
                    <td class="text-center">
                        <?php if($sv->GIOITINH == 1): ?>
                            <span class="badge badge-info">Nam</span>
                        <?php else: ?>
                            <span class="badge badge-error">Nữ</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-center">
                        <img src="data:image/png;base64,<?php echo $sv->HINHANH; ?>" 
                             alt="<?php echo $sv->HOTEN; ?>" 
                             class="student-avatar">
                    </td>
                    <td class="text-center">
                        <?php if($score !== null): ?>
                            <span class="score-display completed"><?php echo $score; ?></span>
                        <?php else: ?>
                            <span class="text-secondary">--</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-center">
                        <?php if($status == 'completed'): ?>
                            <button class="status-btn completed" onclick="alert('Sinh viên đã được chấm điểm hoàn tất!')">
                                <i data-feather="check-circle"></i>
                                <?php echo $statusText; ?>
                            </button>
                        <?php elseif($status == 'pending' && $canMark): ?>
                            <button class="status-btn pending bch-mark" 
                                    data-value="<?php echo $sv->ID_SV . ' ' . $hocky . ' ' . $namhoc; ?>">
                                <i data-feather="edit-3"></i>
                                <?php echo $statusText; ?>
                            </button>
                        <?php else: ?>
                            <button class="status-btn not-started" onclick="alert('Sinh viên chưa tự chấm điểm!')">
                                <i data-feather="alert-circle"></i>
                                <?php echo $statusText; ?>
                            </button>
                        <?php endif; ?>
                    </td>
                    <td class="text-right">
                        <div class="table-actions-group">
                            <button class="btn btn-sm btn-info btn-scoreOfSV" 
                                    data-value="<?php echo $sv->ID_SV . ' ' . $hocky . ' ' . $namhoc; ?>"
                                    title="Xem tất cả bảng điểm">
                                <i data-feather="eye"></i>
                                <span>Xem điểm</span>
                            </button>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php else: ?>
<div class="empty-state">
    <i data-feather="users" class="empty-icon"></i>
    <h3>Chưa có sinh viên trong lớp</h3>
    <p>Lớp này chưa có sinh viên nào. Vui lòng thêm sinh viên vào lớp.</p>
    <button class="btn btn-primary" onclick="window.location.href='index.php?request=sinhvienAdd&idlop=<?php echo $idlop; ?>'">
        <i data-feather="user-plus"></i>
        <span>Thêm sinh viên</span>
    </button>
</div>
<?php endif; ?>

<script>
// Search student
function searchStudent() {
    const input = document.getElementById('searchStudent');
    const filter = input.value.toLowerCase();
    const table = document.getElementById('studentTable');
    const rows = table.getElementsByTagName('tbody')[0].getElementsByTagName('tr');

    for (let i = 0; i < rows.length; i++) {
        const mssv = rows[i].cells[1].textContent.toLowerCase();
        const name = rows[i].cells[2].textContent.toLowerCase();
        
        if (mssv.includes(filter) || name.includes(filter)) {
            rows[i].style.display = '';
        } else {
            rows[i].style.display = 'none';
        }
    }
}

// Handle BCH mark click
document.querySelectorAll('.bch-mark').forEach(btn => {
    btn.addEventListener('click', function() {
        const value = this.getAttribute('data-value');
        const parts = value.split(' ');
        const idsv = parts[0];
        const hocky = parts[1];
        const namhoc = parts[2];
        
        window.location.href = `index.php?request=bchMark&idsv=${idsv}&hocky=${hocky}&namhoc=${namhoc}`;
    });
});

// Handle view score click
document.querySelectorAll('.btn-scoreOfSV').forEach(btn => {
    btn.addEventListener('click', function() {
        const value = this.getAttribute('data-value');
        const parts = value.split(' ');
        const idsv = parts[0];
        const hocky = parts[1];
        const namhoc = parts[2];
        
        window.location.href = `index.php?request=scoreOfSV&idsv=${idsv}&hocky=${hocky}&namhoc=${namhoc}`;
    });
});

// Handle print score
document.querySelector('.print-score')?.addEventListener('click', function() {
    const value = this.getAttribute('data-value');
    const parts = value.split(' ');
    const idlop = parts[0];
    const hocky = parts[1];
    const namhoc = parts[2];
    
    window.open(`process/diemmanager/diemprint.php?idlop=${idlop}&hocky=${hocky}&namhoc=${namhoc}`, '_blank');
});

// Initialize Feather Icons
feather.replace();
</script>
