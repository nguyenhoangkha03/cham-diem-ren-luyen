<?php
if (!isset($_SESSION['ADMIN']) && !isset($_SESSION['BCH']) && !isset($_SESSION['BCS']) && !isset($_SESSION['STUDENT'])) {
    echo '<script>window.location.href = "./login/index.php";</script>';
    exit;
}

require './database/bangdiemCls.php';
require './database/diemtcCls.php';
require './database/diemtcctCls.php';
$bangdiem = new Bangdiem();
$diemtc = new DiemTC();
$diemtcct = new DiemTCCT();

// Get ID_BD from URL
$idbd = isset($_GET['id']) ? $_GET['id'] : (isset($_GET['idbd']) ? $_GET['idbd'] : null);
$hocky = isset($_GET['hocky']) ? $_GET['hocky'] : null;
$namhoc = isset($_GET['namhoc']) ? $_GET['namhoc'] : null;

$getdiemofsv = null;
$getsv = null;
$getdiemtc = null;
$getdiemtcct = null;

if ($idbd != null) {
    $getdiemofsv = $bangdiem->BangdiemGetbyId($idbd);
    if ($getdiemofsv != null) {
        $getsv = $sinhvien->SinhVienGetById($getdiemofsv->ID_SV);
        $getlop = $lop->LopGetbyId($getsv->ID_LOP);
        $getdiemtc = $diemtc->DiemTCGetbyIdBD($getdiemofsv->ID_BD);
        $getdiemtcct = $diemtcct->DiemTCCTGetbyIdBD($getdiemofsv->ID_BD);
        
        if ($hocky == null) $hocky = $getdiemofsv->HOCKY;
        if ($namhoc == null) $namhoc = $getdiemofsv->NAMHOC;
    }
}

if ($getsv == null) {
    $getsv = $getsinhvien;
    $getlop = $lop->LopGetbyId($getsv->ID_LOP);
}

// Check permissions and scoring status
$canStudentScore = isset($_SESSION['STUDENT']) && $getdiemofsv != null && 
                   $getdiemofsv->OPEN == 1 && $getdiemofsv->TONGDIEMSV == null;

$canBCSScore = isset($_SESSION['BCS']) && $getdiemofsv != null && 
               $getdiemofsv->OPEN == 1 && $getdiemofsv->TONGDIEMSV != null && 
               $getdiemofsv->TONGDIEMLOP == null;

$canBCHScore = (isset($_SESSION['ADMIN']) || isset($_SESSION['BCH'])) && 
               $getdiemofsv != null && $getdiemofsv->OPEN == 1 && 
               $getdiemofsv->TONGDIEMLOP != null && $getdiemofsv->TONGDIEMKHOA == null;

// Get status message
$statusMessage = '';
$statusClass = '';
if ($getdiemofsv != null) {
    if ($getdiemofsv->TONGDIEMKHOA != null) {
        $statusMessage = 'Đã hoàn thành - Khoa đã chấm';
        $statusClass = 'success';
    } elseif ($getdiemofsv->TONGDIEMLOP != null) {
        $statusMessage = 'Lớp đã chấm - Chờ Khoa chấm';
        $statusClass = 'warning';
    } elseif ($getdiemofsv->TONGDIEMSV != null) {
        $statusMessage = 'Sinh viên đã chấm - Chờ Lớp chấm';
        $statusClass = 'info';
    } else {
        $statusMessage = 'Chờ Sinh viên tự chấm';
        $statusClass = 'error';
    }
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

/* Score header */
.score-header-card {
    background: linear-gradient(135deg, rgba(25, 118, 210, 0.08) 0%, rgba(66, 165, 245, 0.04) 100%);
    padding: var(--space-6);
    border-radius: var(--radius-xl);
    margin-bottom: var(--space-6);
    border: 1px solid rgba(25, 118, 210, 0.15);
}

.score-info-grid {
    display: grid;
    grid-template-columns: auto 1fr auto;
    gap: var(--space-6);
    align-items: center;
}

.score-avatar {
    width: 100px;
    height: 100px;
    border-radius: var(--radius-lg);
    object-fit: cover;
    border: 3px solid white;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

.score-student-info h2 {
    font-size: var(--text-2xl);
    font-weight: var(--font-bold);
    color: var(--text-primary);
    margin-bottom: var(--space-2);
}

.score-meta {
    display: flex;
    gap: var(--space-4);
    flex-wrap: wrap;
    margin-top: var(--space-3);
}

.score-meta-item {
    display: flex;
    align-items: center;
    gap: var(--space-2);
    padding: var(--space-2) var(--space-3);
    background: white;
    border-radius: var(--radius-md);
    font-size: var(--text-sm);
    border: 1px solid var(--border-color);
}

.score-meta-item i {
    color: var(--primary-500);
}

.score-status {
    display: flex;
    flex-direction: column;
    align-items: flex-end;
    gap: var(--space-2);
}

.status-badge-lg {
    padding: var(--space-3) var(--space-5);
    border-radius: var(--radius-lg);
    font-weight: var(--font-semibold);
    font-size: var(--text-base);
    display: flex;
    align-items: center;
    gap: var(--space-2);
}

.status-badge-lg.success {
    background: var(--success-100);
    color: var(--success-700);
}

.status-badge-lg.warning {
    background: var(--warning-100);
    color: var(--warning-700);
}

.status-badge-lg.info {
    background: var(--info-100);
    color: var(--info-700);
}

.status-badge-lg.error {
    background: var(--error-100);
    color: var(--error-700);
}

.score-summary {
    display: flex;
    gap: var(--space-3);
    margin-top: var(--space-2);
}

.score-pill {
    padding: var(--space-2) var(--space-3);
    background: white;
    border-radius: var(--radius-full);
    font-size: var(--text-sm);
    border: 1px solid var(--border-color);
}

.score-pill strong {
    color: var(--primary-600);
    font-weight: var(--font-bold);
}

/* Score table */
.score-table-container {
    background: var(--bg-surface);
    border-radius: var(--radius-xl);
    overflow: hidden;
    border: 1px solid var(--border-color);
}

.score-table {
    width: 100%;
    border-collapse: collapse;
}

.score-table thead {
    background: var(--primary-50);
}

.score-table thead th {
    padding: var(--space-4);
    text-align: left;
    font-weight: var(--font-semibold);
    color: var(--primary-900);
    border-bottom: 2px solid var(--primary-200);
    font-size: var(--text-sm);
}

.score-table thead th:nth-child(2) {
    text-align: center;
    width: 120px;
}

.score-table thead th:nth-child(3) {
    text-align: center;
    width: 100px;
}

.score-table thead th:nth-child(4),
.score-table thead th:nth-child(5),
.score-table thead th:nth-child(6) {
    text-align: center;
    width: 100px;
}

.score-table tbody tr {
    border-bottom: 1px solid var(--border-color);
}

.score-table tbody tr:hover {
    background: var(--neutral-50);
}

.score-table tbody td {
    padding: var(--space-4);
    font-size: var(--text-sm);
}

/* Section headers */
.score-section-row {
    background: var(--neutral-100) !important;
    font-weight: var(--font-bold);
    color: var(--text-primary);
}

.score-section-row td {
    padding: var(--space-3) var(--space-4) !important;
}

/* Subsection */
.score-subsection-row {
    background: var(--neutral-50) !important;
    font-weight: var(--font-semibold);
}

/* Total rows */
.score-total-row {
    background: var(--primary-50) !important;
    font-weight: var(--font-bold);
    font-size: var(--text-base) !important;
}

.score-total-row td {
    padding: var(--space-4) !important;
    border-top: 2px solid var(--primary-200) !important;
}

/* Score inputs */
.score-input {
    width: 80px;
    padding: var(--space-2);
    border: 1px solid var(--border-color);
    border-radius: var(--radius-md);
    text-align: center;
    font-weight: var(--font-semibold);
    font-size: var(--text-sm);
}

.score-input:disabled {
    background: var(--neutral-100);
    color: var(--text-secondary);
    cursor: not-allowed;
}

.score-input:not(:disabled) {
    border-color: var(--primary-300);
    background: white;
}

.score-input:not(:disabled):focus {
    outline: none;
    border-color: var(--primary-500);
    box-shadow: 0 0 0 3px var(--primary-100);
}

/* Upload button */
.upload-btn {
    display: inline-flex;
    align-items: center;
    gap: var(--space-2);
    padding: var(--space-2) var(--space-3);
    background: var(--primary-50);
    color: var(--primary-700);
    border: 1px solid var(--primary-200);
    border-radius: var(--radius-md);
    font-size: var(--text-sm);
    cursor: pointer;
    transition: all 0.2s;
}

.upload-btn:hover {
    background: var(--primary-100);
}

.view-images-btn {
    display: inline-flex;
    align-items: center;
    gap: var(--space-2);
    padding: var(--space-2) var(--space-3);
    background: var(--info-50);
    color: var(--info-700);
    border: 1px solid var(--info-200);
    border-radius: var(--radius-md);
    font-size: var(--text-sm);
    cursor: pointer;
    transition: all 0.2s;
}

.view-images-btn:hover {
    background: var(--info-100);
}

/* Action buttons */
.score-actions {
    position: sticky;
    bottom: 0;
    background: white;
    padding: var(--space-4);
    border-top: 2px solid var(--border-color);
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: var(--space-4);
    box-shadow: 0 -4px 12px rgba(0, 0, 0, 0.05);
    z-index: 10;
}

.actions-left {
    display: flex;
    gap: var(--space-3);
}

/* Help text */
.help-text {
    background: var(--info-50);
    border-left: 4px solid var(--info-500);
    padding: var(--space-4);
    border-radius: var(--radius-md);
    margin-bottom: var(--space-6);
    font-size: var(--text-sm);
    color: var(--info-900);
}

.help-text strong {
    color: var(--info-700);
}

/* Responsive */
@media (max-width: 768px) {
    .score-info-grid {
        grid-template-columns: 1fr;
        text-align: center;
    }
    
    .score-status {
        align-items: center;
    }
    
    .score-table-container {
        overflow-x: auto;
    }
    
    .score-actions {
        flex-direction: column;
    }
    
    .actions-left {
        width: 100%;
        flex-direction: column;
    }
}
</style>

<?php if ($getdiemofsv == null): ?>
<!-- Error: No score found -->
<div class="breadcrumb">
    <a href="index.php?request=scoreView">
        <i data-feather="clipboard"></i>
        Bảng điểm
    </a>
    <span class="breadcrumb-separator">/</span>
    <span>Chi tiết</span>
</div>

<div class="page-header">
    <div class="page-header-left">
        <h1 class="page-title">Không tìm thấy bảng điểm</h1>
    </div>
    <div class="page-header-right">
        <button class="btn btn-outline" onclick="window.location.href='index.php?request=scoreView'">
            <i data-feather="arrow-left"></i>
            <span>Quay lại</span>
        </button>
    </div>
</div>

<div class="empty-state">
    <i data-feather="alert-circle" class="empty-icon"></i>
    <h3>Không tìm thấy bảng điểm</h3>
    <p>ID bảng điểm không tồn tại hoặc đã bị xóa. Vui lòng kiểm tra lại.</p>
    <button class="btn btn-primary" onclick="window.location.href='index.php?request=scoreView'">
        <i data-feather="arrow-left"></i>
        <span>Quay lại danh sách</span>
    </button>
</div>

<script>
feather.replace();
</script>

<?php else: ?>
<!-- Score detail page -->
<div class="breadcrumb">
    <a href="index.php?request=scoreView">
        <i data-feather="clipboard"></i>
        Bảng điểm
    </a>
    <span class="breadcrumb-separator">/</span>
    <span><?php echo $getsv->HOTEN; ?></span>
</div>

<div class="page-header">
    <div class="page-header-left">
        <h1 class="page-title">Chi tiết bảng điểm rèn luyện</h1>
        <p class="page-description">Học kỳ <?php echo $hocky; ?> - Năm học <?php echo $namhoc; ?></p>
    </div>
    <div class="page-header-right">
        <button class="btn btn-outline" onclick="window.location.href='index.php?request=scoreView'">
            <i data-feather="arrow-left"></i>
            <span>Quay lại</span>
        </button>
        <?php if(isset($_SESSION['ADMIN']) || isset($_SESSION['BCH'])): ?>
        <button class="btn btn-info" onclick="printScore()">
            <i data-feather="printer"></i>
            <span>In bảng điểm</span>
        </button>
        <?php endif; ?>
    </div>
</div>

<!-- Student Info Card -->
<div class="score-header-card">
    <div class="score-info-grid">
        <img src="data:image/png;base64,<?php echo $getsv->HINHANH; ?>" 
             alt="<?php echo $getsv->HOTEN; ?>" 
             class="score-avatar">
        
        <div class="score-student-info">
            <h2><?php echo $getsv->HOTEN; ?></h2>
            <div class="score-meta">
                <div class="score-meta-item">
                    <i data-feather="hash"></i>
                    <span>MSSV: <strong><?php echo $getsv->MASOSV; ?></strong></span>
                </div>
                <div class="score-meta-item">
                    <i data-feather="book"></i>
                    <span>Lớp: <strong><?php echo $getlop->TENLOP; ?></strong></span>
                </div>
                <div class="score-meta-item">
                    <i data-feather="calendar"></i>
                    <span>Khóa: <strong><?php echo $getlop->KHOAHOC; ?></strong></span>
                </div>
            </div>
        </div>
        
        <div class="score-status">
            <div class="status-badge-lg <?php echo $statusClass; ?>">
                <i data-feather="<?php echo $statusClass == 'success' ? 'check-circle' : 'clock'; ?>"></i>
                <span><?php echo $statusMessage; ?></span>
            </div>
            <div class="score-summary">
                <?php if($getdiemofsv->TONGDIEMSV != null): ?>
                <div class="score-pill">SV: <strong><?php echo $getdiemofsv->TONGDIEMSV; ?></strong></div>
                <?php endif; ?>
                <?php if($getdiemofsv->TONGDIEMLOP != null): ?>
                <div class="score-pill">Lớp: <strong><?php echo $getdiemofsv->TONGDIEMLOP; ?></strong></div>
                <?php endif; ?>
                <?php if($getdiemofsv->TONGDIEMKHOA != null): ?>
                <div class="score-pill">Khoa: <strong><?php echo $getdiemofsv->TONGDIEMKHOA; ?></strong></div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Help message -->
<?php if($canStudentScore): ?>
<div class="help-text">
    <i data-feather="info" style="display:inline;"></i>
    <strong>Hướng dẫn:</strong> Vui lòng nhập điểm tự đánh giá vào cột "Sinh viên đánh giá". 
    Bạn có thể upload minh chứng (ảnh) cho các tiêu chí yêu cầu. Sau khi hoàn thành, nhấn nút "Lưu điểm" ở cuối trang.
</div>
<?php elseif($canBCSScore): ?>
<div class="help-text">
    <i data-feather="info" style="display:inline;"></i>
    <strong>BCS chấm điểm lớp:</strong> Xem xét điểm tự chấm của sinh viên và điều chỉnh điểm vào cột "Lớp đánh giá".
</div>
<?php elseif($canBCHScore): ?>
<div class="help-text">
    <i data-feather="info" style="display:inline;"></i>
    <strong>BCH chấm điểm khoa:</strong> Xem xét điểm của sinh viên và lớp, sau đó nhập điểm cuối cùng vào cột "Khoa đánh giá".
</div>
<?php endif; ?>

<!-- Score Table -->
<div class="alert alert-warning" style="margin-bottom: var(--space-6);">
    <i data-feather="alert-triangle"></i>
    <div>
        <strong>Lưu ý:</strong> Trang này đang sử dụng <strong>file cũ bangdiemWatch.php</strong> để hiển thị bảng điểm chi tiết. 
        Giao diện mới chỉ hiển thị header và thông tin sinh viên. Để xem/chấm điểm đầy đủ, vui lòng sử dụng link dưới đây.
    </div>
</div>

<div class="table-container">
    <div class="table-header">
        <div class="table-header-left">
            <h3>Chuyển sang trang chấm điểm</h3>
        </div>
    </div>
    <div style="padding: var(--space-6); text-align: center;">
        <p style="margin-bottom: var(--space-4); color: var(--text-secondary);">
            Bảng điểm chi tiết với 42 tiêu chí đánh giá sẽ được hiển thị ở trang cũ
        </p>
        <button class="btn btn-primary btn-lg" onclick="window.location.href='index.php?request=scoreWatchOld&id=<?php echo $idbd; ?>'">
            <i data-feather="external-link"></i>
            <span>Xem bảng điểm đầy đủ (Giao diện cũ)</span>
        </button>
    </div>
</div>

<script>
function printScore() {
    window.print();
}

feather.replace();
</script>

<?php endif; ?>
