<?php 
    if(!isset($_SESSION['ADMIN']) && !isset($_SESSION['BCH'])){
        echo '<script>window.location.href = "index.php";</script>';
    }
    $idsv = $_GET['idsv'];
    $getsv = $sinhvien->SinhVienGetById($idsv);
?>
<div class="address-profile" style="margin-bottom: 20px;">
    <div>CẬP NHẬT SINH VIÊN</div>
</div>
<div class="previous" onclick="window.location.href='index.php?request=sinhvienView&idlop=<?php echo $getsv->ID_LOP; ?>';">
    <img width="30px" src="./images/back.png" alt="">
    Trở về
</div>
<form class="form-classification" name="form-classification" method="POST" enctype="multipart/form-data"
        action="./process/sinhvien/sinhvienAct.php?reqact=update&idsv=<?php echo $idsv; ?>">
    <div class="class-add">
        <div class="add-left">
            <div class="title-class">CẬP NHẬT THÔNG TIN SINH VIÊN : <?php echo $getsv->HOTEN; ?></div>
            <hr>
            <div class="input-class">
                <div>MSSV</div>
                <input required type="text" name="mssv" placeholder="Nhập mã số sinh viên" value="<?php echo $getsv->MASOSV; ?>">
            </div>
            <div class="input-class">
                <div>Họ Tên</div>
                <input required type="text" name="hoten" placeholder="Nhập họ tên" value="<?php echo $getsv->HOTEN; ?>">
            </div>
            <div class="input-class">
                <div>Ngày Sinh</div>
                <input required type="date" name="ngaysinh" value="<?php echo $getsv->NGAYSINH; ?>">
            </div>    
            <div class="input-class" style="margin-bottom: 20px;">
                <div>Giới Tính</div>
                <div style="display: flex; align-items: center;">        
                    <?php 
                        if($getsv->GIOITINH == 1){
                    ?>
                            <input id="nam" checked type="radio" name="gioitinh" value="nam">
                            <label for="nam">Nam</label>
                            <input id="nu" type="radio" name="gioitinh" value="nu">
                            <label for="nu">Nữ</label>
                    <?php
                        }
                        else{
                    ?>
                            <input id="nam"  type="radio" name="gioitinh" value="nam">
                            <label for="nam">Nam</label>
                            <input id="nu" checked type="radio" name="gioitinh" value="nu">
                            <label for="nu">Nữ</label>
                    <?php
                        }
                    ?>          
                    
                </div>
            </div>  
            <div class="input-class">
                <div>Địa Chỉ</div>
                <input required type="text" name="diachi" placeholder="Nhập địa chỉ" value="<?php echo $getsv->DIACHI; ?>">
            </div>
            <div class="input-class">
                <div>Số Điện Thoại</div>
                <input required type="text" name="sdt" placeholder="Nhập số điện thoại" value="<?php echo $getsv->SDT; ?>">
            </div> 
            <div class="input-class">
                <div>Email</div>
                <input required type="email" name="email" placeholder="Nhập Email" value="<?php echo $getsv->EMAIL; ?>">
            </div>  
            <div class="input-class">
                <div>Hình Ảnh</div>
                <label for="file-upload" class="custom-file-input">
                    Choose File
                    <input type="file" id="file-upload" name="file-upload">
                </label>
                <div class="file-name" id="file-name-display"></div>
                <img width="100px" src="data:image/png;base64,<?php echo $getsv->HINHANH; ?>" alt="">
            </div>       
        </div>
        <div class="add-right">
            <div class="button-save">
                <input type="submit" value="LƯU">
            </div>
            <div>
                <input type="reset" value="RESET">
            </div>
            <div>
                <button class="" onclick="window.location.href='index.php?request=sinhvienView&idlop=<?php echo $getsv->ID_LOP; ?>';" value="<?php echo $getsv->ID_LOP; ?>">HỦY</button>
            </div>    
        </div>
    </div>
</form>
