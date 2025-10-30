<?php 
    $idlop = $_GET['idlop'];
    $hocky = $_GET['hocky'];
    $namhoc = $_GET['namhoc'];

    require '../../database/bangdiemCls.php';
    require '../../database/sinhvienCls.php';
    require '../../database/lopCls.php';
    $bangdiem = new Bangdiem();
    $sinhvien = new Sinhvien();
    $lop = new Lop();

    $list_sinhvien = $sinhvien->SinhVienGetByIdLop($idlop);
    $getlop = $lop->LopGetByID($idlop);
    $count = 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>In Bảng Điểm Lớp <?php echo $getlop->TENLOP; ?></title>
    <link rel="shortcut icon" href="../../images/logodoan.png" type="image/x-icon">
    <link rel="stylesheet" href="../../css/style-print.css">
</head>
<body>
    <div class="print-one">
        <div class="one-print-left">
            <img src="../../images/logotruong.png" alt="logo" class="logo-print">
            <div>
                <p>TRƯỜNG ĐẠI HỌC LUẬT TP. HCM</p>
                <p>KHOA LUẬT DÂN SỰ</p>
            </div>
        </div>
        <div class="one-print-right">
            <p>CỘNG HÒA XÃ HỘI CHỦ NGHĨA VIỆT NAM</p>
            <p>Độc lập - Tự do - Hạnh phúc</p>
        </div>
    </div>
    <div class="print-two">KẾT QUẢ RÈN LUYỆN</div>
    <div class="print-three">
        <div>Học kỳ: <?php echo $hocky; ?> (<?php echo $namhoc; ?>)</div>
        <div>Lớp: <?php echo $getlop->TENLOP; ?></div>
        <div>Bậc đào tạo: Đại học</div>
    </div>
    <div class="print-four">
        <table class="table-print">
            <thead>
                <th>STT</th>
                <th>Mã Số SV</th>
                <th>Họ</th>
                <th>Tên</th>
                <th>Điểm</th>
                <th>Xếp Loại</th>
                <th>Ghi Chú</th>
                <th>Lớp</th>
            </thead>
            <tbody>
                <?php 
                    foreach($list_sinhvien as $sv){
                        $getbangdiem = $bangdiem->BangdiemGetbyIdSVAndNHAndHK($sv->ID_SV, $namhoc, $hocky);
     
                        $lastPos = strrpos($sv->HOTEN, ' ');
                        $ho = substr($sv->HOTEN, 0, $lastPos);
                        $ten = substr($sv->HOTEN, $lastPos + 1);
                ?>
                <tr>
                    <td><?php echo ++$count; ?></td>
                    <td><?php echo $sv->MASOSV; ?></td>
                    <td><?php echo $ho; ?></td>
                    <td><?php echo $ten;?></td>
                    <td><?php echo $getbangdiem != null ? ($getbangdiem->TONGDIEMKHOA != null ? $getbangdiem->TONGDIEMKHOA : "Chưa hoàn thành") : "Chưa hoàn thành"; ?></td>
                    <td>
                        <?php 
                            if($getbangdiem != null){
                                if($getbangdiem->TONGDIEMKHOA != null){
                                    if($getbangdiem->TONGDIEMKHOA >= 90){
                                        echo "Xuất sắc";
                                    }elseif($getbangdiem->TONGDIEMKHOA >= 80){
                                        echo "Giỏi";
                                    }elseif($getbangdiem->TONGDIEMKHOA >= 65){
                                        echo "Khá";
                                    }elseif($getbangdiem->TONGDIEMKHOA >= 50){
                                        echo "Trung bình";
                                    }else{
                                        echo "Yếu";
                                    }
                                }
                                else{
                                    echo "";
                                }
                            }
                            else{
                                echo "";
                            }
                        ?>
                    </td>
                    <td></td>
                    <td><?php echo $getlop->TENLOP; ?></td>
                </tr>
                <?php
                    }
                ?>
            </tbody>
        </table>
    </div>
    <div class="print-five">
        <div class="five-one">
            Lớp trưởng
        </div>
        <div class="five-two">
            Bí thư đoàn khoa
        </div>
        <div class="five-three">
            Cố vấn học tập
        </div>
        <div class="five-four">
            Khoa/Bộ môn
        </div>
    </div>
    <div class="print-six">
        TP Hồ Chí Minh, ngày &nbsp;&nbsp;&nbsp; tháng &nbsp;&nbsp;&nbsp; năm <?php echo date('Y'); ?>
    </div>
</body>
</html>