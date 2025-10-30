<?php
session_start();
require './database/database.php';
require './database/bangdiemCls.php';

$bangdiem = new Bangdiem();

echo "<h1>Kiểm tra bảng điểm</h1>";
echo "<style>
    body { font-family: Arial; padding: 20px; }
    table { border-collapse: collapse; width: 100%; margin: 20px 0; }
    th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
    th { background: #4CAF50; color: white; }
    .badge { padding: 5px 10px; border-radius: 5px; color: white; font-size: 12px; }
    .open { background: green; }
    .locked { background: orange; }
    .closed { background: gray; }
</style>";

// Check session
echo "<h2>1. Session Info</h2>";
echo "<table>";
echo "<tr><th>Session Key</th><th>Value</th></tr>";
if(isset($_SESSION['ADMIN'])) echo "<tr><td>ADMIN</td><td>" . $_SESSION['ADMIN'] . "</td></tr>";
if(isset($_SESSION['BCH'])) echo "<tr><td>BCH</td><td>" . $_SESSION['BCH'] . "</td></tr>";
if(isset($_SESSION['BCS'])) echo "<tr><td>BCS</td><td>" . $_SESSION['BCS'] . "</td></tr>";
if(isset($_SESSION['STUDENT'])) echo "<tr><td>STUDENT</td><td>" . $_SESSION['STUDENT'] . "</td></tr>";
if(empty($_SESSION) || (!isset($_SESSION['ADMIN']) && !isset($_SESSION['BCH']) && !isset($_SESSION['BCS']) && !isset($_SESSION['STUDENT']))) {
    echo "<tr><td colspan='2' style='color:red;'>NO SESSION - Chưa đăng nhập!</td></tr>";
}
echo "</table>";

// Check bangdiem
echo "<h2>2. Bảng điểm trong Database</h2>";
$allBD = $bangdiem->BangdiemGetAll();
echo "<p>Tổng số records: <strong>" . count($allBD) . "</strong></p>";

if(count($allBD) > 0) {
    echo "<table>";
    echo "<tr><th>ID_BD</th><th>Năm học</th><th>Học kỳ</th><th>ISNEW</th><th>OPEN</th><th>Trạng thái</th></tr>";
    foreach($allBD as $bd) {
        $status = '';
        $class = '';
        if($bd->ISNEW == 1 && $bd->OPEN == 1) {
            $status = 'ĐANG MỞ';
            $class = 'open';
        } else if($bd->ISNEW == 1 && $bd->OPEN == 0) {
            $status = 'ĐÃ KHÓA';
            $class = 'locked';
        } else {
            $status = 'ĐÃ HOÀN THÀNH';
            $class = 'closed';
        }
        
        echo "<tr>";
        echo "<td>" . $bd->ID_BD . "</td>";
        echo "<td>" . $bd->NAMHOC . "</td>";
        echo "<td>" . $bd->HOCKY . "</td>";
        echo "<td>" . $bd->ISNEW . "</td>";
        echo "<td>" . $bd->OPEN . "</td>";
        echo "<td><span class='badge $class'>$status</span></td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p style='color: orange;'>Không có dữ liệu bảng điểm</p>";
}

// Check conditions
echo "<h2>3. Check điều kiện hiển thị button</h2>";
$getcheck = $bangdiem->BangdiemGetbyCheckBoth(1, 1);
$getcheckOpen = $bangdiem->BangdiemGetbyCheckBoth(1, 0);

echo "<table>";
echo "<tr><th>Biến</th><th>Giá trị</th><th>SQL Query</th></tr>";
echo "<tr>";
echo "<td>\$getcheck (ISNEW=1, OPEN=1)</td>";
echo "<td>" . ($getcheck != null ? "EXISTS (ID_BD: " . $getcheck->ID_BD . ")" : "NULL") . "</td>";
echo "<td>SELECT * FROM bangdiem WHERE ISNEW=1 AND OPEN=1</td>";
echo "</tr>";
echo "<tr>";
echo "<td>\$getcheckOpen (ISNEW=1, OPEN=0)</td>";
echo "<td>" . ($getcheckOpen != null ? "EXISTS (ID_BD: " . $getcheckOpen->ID_BD . ")" : "NULL") . "</td>";
echo "<td>SELECT * FROM bangdiem WHERE ISNEW=1 AND OPEN=0</td>";
echo "</tr>";
echo "</table>";

// Result
echo "<h2>4. Kết luận</h2>";
$isAdmin = isset($_SESSION['ADMIN']) || isset($_SESSION['BCH']);
$canCreate = $getcheck == null && $getcheckOpen == null;

echo "<table>";
echo "<tr><th>Điều kiện</th><th>Kết quả</th></tr>";
echo "<tr><td>User là Admin/BCH?</td><td style='color:" . ($isAdmin ? "green" : "red") . ";'>" . ($isAdmin ? "✓ YES" : "✗ NO") . "</td></tr>";
echo "<tr><td>\$getcheck == null?</td><td style='color:" . ($getcheck == null ? "green" : "red") . ";'>" . ($getcheck == null ? "✓ YES" : "✗ NO") . "</td></tr>";
echo "<tr><td>\$getcheckOpen == null?</td><td style='color:" . ($getcheckOpen == null ? "green" : "red") . ";'>" . ($getcheckOpen == null ? "✓ YES" : "✗ NO") . "</td></tr>";
echo "<tr><td><strong>CÓ THỂ TẠO BUTTON?</strong></td><td style='font-size:20px;color:" . ($isAdmin && $canCreate ? "green" : "red") . ";'>" . ($isAdmin && $canCreate ? "✓ YES" : "✗ NO") . "</td></tr>";
echo "</table>";

if(!$isAdmin) {
    echo "<div style='background:red;color:white;padding:20px;margin:20px 0;'>";
    echo "<strong>❌ VẤN ĐỀ:</strong> Bạn chưa đăng nhập với tài khoản Admin hoặc BCH!<br>";
    echo "<strong>GIẢI PHÁP:</strong> Đăng nhập lại với tài khoản có quyền Admin/BCH";
    echo "</div>";
} else if(!$canCreate) {
    echo "<div style='background:orange;color:white;padding:20px;margin:20px 0;'>";
    echo "<strong>⚠️ VẤN ĐỀ:</strong> Đã có đợt chấm điểm đang tồn tại!<br>";
    if($getcheck != null) {
        echo "<strong>Đang mở:</strong> " . $getcheck->NAMHOC . " - HK" . $getcheck->HOCKY . "<br>";
        echo "<strong>GIẢI PHÁP:</strong> Phải 'Khóa' hoặc 'Hoàn thành' đợt này trước";
    }
    if($getcheckOpen != null) {
        echo "<strong>Đã khóa:</strong> " . $getcheckOpen->NAMHOC . " - HK" . $getcheckOpen->HOCKY . "<br>";
        echo "<strong>GIẢI PHÁP:</strong> Phải 'Hoàn thành' đợt này trước";
    }
    echo "</div>";
} else {
    echo "<div style='background:green;color:white;padding:20px;margin:20px 0;'>";
    echo "<strong>✓ HOÀN HẢO:</strong> Button 'Tạo đợt chấm mới' SẼ HIỂN THỊ!";
    echo "</div>";
}

echo "<hr>";
echo "<p><a href='index.php?request=scoreView' style='padding:10px 20px;background:#4CAF50;color:white;text-decoration:none;border-radius:5px;'>← Quay lại Bảng điểm</a></p>";
?>
