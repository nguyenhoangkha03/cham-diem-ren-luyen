<?php 
    if(!isset($_SESSION['ADMIN']) && !isset($_SESSION['BCH'])){
        echo '<script>window.location.href = "index.php";</script>';
        exit;
    }
    
    require './database/bangdiemCls.php';
    $list_lop = $lop->LopGetAll();
    $bangdiem = new Bangdiem();
    $getAllNHHK = $bangdiem->BangdiemAllNHHK();
    
    // Get current period for auto-selection
    $currentPeriod = $bangdiem->BangdiemGetbyCheckNew();
?>

<style>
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
}

.breadcrumb a:hover {
    text-decoration: underline;
}

.breadcrumb-separator {
    color: var(--text-secondary);
}

.stats-row {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: var(--space-4);
    margin-bottom: var(--space-6);
}

.stat-box {
    background: var(--bg-surface);
    padding: var(--space-4);
    border-radius: var(--radius-lg);
    border: 1px solid var(--border-color);
    display: flex;
    align-items: center;
    gap: var(--space-3);
}

.stat-icon {
    width: 48px;
    height: 48px;
    border-radius: var(--radius-md);
    display: flex;
    align-items: center;
    justify-content: center;
    background: var(--primary-50);
    color: var(--primary-500);
}

.stat-content {
    flex: 1;
}

.stat-label {
    font-size: var(--text-sm);
    color: var(--text-secondary);
    margin-bottom: var(--space-1);
}

.stat-value {
    font-size: var(--text-2xl);
    font-weight: var(--font-bold);
    color: var(--text-primary);
}

.filter-bar {
    background: var(--neutral-50);
    padding: var(--space-4);
    border-radius: var(--radius-lg);
    margin-bottom: var(--space-6);
    display: flex;
    gap: var(--space-4);
    align-items: flex-end;
}

.progress-bar {
    width: 100%;
    height: 8px;
    background: var(--neutral-200);
    border-radius: var(--radius-full);
    overflow: hidden;
}

.progress-fill {
    height: 100%;
    background: linear-gradient(90deg, var(--success-500), var(--success-400));
    transition: width 0.3s ease;
}

.alert {
    padding: var(--space-4);
    border-radius: var(--radius-lg);
    display: flex;
    align-items: flex-start;
    gap: var(--space-3);
    border-left: 4px solid;
}

.alert i {
    flex-shrink: 0;
    margin-top: 2px;
}

.alert-info {
    background: var(--info-50);
    border-left-color: var(--info-500);
    color: var(--info-900);
}

.alert-info i {
    color: var(--info-500);
}
</style>

<!-- Breadcrumb -->
<div class="breadcrumb">
    <a href="index.php?request=scoreView">
        <i data-feather="clipboard"></i>
        Bảng điểm
    </a>
    <span class="breadcrumb-separator">/</span>
    <span>Quản lý điểm lớp</span>
</div>

<!-- Page Header -->
<div class="page-header">
    <div class="page-header-left">
        <h1 class="page-title">Quản lý điểm theo lớp</h1>
        <p class="page-description">Xem và chấm điểm rèn luyện theo từng lớp</p>
    </div>
    <div class="page-header-right">
        <button class="btn btn-outline" onclick="window.location.href='index.php?request=scoreView'">
            <i data-feather="arrow-left"></i>
            <span>Trở về bảng điểm</span>
        </button>
    </div>
</div>

<!-- Stats -->
<div class="stats-row">
    <div class="stat-box">
        <div class="stat-icon">
            <i data-feather="layers"></i>
        </div>
        <div class="stat-content">
            <div class="stat-label">Tổng số lớp</div>
            <div class="stat-value"><?php echo count($list_lop); ?></div>
        </div>
    </div>

    <div class="stat-box">
        <div class="stat-icon" style="background: var(--success-50); color: var(--success-500);">
            <i data-feather="users"></i>
        </div>
        <div class="stat-content">
            <div class="stat-label">Tổng sinh viên</div>
            <div class="stat-value">
                <?php
                $totalSV = 0;
                foreach($list_lop as $l) {
                    $totalSV += count($sinhvien->SinhVienGetByIdLop($l->ID_LOP));
                }
                echo $totalSV;
                ?>
            </div>
        </div>
    </div>

    <div class="stat-box">
        <div class="stat-icon" style="background: var(--info-50); color: var(--info-500);">
            <i data-feather="calendar"></i>
        </div>
        <div class="stat-content">
            <div class="stat-label">Học kỳ đã chấm</div>
            <div class="stat-value"><?php echo count($getAllNHHK); ?></div>
        </div>
    </div>
</div>

<!-- Important Notice -->
<?php if(count($getAllNHHK) > 0): ?>
<div class="alert alert-info" style="margin-bottom: var(--space-4);">
    <i data-feather="info"></i>
    <div>
        <strong>Lưu ý:</strong> Vui lòng chọn học kỳ cần chấm điểm trước khi bấm nút "Chấm điểm" cho lớp.
        <?php if($currentPeriod != null): ?>
            <br><strong>Đợt chấm hiện tại:</strong> HK<?php echo $currentPeriod->HOCKY; ?> - <?php echo $currentPeriod->NAMHOC; ?> (Đã tự động chọn)
        <?php endif; ?>
    </div>
</div>
<?php endif; ?>

<!-- Filter Bar -->
<div class="filter-bar">
    <div class="form-group" style="margin-bottom: 0; min-width: 250px;">
        <label class="form-label">Chọn học kỳ <span style="color: var(--error-500);">*</span></label>
        <select class="form-select select-NHHK" id="selectNHHK" onchange="filterByNHHK()">
            <option value="default">-- Chọn học kỳ --</option>
            <?php foreach($getAllNHHK as $nhhk): 
                $selected = '';
                if($currentPeriod != null && $currentPeriod->HOCKY == $nhhk->HOCKY && $currentPeriod->NAMHOC == $nhhk->NAMHOC) {
                    $selected = 'selected';
                }
            ?>
                <option value="<?php echo $nhhk->HOCKY . ' ' . $nhhk->NAMHOC; ?>" <?php echo $selected; ?>>
                    HK<?php echo $nhhk->HOCKY; ?> - <?php echo $nhhk->NAMHOC; ?><?php echo $selected ? ' (Đang mở)' : ''; ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="form-group" style="margin-bottom: 0; flex: 1;">
        <label class="form-label">Tìm kiếm lớp</label>
        <input type="text" class="form-control" id="searchLop" placeholder="Tên lớp, khóa học..." onkeyup="searchLop()">
    </div>
</div>

<!-- Classes Table -->
<div class="table-container">
    <div class="table-header">
        <div class="table-header-left">
            <h3>Danh sách lớp</h3>
            <span class="badge badge-info"><?php echo count($list_lop); ?> lớp</span>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table" id="lopTable">
            <thead>
                <tr>
                    <th>STT</th>
                    <th>Tên lớp</th>
                    <th>Khóa học</th>
                    <th class="text-center">Số sinh viên</th>
                    <th class="text-center">Tiến độ</th>
                    <th class="text-right">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $stt = 1;
                foreach($list_lop as $l):
                    $getsvbylop = $sinhvien->SinhVienGetByIdLop($l->ID_LOP);
                    $countSV = count($getsvbylop);
                    
                    // Calculate completion rate
                    $completedCount = 0;
                    foreach($getsvbylop as $sv) {
                        $score = $bangdiem->BangdiemGetbyIdSV($sv->ID_SV);
                        if($score && count($score) > 0) {
                            $completedCount++;
                        }
                    }
                    $completionRate = $countSV > 0 ? round(($completedCount / $countSV) * 100) : 0;
                ?>
                <tr>
                    <td><?php echo $stt++; ?></td>
                    <td>
                        <strong><?php echo $l->TENLOP; ?></strong>
                    </td>
                    <td>
                        <span class="badge badge-primary"><?php echo $l->KHOAHOC; ?></span>
                    </td>
                    <td class="text-center">
                        <span class="badge badge-info"><?php echo $countSV; ?> SV</span>
                    </td>
                    <td>
                        <div style="display: flex; align-items: center; gap: var(--space-2);">
                            <div class="progress-bar" style="flex: 1;">
                                <div class="progress-fill" style="width: <?php echo $completionRate; ?>%"></div>
                            </div>
                            <span class="text-sm text-secondary"><?php echo $completionRate; ?>%</span>
                        </div>
                    </td>
                    <td class="text-right">
                        <div class="table-actions">
                            <button class="btn btn-sm btn-primary list-student-score" 
                                    value="<?php echo $l->ID_LOP . ' default'; ?>"
                                    title="Chấm điểm cho lớp">
                                <i data-feather="edit"></i>
                                <span>Chấm điểm</span>
                            </button>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
// Filter by NHHK
function filterByNHHK() {
    const select = document.getElementById('selectNHHK');
    const value = select.value;
    
    if(value === 'default') {
        // Show all
        return;
    }
    
    // Filter logic will be implemented when selecting
    // For now, just reload with query parameter
}

// Search lop
function searchLop() {
    const input = document.getElementById('searchLop');
    const filter = input.value.toLowerCase();
    const table = document.getElementById('lopTable');
    const rows = table.getElementsByTagName('tbody')[0].getElementsByTagName('tr');

    for (let i = 0; i < rows.length; i++) {
        const tenLop = rows[i].cells[1].textContent.toLowerCase();
        const khoaHoc = rows[i].cells[2].textContent.toLowerCase();
        
        if (tenLop.includes(filter) || khoaHoc.includes(filter)) {
            rows[i].style.display = '';
        } else {
            rows[i].style.display = 'none';
        }
    }
}

// Handle list student score click
document.querySelectorAll('.list-student-score').forEach(btn => {
    btn.addEventListener('click', function() {
        const value = this.getAttribute('value');
        const parts = value.split(' ');
        const idLop = parts[0];
        const nhhk = document.getElementById('selectNHHK').value;
        
        if(nhhk === 'default') {
            App.showToast('Vui lòng chọn học kỳ cần chấm điểm ở dropdown phía trên', 'warning');
            // Highlight the select box
            const selectBox = document.getElementById('selectNHHK');
            selectBox.style.borderColor = 'var(--error-500)';
            selectBox.focus();
            setTimeout(() => {
                selectBox.style.borderColor = '';
            }, 2000);
            return;
        }
        
        const nhhkParts = nhhk.split(' ');
        const hocky = nhhkParts[0];
        const namhoc = nhhkParts[1];
        
        window.location.href = `index.php?request=managerScoreSV&idlop=${idLop}&hocky=${hocky}&namhoc=${namhoc}`;
    });
});

// Initialize Feather Icons
feather.replace();
</script>
