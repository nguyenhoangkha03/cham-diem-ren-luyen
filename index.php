<?php 
	session_start();
    require './database/taikhoanCls.php';
    require './database/sinhvienCls.php';
    require './database/lopCls.php';
    $taikhoan = new Taikhoan();
    $sinhvien = new Sinhvien();
    $lop = new Lop();
    $username = null;
	if(isset($_SESSION['ADMIN'])){
		$gettaikhoan = $taikhoan->TaiKhoanGetByUsername($_SESSION['ADMIN']);
        $getsinhvien = $sinhvien->SinhVienGetById($gettaikhoan->ID_SV);
        $getlop = $lop->LopGetbyId($getsinhvien->ID_LOP);
        $username = $_SESSION['ADMIN'];
	}
	else if(isset($_SESSION['BCH'])){
		$gettaikhoan = $taikhoan->TaiKhoanGetByUsername($_SESSION['BCH']);
        $getsinhvien = $sinhvien->SinhVienGetById($gettaikhoan->ID_SV);
        $getlop = $lop->LopGetbyId($getsinhvien->ID_LOP);
        $username = $_SESSION['BCH'];
	}
	else if(isset($_SESSION['STUDENT'])){	
		$gettaikhoan = $taikhoan->TaiKhoanGetByUsername($_SESSION['STUDENT']);
        $getsinhvien = $sinhvien->SinhVienGetById($gettaikhoan->ID_SV);
        $getlop = $lop->LopGetbyId($getsinhvien->ID_LOP);
        $username = $_SESSION['STUDENT'];
	}
    else if(isset($_SESSION['BCS'])){
        $gettaikhoan = $taikhoan->TaiKhoanGetByUsername($_SESSION['BCS']);
        $getsinhvien = $sinhvien->SinhVienGetById($gettaikhoan->ID_SV);
        $getlop = $lop->LopGetbyId($getsinhvien->ID_LOP);
        $username = $_SESSION['BCS'];
    }
    else{
        $getsinhvien = null;
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./css/style.css">
    <link rel="stylesheet" href="./css/responsive.css">
    <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@300;400;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="shortcut icon" href="./images/logodoan.png" type="image/x-icon">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-beta.1/css/select2.min.css" rel="stylesheet" />

    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <title>Đoàn Khoa Luật Dân Sự</title>
</head>
<body>
    <marquee class="welcome">ĐÁNH GIÁ ĐIỂM RÈN LUYỆN TRỰC TUYẾN ĐOÀN KHOA LUẬT DÂN SỰ TRƯỜNG ĐẠI HỌC LUẬT TP HCM</marquee>
    <div class="top">
        <div class="top-logo">
            <img class="logo logo-school" src="./images/logotruong.png" alt="">
            <img class="logo" src="./images/logodoan.png" alt="">
        </div>
        <div class="top-title">
            <div>ĐOÀN TRƯỜNG ĐẠI HỌC LUẬT TP. HCM</div>
            <div>BAN CHẤP HÀNH ĐOÀN KHOA LUẬT DÂN SỰ</div>
        </div>
    </div>
    <div class="menu-container">
        <div class="menu">
            <?php 
                if(isset($_SESSION['ADMIN']) || isset($_SESSION['BCH'])){
            ?>
                    <div class="list-class">
                        <div>
                            <i class="fas fa-list"></i>
                        </div>
                        <div class="name-menu">Lớp</div>
                    </div>
            <?php
                }
            ?>
            <div class="score-view">
                <div>
                    <i class="fas fa-file"></i>
                </div>
                <div class="name-menu">Chấm Điểm Rèn Luyện</div>
            </div>
            <div class="bch-view">
                <div>
                    <i class="fas fa-star"></i>
                </div>
                <div class="name-menu">Ban Chấp Hành</div>
            </div>
            <div class="vbhd-view">
                <div>
                    <i class="fas fa-camera"></i>
                </div>
                <div class="name-menu">Văn Bản Hoạt Động</div>
            </div>
            <?php 
                if(isset($_SESSION['ADMIN'])){
            ?>
                    <div class="taikhoan-view">
                        <div>
                            <i class="fas fa-user"></i>
                        </div>
                        <div class="name-menu">Cấp Phát Tài Khoản</div>
                    </div>
            <?php
                }
            ?>
            <div class="profile" value="<?php echo $username != null ? $username : "";  ?>">
                <?php 
                    if(isset($_SESSION['ADMIN'])){
                ?>
                        <div>
                            <img class="img-avatar" src="data:image/png;base64,<?php echo $getsinhvien->HINHANH;  ?>" alt="">
                        </div>
                        <div class="name-menu"><?php echo $getsinhvien->HOTEN; ?></div>
                <?php
                    }
                    else if(isset($_SESSION['BCH'])){
                ?>
                        <div>
                            <img class="img-avatar" src="data:image/png;base64,<?php echo $getsinhvien->HINHANH;  ?>" alt="">
                        </div>
                        <div class="name-menu"><?php echo $getsinhvien->HOTEN; ?></div>
                <?php
                    }else if(isset($_SESSION['STUDENT'])){
                ?>
                        <div>
                            <img class="img-avatar" src="data:image/png;base64,<?php echo $getsinhvien->HINHANH;  ?>" alt="">
                        </div>
                        <div class="name-menu"><?php echo $getsinhvien->HOTEN; ?></div>
                <?php
                    }else if(isset($_SESSION['BCS'])){
                ?>
                        <div>
                            <img class="img-avatar" src="data:image/png;base64,<?php echo $getsinhvien->HINHANH;  ?>" alt="">
                        </div>
                        <div class="name-menu"><?php echo $getsinhvien->HOTEN; ?></div>
                <?php
                    }else{
                ?>
                        <div class="setting-default">
                            <i class="fas fa-user-tie"></i>
                        </div>
                        <div class="name-menu setting-default">Tài khoản</div>
                <?php
                    }
                ?>
            </div>
        </div>
    </div>
    <div class="body" style="background-color: aliceblue;">
        <?php 
            require './center.php';   
        ?>
    </div>
    <div class="bottom" style="background-color: aliceblue;">
        
    </div>
    <!-- script -->
    <script src="./js/jquery-3.7.1.min.js"></script>
    <script src="./js/jquery.js"></script>
    <script src="./js/jquery-score.js"></script>
    <script src="./js/js.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://kit.fontawesome.com/f940b3aea4.js" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.10.377/pdf.min.js"></script>   
</body>
</html>