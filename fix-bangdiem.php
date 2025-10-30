<?php
session_start();
require './database/database.php';
require './database/bangdiemCls.php';
require './database/sinhvienCls.php';

if(!isset($_SESSION['ADMIN']) && !isset($_SESSION['BCH'])) {
    die("Chỉ Admin/BCH mới có quyền thực hiện!");
}

$bangdiem = new Bangdiem();
$sinhvien = new Sinhvien();

echo "<h1>Sửa bảng điểm</h1>";
echo "<style>
    body { font-family: Arial; padding: 20px; }
    .btn { padding: 10px 20px; margin: 5px; border-radius: 5px; color: white; text-decoration: none; display: inline-block; cursor: pointer; border: none; }
    .btn-danger { background: #f44336; }
    .btn-warning { background: #ff9800; }
    .btn-primary { background: #2196F3; }
    .btn-success { background: #4CAF50; }
    .info { background: #e3f2fd; padding: 15px; border-left: 4px solid #2196F3; margin: 20px 0; }
    .warning { background: #fff3e0; padding: 15px; border-left: 4px solid #ff9800; margin: 20px 0; }
    .success { background: #e8f5e9; padding: 15px; border-left: 4px solid #4CAF50; margin: 20px 0; }
</style>";

// Check current situation
$getcheck = $bangdiem->BangdiemGetbyCheckBoth(1, 1);
$allStudents = $sinhvien->SinhVienGetAll();

echo "<h2>📊 Tình trạng hiện tại:</h2>";
echo "<div class='info'>";
echo "<strong>Đợt chấm đang mở:</strong> ";
if($getcheck != null) {
    echo $getcheck->NAMHOC . " - HK" . $getcheck->HOCKY . " (ID_BD: " . $getcheck->ID_BD . ")";
} else {
    echo "Không có";
}
echo "<br>";
echo "<strong>Tổng số sinh viên:</strong> " . count($allStudents) . " sinh viên";
echo "<br>";

// Count bangdiem records for current period
if($getcheck != null) {
    $allBD = $bangdiem->BangdiemGetAll();
    $countForPeriod = 0;
    foreach($allBD as $bd) {
        if($bd->NAMHOC == $getcheck->NAMHOC && $bd->HOCKY == $getcheck->HOCKY) {
            $countForPeriod++;
        }
    }
    echo "<strong>Bảng điểm đã tạo cho đợt này:</strong> " . $countForPeriod . " records";
    
    if($countForPeriod < count($allStudents)) {
        echo "<br><span style='color:red;'>⚠️ THIẾU " . (count($allStudents) - $countForPeriod) . " bảng điểm!</span>";
    } else if($countForPeriod > count($allStudents)) {
        echo "<br><span style='color:orange;'>⚠️ THỪA " . ($countForPeriod - count($allStudents)) . " bảng điểm (có thể sinh viên bị xóa)</span>";
    } else {
        echo "<br><span style='color:green;'>✓ Đầy đủ!</span>";
    }
}
echo "</div>";

// Action buttons
if($getcheck != null) {
    echo "<h2>🔧 Hành động:</h2>";
    
    // Option 1: Complete missing records
    echo "<div class='warning'>";
    echo "<h3>Tùy chọn 1: Tạo bổ sung bảng điểm cho sinh viên còn thiếu</h3>";
    echo "<p>Tạo bảng điểm cho sinh viên chưa có trong đợt " . $getcheck->NAMHOC . " - HK" . $getcheck->HOCKY . "</p>";
    echo "<form method='POST' style='display:inline;' onsubmit='return confirm(\"Bạn chắc chắn muốn tạo bổ sung?\");'>";
    echo "<input type='hidden' name='action' value='complete'>";
    echo "<button type='submit' class='btn btn-primary'>✓ Tạo bổ sung cho sinh viên thiếu</button>";
    echo "</form>";
    echo "</div>";
    
    // Option 2: Finish and recreate
    echo "<div class='warning'>";
    echo "<h3>Tùy chọn 2: Hoàn thành đợt cũ và tạo đợt mới</h3>";
    echo "<p>Set đợt hiện tại về 'Hoàn thành' để có thể tạo đợt chấm mới</p>";
    echo "<form method='POST' style='display:inline;' onsubmit='return confirm(\"Bạn chắc chắn muốn hoàn thành đợt này?\");'>";
    echo "<input type='hidden' name='action' value='finish'>";
    echo "<button type='submit' class='btn btn-warning'>⏹ Hoàn thành đợt cũ</button>";
    echo "</form>";
    echo "</div>";
    
    // Option 3: Delete all and start fresh
    echo "<div class='warning' style='background:#ffebee;border-left-color:#f44336;'>";
    echo "<h3>Tùy chọn 3: Xóa đợt chấm này (Nguy hiểm!)</h3>";
    echo "<p style='color:red;'><strong>⚠️ CẢNH BÁO:</strong> Xóa TẤT CẢ dữ liệu điểm của đợt " . $getcheck->NAMHOC . " - HK" . $getcheck->HOCKY . "</p>";
    echo "<form method='POST' style='display:inline;' onsubmit='return confirm(\"CẢNH BÁO: Điều này sẽ xóa TẤT CẢ dữ liệu điểm! Bạn có chắc chắn?\");'>";
    echo "<input type='hidden' name='action' value='delete'>";
    echo "<button type='submit' class='btn btn-danger'>🗑 Xóa đợt chấm này</button>";
    echo "</form>";
    echo "</div>";
}

// Handle actions
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    
    if($action == 'complete' && $getcheck != null) {
        echo "<div class='info'>";
        echo "<h3>Đang tạo bổ sung...</h3>";
        
        $created = 0;
        foreach($allStudents as $sv) {
            $existing = $bangdiem->BangdiemGetbyIdSVAndNHAndHK($sv->ID_SV, $getcheck->NAMHOC, $getcheck->HOCKY);
            if($existing == null) {
                $result = $bangdiem->BangdiemAddByBCH(
                    $getcheck->HOCKY, 
                    $getcheck->NAMHOC, 
                    $getcheck->TUNGAY, 
                    $getcheck->DENNGAY, 
                    $sv->ID_SV, 
                    1, 
                    1
                );
                if($result) {
                    $created++;
                    echo "✓ Tạo cho sinh viên ID: " . $sv->ID_SV . "<br>";
                }
            }
        }
        
        echo "<div class='success'>";
        echo "<strong>✓ Hoàn thành!</strong> Đã tạo thêm " . $created . " bảng điểm.";
        echo "</div>";
        echo "</div>";
        
        echo "<p><a href='index.php?request=scoreView' class='btn btn-success'>→ Xem bảng điểm</a></p>";
    }
    
    else if($action == 'finish' && $getcheck != null) {
        $result = $bangdiem->BangdiemFinish($getcheck->ID_BD);
        if($result) {
            echo "<div class='success'>";
            echo "<strong>✓ Hoàn thành!</strong> Đã set đợt chấm về 'Hoàn thành'.";
            echo "<p>Bây giờ bạn có thể tạo đợt chấm mới.</p>";
            echo "<p><a href='index.php?request=scoreView' class='btn btn-success'>→ Tạo đợt chấm mới</a></p>";
            echo "</div>";
        }
    }
    
    else if($action == 'delete' && $getcheck != null) {
        // Delete all bangdiem for this period
        $allBD = $bangdiem->BangdiemGetAll();
        $deleted = 0;
        foreach($allBD as $bd) {
            if($bd->NAMHOC == $getcheck->NAMHOC && $bd->HOCKY == $getcheck->HOCKY) {
                $bangdiem->BangdiemDelete($bd->ID_BD);
                $deleted++;
            }
        }
        
        echo "<div class='success'>";
        echo "<strong>✓ Đã xóa!</strong> Xóa thành công " . $deleted . " bảng điểm.";
        echo "<p>Bây giờ bạn có thể tạo đợt chấm mới.</p>";
        echo "<p><a href='index.php?request=scoreView' class='btn btn-success'>→ Tạo đợt chấm mới</a></p>";
        echo "</div>";
    }
}

echo "<hr>";
echo "<p><a href='index.php?request=scoreView' class='btn btn-primary'>← Quay lại Bảng điểm</a></p>";
echo "<p><a href='check-bangdiem.php' class='btn btn-primary'>🔍 Kiểm tra lại</a></p>";
?>
