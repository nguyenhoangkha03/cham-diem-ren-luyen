<?php
/**
 * Script Migration: Băm Password
 * Chuyển đổi tất cả password plain text sang password hashed
 * 
 * CẢNH BÁO: Chỉ chạy script này MỘT LẦN Duy Nhất!
 * Sau khi chạy xong, nên xóa hoặc đổi tên file này để tránh chạy nhầm.
 * 
 * Cách sử dụng:
 * 1. Backup database trước khi chạy
 * 2. Truy cập: http://localhost/cham-diem-ren-luyen/database/migrate_passwords.php
 * 3. Sau khi thành công, đổi tên file thành migrate_passwords.php.done
 */

require_once 'database.php';
require_once 'taikhoanCls.php';

// Bật hiển thị lỗi để debug
ini_set('display_errors', 1);
error_reporting(E_ALL);

echo "<!DOCTYPE html>";
echo "<html lang='vi'>";
echo "<head>";
echo "<meta charset='UTF-8'>";
echo "<title>Migration: Băm Password</title>";
echo "<style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        max-width: 900px;
        margin: 50px auto;
        padding: 20px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        min-height: 100vh;
    }
    .container {
        background: white;
        padding: 30px;
        border-radius: 15px;
        box-shadow: 0 20px 60px rgba(0,0,0,0.3);
    }
    h1 {
        color: #333;
        text-align: center;
        margin-bottom: 10px;
    }
    .subtitle {
        text-align: center;
        color: #666;
        margin-bottom: 30px;
    }
    .warning {
        background: #fff3cd;
        border-left: 4px solid #ffc107;
        padding: 15px;
        margin: 20px 0;
        border-radius: 5px;
    }
    .success {
        background: #d4edda;
        border-left: 4px solid #28a745;
        padding: 15px;
        margin: 10px 0;
        border-radius: 5px;
        color: #155724;
    }
    .error {
        background: #f8d7da;
        border-left: 4px solid #dc3545;
        padding: 15px;
        margin: 10px 0;
        border-radius: 5px;
        color: #721c24;
    }
    .info {
        background: #d1ecf1;
        border-left: 4px solid #17a2b8;
        padding: 15px;
        margin: 10px 0;
        border-radius: 5px;
        color: #0c5460;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        margin: 20px 0;
    }
    th, td {
        padding: 12px;
        text-align: left;
        border-bottom: 1px solid #ddd;
    }
    th {
        background: #f8f9fa;
        font-weight: 600;
    }
    .status-badge {
        padding: 5px 10px;
        border-radius: 12px;
        font-size: 12px;
        font-weight: bold;
    }
    .badge-success {
        background: #d4edda;
        color: #155724;
    }
    .badge-skip {
        background: #d1ecf1;
        color: #0c5460;
    }
    .btn {
        display: inline-block;
        padding: 12px 24px;
        background: #667eea;
        color: white;
        text-decoration: none;
        border-radius: 8px;
        text-align: center;
        margin-top: 20px;
        font-weight: bold;
    }
    .btn:hover {
        background: #5568d3;
    }
</style>";
echo "</head>";
echo "<body>";
echo "<div class='container'>";

echo "<h1>🔐 Migration: Băm Password</h1>";
echo "<p class='subtitle'>Hệ thống Chấm Điểm Rèn Luyện</p>";

echo "<div class='warning'>";
echo "<strong>⚠️ CẢNH BÁO:</strong><br>";
echo "- Script này sẽ băm TẤT CẢ password trong database<br>";
echo "- Chỉ chạy MỘT LẦN duy nhất<br>";
echo "- Đảm bảo đã BACKUP database trước khi chạy<br>";
echo "- Sau khi chạy xong, đổi tên file thành <code>migrate_passwords.php.done</code>";
echo "</div>";

try {
    $db = new Database();
    $conn = $db->connect;
    
    echo "<div class='info'>";
    echo "✅ Kết nối database thành công<br>";
    echo "📊 Đang kiểm tra dữ liệu...";
    echo "</div>";
    
    // Lấy tất cả tài khoản
    $stmt = $conn->prepare("SELECT ID_TK, USERNAME, PASSWORD FROM taikhoan");
    $stmt->execute();
    $accounts = $stmt->fetchAll(PDO::FETCH_OBJ);
    
    $total = count($accounts);
    $updated = 0;
    $skipped = 0;
    $errors = 0;
    
    echo "<table>";
    echo "<thead>";
    echo "<tr>";
    echo "<th>ID</th>";
    echo "<th>Username</th>";
    echo "<th>Password Cũ</th>";
    echo "<th>Password Mới (Hash)</th>";
    echo "<th>Trạng thái</th>";
    echo "</tr>";
    echo "</thead>";
    echo "<tbody>";
    
    foreach ($accounts as $account) {
        $id = $account->ID_TK;
        $username = $account->USERNAME;
        $currentPassword = $account->PASSWORD;
        
        echo "<tr>";
        echo "<td>#{$id}</td>";
        echo "<td><strong>{$username}</strong></td>";
        echo "<td><code>" . substr($currentPassword, 0, 20) . "...</code></td>";
        
        // Kiểm tra xem password đã được băm chưa
        $passwordInfo = password_get_info($currentPassword);
        
        if ($passwordInfo['algo'] !== null && $passwordInfo['algo'] !== 0) {
            // Password đã được băm rồi, bỏ qua
            echo "<td><em>Đã băm trước đó</em></td>";
            echo "<td><span class='status-badge badge-skip'>⏭️ Bỏ qua</span></td>";
            $skipped++;
        } else {
            // Password chưa băm, tiến hành băm
            try {
                $hashedPassword = password_hash($currentPassword, PASSWORD_DEFAULT);
                
                $updateStmt = $conn->prepare("UPDATE taikhoan SET PASSWORD = ? WHERE ID_TK = ?");
                $updateStmt->execute([$hashedPassword, $id]);
                
                echo "<td><code>" . substr($hashedPassword, 0, 20) . "...</code></td>";
                echo "<td><span class='status-badge badge-success'>✅ Thành công</span></td>";
                $updated++;
            } catch (Exception $e) {
                echo "<td><em>Lỗi</em></td>";
                echo "<td><span class='status-badge' style='background:#f8d7da;color:#721c24;'>❌ Lỗi</span></td>";
                $errors++;
            }
        }
        
        echo "</tr>";
    }
    
    echo "</tbody>";
    echo "</table>";
    
    // Tóm tắt kết quả
    echo "<div class='success'>";
    echo "<h3>📊 Kết quả Migration:</h3>";
    echo "<ul style='margin:10px 0;'>";
    echo "<li><strong>Tổng số tài khoản:</strong> {$total}</li>";
    echo "<li><strong>✅ Đã băm thành công:</strong> {$updated}</li>";
    echo "<li><strong>⏭️ Đã băm trước đó (bỏ qua):</strong> {$skipped}</li>";
    echo "<li><strong>❌ Lỗi:</strong> {$errors}</li>";
    echo "</ul>";
    echo "</div>";
    
    if ($updated > 0) {
        echo "<div class='info'>";
        echo "<strong>🎉 Migration hoàn tất!</strong><br><br>";
        echo "<strong>Bước tiếp theo:</strong><br>";
        echo "1. Test đăng nhập với các tài khoản để đảm bảo hoạt động đúng<br>";
        echo "2. Đổi tên file này thành <code>migrate_passwords.php.done</code><br>";
        echo "3. Thông báo cho user về việc đã nâng cấp bảo mật<br>";
        echo "</div>";
    }
    
    // Hiển thị một số password mẫu để test
    if ($updated > 0) {
        echo "<div class='warning'>";
        echo "<h4>🔑 Password gốc để test (ghi nhớ trước khi migrate):</h4>";
        echo "<p><em>Lưu ý: Đây là password gốc TRƯỚC KHI băm. Dùng để test login.</em></p>";
        echo "<ul style='list-style:none;padding:0;'>";
        $testStmt = $conn->prepare("SELECT USERNAME FROM taikhoan LIMIT 3");
        $testStmt->execute();
        $testAccounts = $testStmt->fetchAll(PDO::FETCH_OBJ);
        foreach ($testAccounts as $test) {
            echo "<li>Username: <strong>{$test->USERNAME}</strong></li>";
        }
        echo "</ul>";
        echo "<p style='color:#721c24;'><strong>⚠️ Password đã được băm. Sử dụng password GỐC để đăng nhập!</strong></p>";
        echo "</div>";
    }
    
    echo "<div style='text-align:center;'>";
    echo "<a href='../index.php' class='btn'>← Quay lại trang chủ</a>";
    echo "</div>";
    
} catch (PDOException $e) {
    echo "<div class='error'>";
    echo "<strong>❌ Lỗi kết nối database:</strong><br>";
    echo $e->getMessage();
    echo "</div>";
} catch (Exception $e) {
    echo "<div class='error'>";
    echo "<strong>❌ Lỗi:</strong><br>";
    echo $e->getMessage();
    echo "</div>";
}

echo "</div>";
echo "</body>";
echo "</html>";
?>
