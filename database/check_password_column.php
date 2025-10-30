<?php
/**
 * Script kiểm tra cột PASSWORD trong bảng taikhoan
 * Đảm bảo cột có độ dài đủ để lưu password hash (255 ký tự)
 */

require_once 'database.php';

echo "<!DOCTYPE html>";
echo "<html lang='vi'>";
echo "<head>";
echo "<meta charset='UTF-8'>";
echo "<title>Kiểm tra cột PASSWORD</title>";
echo "<style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        max-width: 800px;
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
        margin-bottom: 30px;
    }
    .info {
        background: #d1ecf1;
        border-left: 4px solid #17a2b8;
        padding: 15px;
        margin: 10px 0;
        border-radius: 5px;
    }
    .success {
        background: #d4edda;
        border-left: 4px solid #28a745;
        padding: 15px;
        margin: 10px 0;
        border-radius: 5px;
    }
    .warning {
        background: #fff3cd;
        border-left: 4px solid #ffc107;
        padding: 15px;
        margin: 10px 0;
        border-radius: 5px;
    }
    .error {
        background: #f8d7da;
        border-left: 4px solid #dc3545;
        padding: 15px;
        margin: 10px 0;
        border-radius: 5px;
    }
    pre {
        background: #f8f9fa;
        padding: 15px;
        border-radius: 5px;
        overflow-x: auto;
    }
    .btn {
        display: inline-block;
        padding: 12px 24px;
        background: #667eea;
        color: white;
        text-decoration: none;
        border-radius: 8px;
        margin: 10px 5px;
        font-weight: bold;
    }
    .btn:hover {
        background: #5568d3;
    }
    .btn-danger {
        background: #dc3545;
    }
    .btn-danger:hover {
        background: #c82333;
    }
</style>";
echo "</head>";
echo "<body>";
echo "<div class='container'>";

echo "<h1>🔍 Kiểm tra cột PASSWORD</h1>";

try {
    $db = new Database();
    $conn = $db->connect;
    
    // Kiểm tra thông tin cột PASSWORD
    $stmt = $conn->prepare("SHOW COLUMNS FROM taikhoan WHERE Field = 'PASSWORD'");
    $stmt->execute();
    $column = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($column) {
        $type = $column['Type'];
        
        echo "<div class='info'>";
        echo "<h3>📊 Thông tin cột PASSWORD:</h3>";
        echo "<pre>";
        echo "Tên cột:    PASSWORD\n";
        echo "Kiểu dữ liệu: {$type}\n";
        echo "Null:       {$column['Null']}\n";
        echo "Key:        {$column['Key']}\n";
        echo "Default:    {$column['Default']}\n";
        echo "Extra:      {$column['Extra']}";
        echo "</pre>";
        echo "</div>";
        
        // Kiểm tra độ dài
        preg_match('/\((\d+)\)/', $type, $matches);
        $length = isset($matches[1]) ? (int)$matches[1] : 0;
        
        if ($length >= 255) {
            echo "<div class='success'>";
            echo "<strong>✅ Cột PASSWORD hợp lệ!</strong><br>";
            echo "Độ dài: <strong>{$length} ký tự</strong> (đủ để lưu password hash)<br>";
            echo "Bạn có thể chạy script migration an toàn.";
            echo "</div>";
            
            echo "<div style='text-align:center;margin-top:20px;'>";
            echo "<a href='migrate_passwords.php' class='btn'>🚀 Chạy Migration</a>";
            echo "<a href='../index.php' class='btn'>← Quay lại</a>";
            echo "</div>";
        } else {
            echo "<div class='error'>";
            echo "<strong>❌ Cột PASSWORD chưa đủ dài!</strong><br>";
            echo "Độ dài hiện tại: <strong>{$length} ký tự</strong><br>";
            echo "Yêu cầu tối thiểu: <strong>255 ký tự</strong><br>";
            echo "<br>";
            echo "Password hash (bcrypt) có độ dài ~60 ký tự, nhưng nên dùng 255 để tương lai có thể nâng cấp algorithm.";
            echo "</div>";
            
            echo "<div class='warning'>";
            echo "<strong>⚠️ Cần chạy câu lệnh SQL sau:</strong><br>";
            echo "<pre>ALTER TABLE taikhoan \nMODIFY COLUMN PASSWORD VARCHAR(255) NOT NULL;</pre>";
            echo "</div>";
            
            // Form để chạy ALTER
            echo "<form method='POST'>";
            echo "<div style='text-align:center;margin-top:20px;'>";
            echo "<button type='submit' name='fix_column' class='btn btn-danger'>⚠️ Sửa cột PASSWORD (Cẩn thận!)</button>";
            echo "<a href='../index.php' class='btn'>← Quay lại</a>";
            echo "</div>";
            echo "</form>";
            
            // Xử lý sửa cột
            if (isset($_POST['fix_column'])) {
                try {
                    $conn->exec("ALTER TABLE taikhoan MODIFY COLUMN PASSWORD VARCHAR(255) NOT NULL");
                    echo "<div class='success'>";
                    echo "<strong>✅ Đã sửa cột PASSWORD thành công!</strong><br>";
                    echo "Vui lòng <a href=''>refresh trang</a> để kiểm tra lại.";
                    echo "</div>";
                } catch (PDOException $e) {
                    echo "<div class='error'>";
                    echo "<strong>❌ Lỗi khi sửa cột:</strong><br>";
                    echo $e->getMessage();
                    echo "</div>";
                }
            }
        }
        
        // Kiểm tra một số password mẫu
        echo "<div class='info'>";
        echo "<h3>📝 Password mẫu trong database:</h3>";
        $stmt2 = $conn->prepare("SELECT ID_TK, USERNAME, LEFT(PASSWORD, 30) as PASSWORD_PREVIEW, LENGTH(PASSWORD) as PASSWORD_LENGTH FROM taikhoan LIMIT 5");
        $stmt2->execute();
        $samples = $stmt2->fetchAll(PDO::FETCH_ASSOC);
        
        echo "<table border='1' style='width:100%;border-collapse:collapse;'>";
        echo "<tr><th>ID</th><th>Username</th><th>Password (30 ký tự đầu)</th><th>Độ dài</th><th>Đã băm?</th></tr>";
        foreach ($samples as $sample) {
            $isHashed = (password_get_info($sample['PASSWORD_PREVIEW'])['algo'] !== null) ? '✅ Rồi' : '❌ Chưa';
            echo "<tr>";
            echo "<td>{$sample['ID_TK']}</td>";
            echo "<td>{$sample['USERNAME']}</td>";
            echo "<td><code>{$sample['PASSWORD_PREVIEW']}...</code></td>";
            echo "<td>{$sample['PASSWORD_LENGTH']} ký tự</td>";
            echo "<td>{$isHashed}</td>";
            echo "</tr>";
        }
        echo "</table>";
        echo "</div>";
        
    } else {
        echo "<div class='error'>";
        echo "<strong>❌ Không tìm thấy cột PASSWORD!</strong><br>";
        echo "Kiểm tra lại bảng taikhoan trong database.";
        echo "</div>";
    }
    
} catch (PDOException $e) {
    echo "<div class='error'>";
    echo "<strong>❌ Lỗi kết nối database:</strong><br>";
    echo $e->getMessage();
    echo "</div>";
}

echo "</div>";
echo "</body>";
echo "</html>";
?>
