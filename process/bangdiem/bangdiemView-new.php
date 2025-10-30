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

// Get years array
$arrayNam = array();
$date = new DateTime();
$year = $date->format('Y');
$month = $date->format('m');
for ($i = 2023; $i < $year; $i++) {
    $arrayNam[] = $i . '-' . ($i + 1);
}
if ($month >= 9) {
    $arrayNam[] = $year . '-' . ($year + 1);
}

// Get current scoring period
$getcheck = $bangdiem->BangdiemGetbyCheckBoth(1, 1); // Open
$getcheckOpen = $bangdiem->BangdiemGetbyCheckBoth(1, 0); // Locked

// Get all periods for current student
$getAllNHHK = $bangdiem->BangdiemAllNHHKAndIDSV($getsinhvien->ID_SV);

// Get current score
$getdiemofsv = null;
if ($getcheck != null) {
    $getdiemofsv = $bangdiem->BangdiemGetbyIdSVAndNHAndHK($getsinhvien->ID_SV, $getcheck->NAMHOC, $getcheck->HOCKY);
} else if ($getcheckOpen != null) {
    $getdiemofsv = $bangdiem->BangdiemGetbyIdSVAndNHAndHK($getsinhvien->ID_SV, $getcheckOpen->NAMHOC, $getcheckOpen->HOCKY);
}

// Get detail scores
if ($getdiemofsv != null) {
    $getdiemtc = $diemtc->DiemTCGetbyIdBD($getdiemofsv->ID_BD);
    $getdiemtcct = $diemtcct->DiemTCCTGetbyIdBD($getdiemofsv->ID_BD);
}

// Get all students scores for current period (for admin/bch)
$allScores = [];
if ((isset($_SESSION['ADMIN']) || isset($_SESSION['BCH'])) && ($getcheck != null || $getcheckOpen != null)) {
    $currentPeriod = $getcheck != null ? $getcheck : $getcheckOpen;
    $allBangdiem = $bangdiem->BangdiemGetAll();
    foreach ($allBangdiem as $bd) {
        if ($bd->NAMHOC == $currentPeriod->NAMHOC && $bd->HOCKY == $currentPeriod->HOCKY) {
            $sv = $sinhvien->SinhVienGetById($bd->ID_SV);
            if ($sv != null && isset($sv->MASOSV)) {
                $bd->SINHVIEN = $sv;
                $lopData = $lop->LopGetbyId($sv->ID_LOP);
                if ($lopData != null) {
                    $bd->LOP = $lopData;
                    $allScores[] = $bd;
                }
            }
        }
    }
}

// Score classification function
function getScoreClass($score)
{
    if ($score >= 90) return 'excellent';
    if ($score >= 80) return 'good';
    if ($score >= 65) return 'fair';
    return 'poor';
}

function getScoreBadge($score)
{
    if ($score >= 90) return 'Xuất sắc';
    if ($score >= 80) return 'Tốt';
    if ($score >= 65) return 'Khá';
    if ($score >= 50) return 'Trung bình';
    return 'Yếu';
}

$checkBCS = 'default';
if (isset($_SESSION['BCS'])) {
    if ($getcheck == null) {
        if ($getcheckOpen == null) {
            $checkBCS = 'finish';
        } else {
            $checkBCS = 'lock';
        }
    } else {
        $checkBCS = 'default';
    }
}
?>

<style>
    /* Modal visibility */
    .modal {
        display: none;
    }
    
    .modal.active {
        display: flex !important;
    }
    
    .modal-backdrop {
        cursor: pointer;
    }
    
    .score-excellent {
        background-color: var(--success-100);
        color: var(--success-700);
        padding: var(--space-2) var(--space-3);
        border-radius: var(--radius-md);
        font-weight: var(--font-semibold);
    }

    .score-good {
        background-color: var(--info-100);
        color: var(--info-700);
        padding: var(--space-2) var(--space-3);
        border-radius: var(--radius-md);
        font-weight: var(--font-semibold);
    }

    .score-fair {
        background-color: var(--warning-100);
        color: var(--warning-700);
        padding: var(--space-2) var(--space-3);
        border-radius: var(--radius-md);
        font-weight: var(--font-semibold);
    }

    .score-poor {
        background-color: var(--error-100);
        color: var(--error-700);
        padding: var(--space-2) var(--space-3);
        border-radius: var(--radius-md);
        font-weight: var(--font-semibold);
    }

    @keyframes pulse {

        0%,
        100% {
            transform: scale(1);
            box-shadow: 0 0 0 0 rgba(25, 118, 210, 0.7);
        }

        50% {
            transform: scale(1.05);
            box-shadow: 0 0 0 10px rgba(25, 118, 210, 0);
        }
    }

    .page-header-right {
        display: flex;
        gap: var(--space-3);
        align-items: center;
        flex-wrap: wrap;
    }

    .tabs {
        display: flex;
        gap: var(--space-2);
        border-bottom: 2px solid var(--border-color);
        margin-bottom: var(--space-6);
    }

    .tab {
        padding: var(--space-3) var(--space-6);
        font-size: var(--text-sm);
        font-weight: var(--font-medium);
        color: var(--text-secondary);
        background: none;
        border: none;
        border-bottom: 2px solid transparent;
        cursor: pointer;
        transition: all var(--duration-fast) var(--ease-out);
        margin-bottom: -2px;
    }

    .tab:hover {
        color: var(--primary-500);
    }

    .tab.active {
        color: var(--primary-500);
        border-bottom-color: var(--primary-500);
    }

    .filters-bar {
        display: flex;
        gap: var(--space-4);
        padding: var(--space-4);
        background-color: var(--neutral-50);
        border-radius: var(--radius-lg);
        margin-bottom: var(--space-6);
        flex-wrap: wrap;
    }

    .filter-group {
        display: flex;
        flex-direction: column;
        gap: var(--space-2);
        min-width: 150px;
    }

    .filter-group label {
        font-size: var(--text-xs);
        font-weight: var(--font-medium);
        color: var(--text-secondary);
        text-transform: uppercase;
    }

    .input-group {
        position: relative;
        display: flex;
        align-items: center;
    }

    .input-icon {
        position: absolute;
        left: 12px;
        color: var(--text-secondary);
        pointer-events: none;
        z-index: 1;
    }

    .input-group .form-control {
        padding-left: 40px;
    }

    .user-cell {
        display: flex;
        align-items: center;
        gap: var(--space-3);
    }

    .avatar {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid var(--border-color);
    }

    .table-actions {
        display: flex;
        gap: var(--space-2);
        justify-content: flex-end;
    }

    .btn-icon {
        padding: var(--space-2);
        width: 32px;
        height: 32px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .btn-icon svg {
        width: 16px;
        height: 16px;
    }

    .sortable {
        cursor: pointer;
        user-select: none;
    }

    .sortable:hover {
        background-color: var(--neutral-50);
    }

    .sortable svg {
        width: 14px;
        height: 14px;
        vertical-align: middle;
        margin-left: 4px;
    }

    .text-center {
        text-align: center;
    }

    .text-right {
        text-align: right;
    }

    .required {
        color: var(--error-500);
    }

    .divider {
        border: none;
        border-top: 1px solid var(--border-color);
        margin: var(--space-6) 0;
    }

    .mt-4 {
        margin-top: var(--space-4);
    }

    .mb-6 {
        margin-bottom: var(--space-6);
    }

    .gap-6 {
        gap: var(--space-6);
    }

    .grid-cols-3 {
        grid-template-columns: repeat(3, 1fr);
    }

    @media (max-width: 768px) {
        .grid-cols-3 {
            grid-template-columns: 1fr;
        }

        .filters-bar {
            flex-direction: column;
        }

        .filter-group {
            width: 100%;
        }

        .page-header-right {
            flex-direction: column;
            width: 100%;
        }

        .page-header-right .btn {
            width: 100%;
        }
    }
</style>

<!-- Debug Info (Remove in production) -->
<?php if (isset($_GET['debug'])): ?>
    <div class="card" style="margin-bottom: var(--space-4); background: var(--neutral-900); color: white; font-family: monospace; font-size: 12px;">
        <div class="card-body">
            <strong>DEBUG INFO:</strong><br>
            User Role: <?php
                        if (isset($_SESSION['ADMIN'])) echo 'ADMIN';
                        else if (isset($_SESSION['BCH'])) echo 'BCH';
                        else if (isset($_SESSION['BCS'])) echo 'BCS';
                        else echo 'STUDENT';
                        ?><br>
            $getcheck: <?php echo $getcheck != null ? 'EXISTS (Open)' : 'NULL'; ?><br>
            $getcheckOpen: <?php echo $getcheckOpen != null ? 'EXISTS (Locked)' : 'NULL'; ?><br>
            $allScores count: <?php echo count($allScores); ?><br>
            Can see create button: <?php echo ((isset($_SESSION['ADMIN']) || isset($_SESSION['BCH'])) && $getcheck == null && $getcheckOpen == null) ? 'YES' : 'NO'; ?>
        </div>
    </div>
<?php endif; ?>

<!-- Page Header -->
<div class="page-header">
    <div class="page-header-left">
        <h1 class="page-title">Bảng điểm rèn luyện</h1>
        <p class="page-description">
            <?php
            if ($getcheck != null) {
                echo '<span class="badge badge-success" style="margin-right: 8px;">Đang mở</span> ' . $getcheck->NAMHOC . " - HK" . $getcheck->HOCKY;
            } else if ($getcheckOpen != null) {
                echo '<span class="badge badge-warning" style="margin-right: 8px;">Đã khóa</span> ' . $getcheckOpen->NAMHOC . " - HK" . $getcheckOpen->HOCKY;
            } else {
                echo '<span class="badge badge-error" style="margin-right: 8px;">Chưa có đợt chấm</span>';
            }
            ?>
        </p>
    </div>
    <div class="page-header-right">
        <?php if (isset($_SESSION['BCH']) || isset($_SESSION['ADMIN'])): ?>
            <!-- ALWAYS show create button for testing -->
            <?php if ($getcheck == null && $getcheckOpen == null): ?>
                <!-- Chưa có đợt chấm nào -->
                <button class="btn btn-primary btn-lg" data-modal="modalCreateScore" style="animation: pulse 2s infinite;">
                    <i data-feather="plus-circle"></i>
                    <span>Tạo đợt chấm mới</span>
                </button>
            <?php elseif ($getcheck != null): ?>
                <!-- Đang mở đợt chấm -->
                <button class="btn btn-outline" onclick="window.location.href='index.php?request=managerScoreLop'">
                    <i data-feather="edit-3"></i>
                    <span>Quản lý điểm</span>
                </button>
                <button class="btn btn-warning" onclick="lockScore()">
                    <i data-feather="lock"></i>
                    <span>Khóa bảng điểm</span>
                </button>
                <button class="btn btn-success" onclick="finishScore()">
                    <i data-feather="check-circle"></i>
                    <span>Hoàn thành</span>
                </button>
            <?php else: ?>
                <!-- Đã khóa đợt chấm -->
                <button class="btn btn-outline" onclick="window.location.href='index.php?request=managerScoreLop'">
                    <i data-feather="edit-3"></i>
                    <span>Quản lý điểm</span>
                </button>
                <button class="btn btn-primary" onclick="unlockScore()">
                    <i data-feather="unlock"></i>
                    <span>Mở khóa bảng điểm</span>
                </button>
                <button class="btn btn-success" onclick="finishScore()">
                    <i data-feather="check-circle"></i>
                    <span>Hoàn thành</span>
                </button>
            <?php endif; ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['BCS'])): ?>
            <button class="btn btn-primary" onclick="window.location.href='index.php?request=bcs-sinhvien&idlop=<?php echo $getsinhvien->ID_LOP; ?>&status=<?php echo $checkBCS; ?>'">
                <i data-feather="edit"></i>
                <span>Chấm điểm cho lớp</span>
            </button>
        <?php endif; ?>
    </div>
</div>

<!-- Admin/BCH View: All Students Scores -->
<?php if (isset($_SESSION['ADMIN']) || isset($_SESSION['BCH'])): ?>

    <!-- Alert: No scoring period -->
    <?php if ($getcheck == null && $getcheckOpen == null): ?>
        <div class="card" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; margin-bottom: var(--space-6);">
            <div class="card-body" style="text-align: center; padding: var(--space-12); color: white;">
                <i data-feather="alert-circle" style="width: 64px; height: 64px; margin: 0 auto var(--space-4); stroke-width: 1.5;"></i>
                <h2 style="color: white; margin-bottom: var(--space-3); font-size: var(--text-3xl);">Chưa có đợt chấm điểm</h2>
                <p style="color: rgba(255,255,255,0.9); margin-bottom: var(--space-6); font-size: var(--text-lg);">
                    Để bắt đầu chấm điểm rèn luyện, vui lòng tạo đợt chấm mới cho năm học và học kỳ hiện tại.
                </p>
                <button class="btn btn-outline" style="background: white; color: var(--primary-500); border: none;" data-modal="modalCreateScore">
                    <i data-feather="plus-circle"></i>
                    <span>Tạo đợt chấm mới ngay</span>
                </button>
            </div>
        </div>
    <?php endif; ?>

    <?php if (count($allScores) > 0): ?>
        <!-- Filters Bar -->
        <div class="filters-bar">
            <div class="filter-group">
                <label>Lớp</label>
                <select class="form-select" id="filterLop" onchange="filterTable()">
                    <option value="">Tất cả</option>
                    <?php
                    $lopList = [];
                    foreach ($allScores as $score) {
                        if (isset($score->LOP) && $score->LOP && isset($score->LOP->ID_LOP) && isset($score->LOP->TENLOP)) {
                            if (!in_array($score->LOP->ID_LOP, $lopList)) {
                                $lopList[] = $score->LOP->ID_LOP;
                                echo '<option value="' . htmlspecialchars($score->LOP->TENLOP) . '">' . htmlspecialchars($score->LOP->TENLOP) . '</option>';
                            }
                        }
                    }
                    ?>
                </select>
            </div>

            <div class="filter-group">
                <label>Xếp loại</label>
                <select class="form-select" id="filterXepLoai" onchange="filterTable()">
                    <option value="">Tất cả</option>
                    <option value="excellent">Xuất sắc (≥90)</option>
                    <option value="good">Tốt (≥80)</option>
                    <option value="fair">Khá (≥65)</option>
                    <option value="poor">Yếu (<65)< /option>
                </select>
            </div>

            <div class="filter-group">
                <label>Tìm kiếm</label>
                <div class="input-group">
                    <span class="input-icon">
                        <i data-feather="search"></i>
                    </span>
                    <input type="text" class="form-control" id="searchTable" placeholder="Tên, MSSV..." onkeyup="filterTable()">
                </div>
            </div>

            <div class="filter-group" style="justify-content: flex-end; margin-left: auto;">
                <label>&nbsp;</label>
                <button class="btn btn-outline" onclick="exportExcel()">
                    <i data-feather="download"></i>
                    <span>Xuất Excel</span>
                </button>
            </div>
        </div>

        <!-- Scores Table -->
        <div class="table-container">
            <div class="table-header">
                <div class="table-header-left">
                    <h3>Danh sách điểm</h3>
                    <span class="badge badge-info"><?php echo count($allScores); ?> sinh viên</span>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table" id="scoresTable">
                    <thead>
                        <tr>
                            <th>STT</th>
                            <th class="sortable" onclick="sortTable(1)">Họ tên <i data-feather="chevrons-up-down"></i></th>
                            <th class="sortable" onclick="sortTable(2)">MSSV <i data-feather="chevrons-up-down"></i></th>
                            <th class="sortable" onclick="sortTable(3)">Lớp <i data-feather="chevrons-up-down"></i></th>
                            <th class="sortable text-center" onclick="sortTable(4)">Tự chấm <i data-feather="chevrons-up-down"></i></th>
                            <th class="sortable text-center" onclick="sortTable(5)">Lớp chấm <i data-feather="chevrons-up-down"></i></th>
                            <th class="sortable text-center" onclick="sortTable(6)">Khoa chấm <i data-feather="chevrons-up-down"></i></th>
                            <th class="text-center">Xếp loại</th>
                            <th class="text-right">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $stt = 1;
                        foreach ($allScores as $score):
                            $finalScore = $score->TONGDIEMKHOA != null ? $score->TONGDIEMKHOA : ($score->TONGDIEMLOP != null ? $score->TONGDIEMLOP : ($score->TONGDIEMSV != null ? $score->TONGDIEMSV : 0));
                            $scoreClass = getScoreClass($finalScore);
                        ?>
                            <tr>
                                <td><?php echo $stt++; ?></td>
                                <td>
                                    <div class="user-cell">
                                        <?php if (isset($score->SINHVIEN->HINHANH) && $score->SINHVIEN->HINHANH): ?>
                                            <img src="data:image/png;base64,<?php echo $score->SINHVIEN->HINHANH; ?>"
                                                alt="Avatar" class="avatar">
                                        <?php else: ?>
                                            <div class="avatar" style="background: var(--neutral-200); display: flex; align-items: center; justify-content: center;">
                                                <i data-feather="user" style="width: 20px; height: 20px; color: var(--neutral-500);"></i>
                                            </div>
                                        <?php endif; ?>
                                        <span><?php echo isset($score->SINHVIEN->HOTEN) ? $score->SINHVIEN->HOTEN : 'N/A'; ?></span>
                                    </div>
                                </td>
                                <td><?php echo isset($score->SINHVIEN->MSSV) ? $score->SINHVIEN->MSSV : '-'; ?></td>
                                <td>
                                    <span class="badge badge-primary">
                                        <?php echo isset($score->LOP->TENLOP) ? $score->LOP->TENLOP : 'N/A'; ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <span class="score-<?php echo getScoreClass($score->TONGDIEMSV ?? 0); ?>">
                                        <?php echo $score->TONGDIEMSV ?? '-'; ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <span class="score-<?php echo getScoreClass($score->TONGDIEMLOP ?? 0); ?>">
                                        <?php echo $score->TONGDIEMLOP ?? '-'; ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <span class="score-<?php echo getScoreClass($score->TONGDIEMKHOA ?? 0); ?>">
                                        <?php echo $score->TONGDIEMKHOA ?? '-'; ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <span class="badge badge-<?php echo $scoreClass == 'excellent' ? 'success' : ($scoreClass == 'good' ? 'info' : ($scoreClass == 'fair' ? 'warning' : 'error')); ?>">
                                        <?php echo getScoreBadge($finalScore); ?>
                                    </span>
                                </td>
                                <td class="text-right">
                                    <div class="table-actions">
                                        <button class="btn btn-icon btn-sm" title="Xem chi tiết" onclick="viewDetail(<?php echo $score->ID_BD; ?>, <?php echo $score->ID_SV; ?>)">
                                            <i data-feather="eye"></i>
                                        </button>
                                        <?php if (isset($_SESSION['BCH']) || isset($_SESSION['ADMIN'])): ?>
                                            <button class="btn btn-icon btn-sm" title="Chấm điểm" onclick="chamDiem(<?php echo $score->ID_BD; ?>, <?php echo $score->ID_SV; ?>)">
                                                <i data-feather="edit"></i>
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (count($allScores) === 0): ?>
                            <tr>
                                <td colspan="9" style="text-align: center; padding: var(--space-12);">
                                    <i data-feather="inbox" style="width: 48px; height: 48px; color: var(--text-disabled); margin: 0 auto var(--space-4);"></i>
                                    <p class="text-secondary">Chưa có dữ liệu điểm cho đợt chấm này</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    <?php else: ?>
        <!-- Empty State for Admin/BCH -->
        <div class="card">
            <div class="card-body" style="text-align: center; padding: var(--space-12);">
                <i data-feather="clipboard" style="width: 64px; height: 64px; color: var(--text-disabled); margin: 0 auto var(--space-4);"></i>
                <h3 style="color: var(--text-secondary); margin-bottom: var(--space-2);">Chưa có bảng điểm</h3>
                <p class="text-secondary" style="margin-bottom: var(--space-6);">
                    <?php if ($getcheck == null && $getcheckOpen == null): ?>
                        Chưa có đợt chấm nào được tạo. Vui lòng tạo đợt chấm mới.
                    <?php else: ?>
                        Đợt chấm đã được tạo nhưng chưa có dữ liệu điểm.
                    <?php endif; ?>
                </p>
                <?php if ($getcheck == null && $getcheckOpen == null): ?>
                    <button class="btn btn-primary" data-modal="modalCreateScore">
                        <i data-feather="plus"></i>
                        <span>Tạo đợt chấm mới</span>
                    </button>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>

<?php else: ?>
    <!-- Student View: Personal Score -->
    <?php if ($getdiemofsv != null): ?>
        <div class="grid grid-cols-3 gap-6 mb-6">
            <div class="card card-stat">
                <div class="card-body">
                    <div class="stat-icon bg-primary">
                        <i data-feather="user"></i>
                    </div>
                    <div class="stat-content">
                        <div class="stat-label">Tự chấm</div>
                        <div class="stat-value"><?php echo $getdiemofsv->TONGDIEMSV ?? '-'; ?></div>
                    </div>
                </div>
            </div>

            <div class="card card-stat">
                <div class="card-body">
                    <div class="stat-icon bg-info">
                        <i data-feather="users"></i>
                    </div>
                    <div class="stat-content">
                        <div class="stat-label">Lớp chấm</div>
                        <div class="stat-value"><?php echo $getdiemofsv->TONGDIEMLOP ?? '-'; ?></div>
                    </div>
                </div>
            </div>

            <div class="card card-stat">
                <div class="card-body">
                    <div class="stat-icon bg-success">
                        <i data-feather="award"></i>
                    </div>
                    <div class="stat-content">
                        <div class="stat-label">Khoa chấm</div>
                        <div class="stat-value"><?php echo $getdiemofsv->TONGDIEMKHOA ?? '-'; ?></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Score Details -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Chi tiết điểm</h3>
            </div>
            <div class="card-body">
                <p class="text-secondary">Xem chi tiết điểm đánh giá theo từng tiêu chí hoặc bắt đầu chấm điểm</p>

                <div style="display: flex; gap: var(--space-3); margin-top: var(--space-4);">
                    <?php if ($getcheck != null && ($getdiemofsv->TONGDIEMSV == null || $getdiemofsv->TONGDIEMSV == 0)): ?>
                        <!-- Sinh viên chưa chấm -->
                        <button class="btn btn-primary" onclick="window.location.href='index.php?request=scoreWatch&id=<?php echo $getdiemofsv->ID_BD; ?>'">
                            <i data-feather="edit-3"></i>
                            <span>Bắt đầu chấm điểm</span>
                        </button>
                    <?php elseif ($getcheck != null): ?>
                        <!-- Sinh viên đã chấm nhưng đợt vẫn mở -->
                        <button class="btn btn-success" onclick="window.location.href='index.php?request=scoreWatch&id=<?php echo $getdiemofsv->ID_BD; ?>'">
                            <i data-feather="check-circle"></i>
                            <span>Đã chấm - Xem/Sửa điểm</span>
                        </button>
                    <?php else: ?>
                        <!-- Đợt đã khóa - chỉ xem -->
                        <button class="btn btn-outline" onclick="window.location.href='index.php?request=scoreWatch&id=<?php echo $getdiemofsv->ID_BD; ?>'">
                            <i data-feather="eye"></i>
                            <span>Xem chi tiết điểm</span>
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="card">
            <div class="card-body" style="text-align: center; padding: var(--space-12);">
                <i data-feather="alert-circle" style="width: 64px; height: 64px; color: var(--warning-500); margin: 0 auto var(--space-4);"></i>
                <h3 style="color: var(--text-secondary); margin-bottom: var(--space-3);">
                    <?php if ($getcheck != null || $getcheckOpen != null): ?>
                        Bạn chưa có bảng điểm
                    <?php else: ?>
                        Chưa có đợt chấm điểm
                    <?php endif; ?>
                </h3>
                <p class="text-secondary" style="margin-bottom: var(--space-4);">
                    <?php if ($getcheck != null): ?>
                        Hiện đang có đợt chấm điểm mở cho <?php echo $getcheck->NAMHOC; ?> - HK<?php echo $getcheck->HOCKY; ?><br>
                        <strong>Vui lòng liên hệ Ban chấp hành để được tạo bảng điểm</strong>
                    <?php elseif ($getcheckOpen != null): ?>
                        Đợt chấm điểm <?php echo $getcheckOpen->NAMHOC; ?> - HK<?php echo $getcheckOpen->HOCKY; ?> đã khóa<br>
                        Bạn không thể chấm điểm trong đợt này
                    <?php else: ?>
                        Chưa có đợt chấm điểm nào được tạo<br>
                        Vui lòng chờ Ban chấp hành mở đợt chấm mới
                    <?php endif; ?>
                </p>
                <?php if ($getcheck != null): ?>
                    <button class="btn btn-primary" onclick="window.location.reload()">
                        <i data-feather="refresh-cw"></i>
                        <span>Làm mới trang</span>
                    </button>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
<?php endif; ?>

<!-- Modal: Create Score Period -->
<div class="modal" id="modalCreateScore">
    <div class="modal-backdrop"></div>
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Tạo đợt chấm mới</h3>
                <button class="modal-close" data-dismiss="modal">
                    <i data-feather="x"></i>
                </button>
            </div>
            <form action="./process/bangdiem/bangdiemAct.php?reqact=createBD&idsv=<?php echo $getsinhvien->ID_SV; ?>" method="POST">
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label">Năm học <span class="required">*</span></label>
                        <select class="form-select" name="selectNam" id="selectNam" required onchange="document.getElementById('selectHK').disabled = false;">
                            <option selected disabled value="">--Chọn năm học--</option>
                            <?php foreach ($arrayNam as $nam): ?>
                                <option value="<?php echo $nam; ?>"><?php echo $nam; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Học kỳ <span class="required">*</span></label>
                        <select class="form-select" name="selectHK" id="selectHK" disabled required>
                            <option value="1">Học kỳ 1</option>
                            <option value="2">Học kỳ 2</option>
                            <option value="3">Học kỳ 3</option>
                        </select>
                    </div>

                    <hr class="divider">

                    <div class="form-group">
                        <label class="form-label">Từ ngày <span class="required">*</span></label>
                        <input type="date" class="form-control" name="tungay" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Đến ngày <span class="required">*</span></label>
                        <input type="date" class="form-control" name="denngay" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline" data-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-primary">Tạo đợt chấm</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Filter table
    function filterTable() {
        const lopFilter = document.getElementById('filterLop').value.toLowerCase();
        const xepLoaiFilter = document.getElementById('filterXepLoai').value;
        const searchText = document.getElementById('searchTable').value.toLowerCase();
        const table = document.getElementById('scoresTable');
        const rows = table.getElementsByTagName('tbody')[0].getElementsByTagName('tr');

        for (let i = 0; i < rows.length; i++) {
            const row = rows[i];
            const name = row.cells[1].textContent.toLowerCase();
            const mssv = row.cells[2].textContent.toLowerCase();
            const lop = row.cells[3].textContent.toLowerCase();

            // Get score class from the final score cell
            const finalScoreCell = row.cells[6].querySelector('span');
            const scoreClass = finalScoreCell ? finalScoreCell.className.split(' ')[0].replace('score-', '') : '';

            let show = true;

            // Filter by lop
            if (lopFilter && !lop.includes(lopFilter)) {
                show = false;
            }

            // Filter by xep loai
            if (xepLoaiFilter && scoreClass !== xepLoaiFilter) {
                show = false;
            }

            // Filter by search text
            if (searchText && !name.includes(searchText) && !mssv.includes(searchText)) {
                show = false;
            }

            row.style.display = show ? '' : 'none';
        }
    }

    // Sort table
    let sortDirection = {};

    function sortTable(columnIndex) {
        const table = document.getElementById('scoresTable');
        const tbody = table.getElementsByTagName('tbody')[0];
        const rows = Array.from(tbody.getElementsByTagName('tr'));

        const isAscending = !sortDirection[columnIndex];
        sortDirection[columnIndex] = isAscending;

        rows.sort((a, b) => {
            let aValue = a.cells[columnIndex].textContent.trim();
            let bValue = b.cells[columnIndex].textContent.trim();

            // Extract numeric value from score cells
            if (columnIndex >= 4 && columnIndex <= 6) {
                aValue = parseFloat(aValue) || 0;
                bValue = parseFloat(bValue) || 0;
            }

            if (typeof aValue === 'number') {
                return isAscending ? aValue - bValue : bValue - aValue;
            }

            return isAscending ?
                aValue.localeCompare(bValue, 'vi') :
                bValue.localeCompare(aValue, 'vi');
        });

        rows.forEach(row => tbody.appendChild(row));
    }

    // Export to Excel
    function exportExcel() {
        App.showToast('Chức năng đang được phát triển', 'info');
    }

    // View detail
    function viewDetail(idBD, idSV) {
        window.location.href = 'index.php?request=scoreWatch&id=' + idBD;
    }

    // Chấm điểm (for BCH/Admin)
    function chamDiem(idBD, idSV) {
        window.location.href = 'index.php?request=bchMark&idbd=' + idBD + '&idsv=' + idSV;
    }

    // Lock/Unlock/Finish score
    function lockScore() {
        if (confirm('Bạn có chắc muốn khóa bảng điểm?')) {
            window.location.href = './process/bangdiem/bangdiemAct.php?reqact=lockBD&idsv=<?php echo $getsinhvien->ID_SV; ?>';
        }
    }

    function unlockScore() {
        if (confirm('Bạn có chắc muốn mở khóa bảng điểm?')) {
            window.location.href = './process/bangdiem/bangdiemAct.php?reqact=openBD&idsv=<?php echo $getsinhvien->ID_SV; ?>';
        }
    }

    function finishScore() {
        if (confirm('Bạn có chắc muốn hoàn thành đợt chấm này? Sau khi hoàn thành, không thể chỉnh sửa!')) {
            window.location.href = './process/bangdiem/bangdiemAct.php?reqact=finish';
        }
    }

    // Modal management
    function openModal(modalId) {
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.classList.add('active');
            document.body.classList.add('modal-open');
        }
    }

    function closeModal(modalId) {
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.classList.remove('active');
            document.body.classList.remove('modal-open');
        }
    }

    // Handle modal open buttons
    document.querySelectorAll('[data-modal]').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const modalId = this.getAttribute('data-modal');
            openModal(modalId);
        });
    });

    // Handle modal close buttons (X and Cancel)
    document.querySelectorAll('[data-dismiss="modal"]').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const modal = this.closest('.modal');
            if (modal) {
                modal.classList.remove('active');
                document.body.classList.remove('modal-open');
            }
        });
    });

    // Handle backdrop click
    document.querySelectorAll('.modal-backdrop').forEach(backdrop => {
        backdrop.addEventListener('click', function() {
            const modal = this.closest('.modal');
            if (modal) {
                modal.classList.remove('active');
                document.body.classList.remove('modal-open');
            }
        });
    });

    // Handle ESC key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            document.querySelectorAll('.modal.active').forEach(modal => {
                modal.classList.remove('active');
                document.body.classList.remove('modal-open');
            });
        }
    });

    // Initialize Feather Icons
    feather.replace();

    // Close all modals on page load (fix persistence after reload)
    document.querySelectorAll('.modal').forEach(modal => {
        modal.classList.remove('active');
    });
    document.body.classList.remove('modal-open');

    // Check URL params for result
    const urlParams = new URLSearchParams(window.location.search);
    const result = urlParams.get('result');
    if (result === 'ok') {
        if (typeof App !== 'undefined' && App.showToast) {
            App.showToast('Thao tác thành công!', 'success');
        }
        // Clean URL (remove result param)
        const newUrl = window.location.pathname + '?request=scoreView';
        window.history.replaceState({}, '', newUrl);
    } else if (result === 'notok') {
        if (typeof App !== 'undefined' && App.showToast) {
            App.showToast('Có lỗi xảy ra!', 'error');
        }
        // Clean URL (remove result param)
        const newUrl = window.location.pathname + '?request=scoreView';
        window.history.replaceState({}, '', newUrl);
    }
</script>