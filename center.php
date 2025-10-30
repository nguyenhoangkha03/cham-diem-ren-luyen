<?php 
    if(isset($_GET["request"])){
        $request = $_GET['request'];
        switch($request){
            case 'lopView':
                require './process/lop/lopView-new.php';
                break;
            case 'lopAdd':
                require './process/lop/lopAdd.php';
                break;
            case 'lopUpdate':
                require './process/lop/lopUpdate.php';
                break;
            case 'sinhvienView':
                require './process/sinhvien/sinhvienView-new.php';
                break;
            case 'sinhvienAdd':
                require './process/sinhvien/sinhvienAdd.php';
                break;
            case 'sinhvienUpdate':
                require './process/sinhvien/sinhvienUpdate.php';
                break;
            case 'scoreView':
                require './process/bangdiem/bangdiemView-new.php';
                break;
            case 'bchView':
                require './process/bch/bchView-new.php';
                break;
            case 'bchAdd':
                require './process/bch/bchView.php';
                break;
            case 'bchAddNew':
                require './process/bch/bchAddNew.php';
                break;
            case 'bchUpdate':
                require './process/bch/bchUpdate.php';
                break;
            case 'vbhdView':
                require './process/vbhd/vbhdView-new.php';
                break;
            case 'profile':
                require './profile-new.php';
                break;
            case 'taikhoanView':
                require './process/taikhoan/taikhoanView-new.php';
                break; 
            case 'taikhoanAdd':
                require './process/taikhoan/taikhoanAdd.php';
                break; 
            case 'taikhoanUpdate':
                require './process/taikhoan/taikhoanUpdate.php';
                break;  
            case 'bcs-sinhvien':
                require './process/bangdiem/bcs_sinhvien.php';
                break;
            case 'bcsMark':
                require './process/bangdiem/bcs_cham.php';
                break;
            case 'managerScoreLop':
                require './process/diemmanager/lopmanager-new.php';
                break;
            case 'managerScoreSV':
                require './process/diemmanager/svmanager-new.php';
                break;
            case 'bchMark':
                require './process/diemmanager/bch_cham.php';
                break;
            case 'scoreOfSV':
                require './process/diemmanager/diemofsv-new.php';
                break;
            case 'scoreWatch':
                require './process/bangdiem/bangdiemWatch.php';
                break;
            case 'scoreViewMobile':
                require './process/bangdiem/bangdiemViewMobile.php';
                break;
            case 'scoreWatchMobile':
                require './process/bangdiem/bangdiemWatchMobile.php';
                break;
            default:
                require './default-new.php';
        }
    }
    else{
        require './default-new.php';
    }
?>