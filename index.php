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
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Hệ thống Chấm Điểm Rèn Luyện - Đoàn Khoa Luật Dân Sự">
    <meta name="author" content="Đoàn Khoa Luật Dân Sự">
    <meta name="theme-color" content="#1976d2">

    <title>Đoàn Khoa Luật Dân Sự - Hệ Thống Đánh Giá Điểm Rèn Luyện</title>

    <!-- Preconnect to Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <!-- Google Fonts: Inter & Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Poppins:wght@600;700;800&display=swap" rel="stylesheet">

    <!-- Feather Icons -->
    <script src="https://unpkg.com/feather-icons"></script>

    <!-- Favicon -->
    <link rel="shortcut icon" href="./images/logodoan.png" type="image/x-icon">

    <!-- CSS Files (New Architecture) -->
    <link rel="stylesheet" href="./css/new/reset.css?v=3">
    <link rel="stylesheet" href="./css/new/design-system.css?v=3">
    <link rel="stylesheet" href="./css/new/layout.css?v=3">
    <link rel="stylesheet" href="./css/new/components.css?v=3">

    <!-- MODAL SCROLL FIX - Must be after all CSS -->
    <style>
        .modal {
            position: fixed !important;
            top: 0 !important;
            left: 0 !important;
            width: 100% !important;
            height: 100vh !important;
            max-height: 100vh !important;
            overflow-y: auto !important;
            overflow-x: hidden !important;
            -webkit-overflow-scrolling: touch !important;
            display: none !important;
            align-items: center !important;
            justify-content: center !important;
            z-index: 9999 !important;
            padding: var(--space-4) !important;
        }
        
        .modal.active {
            display: flex !important;
        }
        
        .modal-backdrop {
            position: fixed !important;
            top: 0 !important;
            left: 0 !important;
            width: 100% !important;
            height: 100% !important;
            background: rgba(0, 0, 0, 0.5) !important;
            z-index: 9998 !important;
            pointer-events: all !important;
        }
        
        .modal-dialog {
            position: relative !important;
            margin: auto !important;
            max-width: 600px !important;
            width: 100% !important;
            pointer-events: all !important;
            z-index: 9999 !important;
        }
        
        .modal-content {
            background: white !important;
            border-radius: var(--radius-xl) !important;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3) !important;
            max-height: calc(100vh - var(--space-8)) !important;
            overflow-y: auto !important;
        }
        
        /* Fix for header overlap */
        body.modal-open {
            overflow: hidden !important;
        }
        
        body.modal-open .header {
            z-index: 9997 !important;
        }
        
        /* Responsive modal */
        @media (max-width: 768px) {
            .modal {
                padding: var(--space-2) !important;
            }
            
            .modal-dialog {
                max-width: 100% !important;
                margin: 0 !important;
            }
            
            .modal-content {
                max-height: calc(100vh - var(--space-4)) !important;
            }
        }
    </style>

    <!-- Prevent Sidebar Flash: Restore state BEFORE page renders -->
    <script>
        (function() {
            const isCollapsed = localStorage.getItem('sidebar-collapsed') === 'true';
            if (isCollapsed && window.innerWidth > 768) {
                document.documentElement.classList.add('sidebar-collapsed-init');
            }
        })();
    </script>

    <style>
    /* Apply collapsed state immediately to prevent flash */
    .sidebar-collapsed-init .sidebar {
        width: 80px;
    }
    .sidebar-collapsed-init .sidebar .nav-item > span {
        opacity: 0;
        visibility: hidden;
        width: 0;
        position: absolute;
    }
    .sidebar-collapsed-init .sidebar .nav-item {
        justify-content: center;
        padding: var(--space-4);
    }
    .sidebar-collapsed-init .sidebar .nav-item svg {
        width: 36px;
        height: 36px;
        color: var(--primary-600);
    }
    .sidebar-collapsed-init .main-content {
        margin-left: 80px;
    }
    </style>

    <style>
    /* Enhanced Header with Glassmorphism */
    .app-header {
        background: rgba(255, 255, 255, 0.85);
        backdrop-filter: blur(20px) saturate(180%);
        -webkit-backdrop-filter: blur(20px) saturate(180%);
        border-bottom: 1px solid rgba(25, 118, 210, 0.1);
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
    }

    /* Logo with gradient text */
    .logo-text {
        background: linear-gradient(135deg, #1976d2 0%, #42a5f5 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        font-weight: 800;
        letter-spacing: -0.5px;
    }

    /* Enhanced search box */
    .search-box {
        position: relative;
    }

    .search-input {
        background: rgba(255, 255, 255, 0.9);
        border: 2px solid transparent;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .search-input:hover {
        background: #fff;
        border-color: rgba(25, 118, 210, 0.2);
    }

    .search-input:focus {
        background: #fff;
        border-color: var(--primary-500);
        box-shadow: 0 0 0 4px rgba(25, 118, 210, 0.1);
        transform: translateY(-1px);
    }

    /* Enhanced Sidebar */
    .sidebar {
        background: linear-gradient(180deg, #ffffff 0%, #f8f9fa 100%);
        border-right: 1px solid rgba(25, 118, 210, 0.08);
        box-shadow: 2px 0 10px rgba(0, 0, 0, 0.02);
    }

    .nav-item {
        position: relative;
        overflow: hidden;
        margin: 2px 0;
    }

    .nav-item::before {
        content: '';
        position: absolute;
        left: 0;
        top: 50%;
        transform: translateY(-50%);
        width: 0;
        height: 60%;
        background: linear-gradient(90deg, var(--primary-500), var(--primary-400));
        border-radius: 0 4px 4px 0;
        transition: width 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .nav-item:hover::before {
        width: 4px;
    }

    .nav-item.active::before {
        width: 4px;
    }

    .nav-item.active {
        background: linear-gradient(90deg, rgba(25, 118, 210, 0.08) 0%, rgba(25, 118, 210, 0.02) 100%);
        color: var(--primary-700);
        font-weight: 600;
    }

    .nav-item svg {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .nav-item:hover svg,
    .nav-item.active svg {
        color: var(--primary-500);
        transform: scale(1.1);
    }

    /* User menu dropdown */
    .user-menu {
        position: relative;
        padding: 8px 12px;
        border-radius: 12px;
        background: rgba(255, 255, 255, 0.5);
        border: 1px solid rgba(25, 118, 210, 0.1);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        cursor: pointer;
    }

    .user-menu:hover {
        background: rgba(255, 255, 255, 0.9);
        border-color: rgba(25, 118, 210, 0.2);
        box-shadow: 0 4px 12px rgba(25, 118, 210, 0.1);
        transform: translateY(-1px);
    }

    /* Dropdown Menu */
    .user-dropdown {
        position: absolute;
        top: calc(100% + 8px);
        right: 0;
        min-width: 240px;
        background: white;
        border-radius: var(--radius-lg);
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
        border: 1px solid rgba(25, 118, 210, 0.1);
        opacity: 0;
        visibility: hidden;
        transform: translateY(-10px);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        z-index: 1000;
        overflow: hidden;
    }

    .user-menu.active .user-dropdown {
        opacity: 1;
        visibility: visible;
        transform: translateY(0);
    }

    .user-dropdown::before {
        content: '';
        position: absolute;
        top: -6px;
        right: 20px;
        width: 12px;
        height: 12px;
        background: white;
        border-left: 1px solid rgba(25, 118, 210, 0.1);
        border-top: 1px solid rgba(25, 118, 210, 0.1);
        transform: rotate(45deg);
    }

    .dropdown-header {
        padding: var(--space-4);
        border-bottom: 1px solid var(--border-color);
        background: linear-gradient(135deg, rgba(25, 118, 210, 0.05) 0%, rgba(66, 165, 245, 0.02) 100%);
    }

    .dropdown-user-info {
        display: flex;
        align-items: center;
        gap: var(--space-3);
    }

    .dropdown-user-avatar {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        border: 2px solid var(--primary-200);
    }

    .dropdown-user-details h4 {
        font-size: var(--text-sm);
        font-weight: var(--font-semibold);
        color: var(--text-primary);
        margin-bottom: 2px;
    }

    .dropdown-user-details p {
        font-size: var(--text-xs);
        color: var(--text-secondary);
    }

    .dropdown-menu {
        padding: var(--space-2);
    }

    .dropdown-item {
        display: flex;
        align-items: center;
        gap: var(--space-3);
        padding: var(--space-3) var(--space-4);
        border-radius: var(--radius-md);
        color: var(--text-primary);
        text-decoration: none;
        font-size: var(--text-sm);
        transition: all 0.2s ease;
    }

    .dropdown-item:hover {
        background: var(--primary-50);
        color: var(--primary-600);
    }

    .dropdown-item svg {
        width: 18px;
        height: 18px;
        color: var(--text-secondary);
    }

    .dropdown-item:hover svg {
        color: var(--primary-500);
    }

    .dropdown-divider {
        height: 1px;
        background: var(--border-color);
        margin: var(--space-2) 0;
    }

    .dropdown-item.danger:hover {
        background: var(--error-50);
        color: var(--error-600);
    }

    .dropdown-item.danger:hover svg {
        color: var(--error-500);
    }

    .user-avatar {
        border: 2px solid var(--primary-200);
        box-shadow: 0 2px 8px rgba(25, 118, 210, 0.15);
        transition: all 0.3s ease;
    }

    .user-menu:hover .user-avatar {
        border-color: var(--primary-400);
        box-shadow: 0 4px 12px rgba(25, 118, 210, 0.25);
    }

    /* Icon buttons with ripple effect */
    .icon-btn {
        position: relative;
        overflow: hidden;
        border-radius: 10px;
        background: rgba(255, 255, 255, 0.5);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .icon-btn:hover {
        background: rgba(25, 118, 210, 0.08);
        transform: translateY(-2px);
    }

    .icon-btn:active {
        transform: translateY(0);
    }

    /* Badge dot animation */
    .badge-dot {
        animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        box-shadow: 0 0 0 0 rgba(244, 67, 54, 0.7);
    }

    @keyframes pulse {
        0%, 100% {
            box-shadow: 0 0 0 0 rgba(244, 67, 54, 0.7);
        }
        50% {
            box-shadow: 0 0 0 4px rgba(244, 67, 54, 0);
        }
    }

    /* Main content with gradient background */
    .main-content {
        background: linear-gradient(135deg, #f5f7fa 0%, #f8f9fa 50%, #e3f2fd 100%);
        min-height: calc(100vh - var(--header-height));
        position: relative;
    }

    .main-content::before {
        content: '';
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        height: 400px;
        background: radial-gradient(ellipse at top, rgba(25, 118, 210, 0.05) 0%, transparent 70%);
        pointer-events: none;
        z-index: 0;
    }

    .main-content > * {
        position: relative;
        z-index: 1;
    }

    /* Smooth page transitions */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .page-content > * {
        animation: fadeInUp 0.5s cubic-bezier(0.4, 0, 0.2, 1);
    }

    /* Enhanced scrollbar */
    ::-webkit-scrollbar {
        width: 8px;
        height: 8px;
    }

    ::-webkit-scrollbar-track {
        background: rgba(0, 0, 0, 0.02);
    }

    ::-webkit-scrollbar-thumb {
        background: linear-gradient(180deg, #90caf9 0%, #64b5f6 100%);
        border-radius: 10px;
    }

    ::-webkit-scrollbar-thumb:hover {
        background: linear-gradient(180deg, #64b5f6 0%, #42a5f5 100%);
    }

    /* Mobile optimizations */
    @media (max-width: 768px) {
        .sidebar {
            box-shadow: 8px 0 24px rgba(0, 0, 0, 0.1);
            background: #ffffff !important;
        }

        /* Ensure nav items are visible on mobile */
        .sidebar .nav-item {
            background-color: transparent !important;
        }

        .sidebar .nav-item:hover {
            background-color: rgba(25, 118, 210, 0.08) !important;
        }

        .sidebar .nav-item.active {
            background: linear-gradient(90deg, rgba(25, 118, 210, 0.12) 0%, rgba(25, 118, 210, 0.04) 100%) !important;
        }

        .sidebar-nav,
        .sidebar-footer {
            background-color: transparent !important;
        }
    }

    /* Loading animation */
    .page-loader {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: linear-gradient(90deg, var(--primary-500), var(--secondary-500), var(--primary-500));
        background-size: 200% 100%;
        animation: loading 1.5s ease-in-out infinite;
        z-index: 9999;
        opacity: 0;
        transition: opacity 0.3s;
    }

    .page-loader.active {
        opacity: 1;
    }

    @keyframes loading {
        0% { background-position: 200% 0; }
        100% { background-position: -200% 0; }
    }
    </style>
</head>
<body>
    <!-- Page Loader -->
    <div class="page-loader"></div>

    <!-- Header -->
    <header class="app-header">
        <div class="header-left">
            <button class="sidebar-toggle" aria-label="Toggle sidebar" id="sidebarToggle">
                <i data-feather="menu"></i>
            </button>
            <a href="index.php" class="logo">
                <img src="./images/logodoan.png" alt="Logo Đoàn Khoa" class="logo-img">
                <span class="logo-text">ĐKLĐS</span>
            </a>
        </div>

        <div class="header-center">
            <div class="search-box">
                <i data-feather="search" class="search-icon"></i>
                <input type="search" placeholder="Tìm kiếm sinh viên, lớp..." class="search-input">
            </div>
        </div>

        <div class="header-right">
            <button class="icon-btn" title="Thông báo">
                <i data-feather="bell"></i>
                <span class="badge-dot"></span>
            </button>

            <?php if($getsinhvien != null): ?>
            <div class="user-menu" id="userMenu">
                <img src="data:image/png;base64,<?php echo $getsinhvien->HINHANH; ?>"
                     alt="Avatar"
                     class="user-avatar">
                <div class="user-info">
                    <span class="user-name"><?php echo $getsinhvien->HOTEN; ?></span>
                    <span class="user-role">
                        <?php
                        if(isset($_SESSION['ADMIN'])) echo 'Quản trị viên';
                        else if(isset($_SESSION['BCH'])) echo 'Ban chấp hành';
                        else if(isset($_SESSION['BCS'])) echo 'Ban cán sự';
                        else echo 'Sinh viên';
                        ?>
                    </span>
                </div>
                <i data-feather="chevron-down" class="dropdown-icon"></i>

                <!-- Dropdown Menu -->
                <div class="user-dropdown">
                    <div class="dropdown-header">
                        <div class="dropdown-user-info">
                            <img src="data:image/png;base64,<?php echo $getsinhvien->HINHANH; ?>"
                                 alt="Avatar"
                                 class="dropdown-user-avatar">
                            <div class="dropdown-user-details">
                                <h4><?php echo $getsinhvien->HOTEN; ?></h4>
                                <p><?php echo $getsinhvien->EMAIL; ?></p>
                            </div>
                        </div>
                    </div>

                    <div class="dropdown-menu">
                        <a href="index.php?request=profile" class="dropdown-item">
                            <i data-feather="user"></i>
                            <span>Hồ sơ cá nhân</span>
                        </a>
                        <a href="index.php?request=scoreView" class="dropdown-item">
                            <i data-feather="clipboard"></i>
                            <span>Bảng điểm của tôi</span>
                        </a>
                        <?php if(isset($_SESSION['ADMIN'])): ?>
                        <a href="index.php?request=taikhoanView" class="dropdown-item">
                            <i data-feather="shield"></i>
                            <span>Quản lý tài khoản</span>
                        </a>
                        <?php endif; ?>
                        <div class="dropdown-divider"></div>
                        <a href="index.php" class="dropdown-item">
                            <i data-feather="settings"></i>
                            <span>Cài đặt</span>
                        </a>
                        <a href="./process/taikhoan/taikhoanAct.php?reqact=logout" class="dropdown-item danger">
                            <i data-feather="log-out"></i>
                            <span>Đăng xuất</span>
                        </a>
                    </div>
                </div>
            </div>
            <?php else: ?>
            <a href="./login/index.php" class="btn btn-primary btn-sm">
                <i data-feather="log-in"></i>
                <span>Đăng nhập</span>
            </a>
            <?php endif; ?>
        </div>
    </header>

    <div class="app-layout">
        <!-- Sidebar -->
        <aside class="sidebar" id="sidebar">
            <nav class="sidebar-nav">
                <!-- Trang chủ - TẤT CẢ -->
                <a href="index.php" class="nav-item active" title="Trang chủ">
                    <i data-feather="home"></i>
                    <span>Trang chủ</span>
                </a>

                <!-- QUẢN LÝ - Chỉ ADMIN & BCH -->
                <?php if(isset($_SESSION['ADMIN']) || isset($_SESSION['BCH'])): ?>
                <div class="nav-divider"><span>Quản lý</span></div>
                
                <a href="index.php?request=lopView" class="nav-item" title="Quản lý lớp">
                    <i data-feather="users"></i>
                    <span>Quản lý lớp</span>
                </a>

                <a href="index.php?request=sinhvienView" class="nav-item" title="Quản lý sinh viên">
                    <i data-feather="user"></i>
                    <span>Quản lý sinh viên</span>
                </a>

                <a href="index.php?request=managerScoreLop" class="nav-item" title="Quản lý điểm lớp">
                    <i data-feather="edit-3"></i>
                    <span>Quản lý điểm</span>
                </a>
                <?php endif; ?>

                <!-- ĐIỂM RÈN LUYỆN - TẤT CẢ -->
                <div class="nav-divider"><span>Điểm rèn luyện</span></div>
                
                <a href="index.php?request=scoreView" class="nav-item" title="Bảng điểm">
                    <i data-feather="clipboard"></i>
                    <span><?php echo isset($_SESSION['STUDENT']) ? 'Bảng điểm của tôi' : 'Bảng điểm'; ?></span>
                </a>

                <!-- Chấm điểm lớp - Chỉ BCS -->
                <?php if(isset($_SESSION['BCS'])): ?>
                <a href="index.php?request=bcs-sinhvien&idlop=<?php echo $getsinhvien->ID_LOP; ?>" class="nav-item" title="Chấm điểm lớp">
                    <i data-feather="check-square"></i>
                    <span>Chấm điểm lớp</span>
                </a>
                <?php endif; ?>

                <!-- THÔNG TIN - TẤT CẢ -->
                <div class="nav-divider"><span>Thông tin</span></div>

                <a href="index.php?request=bchView" class="nav-item" title="Ban chấp hành">
                    <i data-feather="award"></i>
                    <span>Ban chấp hành</span>
                </a>

                <a href="index.php?request=vbhdView" class="nav-item" title="Hoạt động">
                    <i data-feather="image"></i>
                    <span>Hoạt động</span>
                </a>

                <!-- HỆ THỐNG - Chỉ ADMIN -->
                <?php if(isset($_SESSION['ADMIN'])): ?>
                <div class="nav-divider"><span>Hệ thống</span></div>
                
                <a href="index.php?request=taikhoanView" class="nav-item" title="Tài khoản">
                    <i data-feather="shield"></i>
                    <span>Tài khoản</span>
                </a>
                <?php endif; ?>
            </nav>

            <div class="sidebar-footer">
                <?php if($getsinhvien != null): ?>
                <a href="index.php?request=profile" class="nav-item" title="Cài đặt">
                    <i data-feather="settings"></i>
                    <span>Cài đặt</span>
                </a>
                <a href="./process/taikhoan/taikhoanAct.php?reqact=logout" class="nav-item" title="Đăng xuất">
                    <i data-feather="log-out"></i>
                    <span>Đăng xuất</span>
                </a>
                <?php endif; ?>
            </div>
        </aside>

        <!-- Sidebar Overlay (Mobile) -->
        <div class="sidebar-overlay" id="sidebarOverlay"></div>

        <!-- Main Content -->
        <main class="main-content">
            <?php
                require './center.php';
            ?>
        </main>
    </div>

    <!-- Scripts -->
    <script>
        // Initialize Feather Icons immediately (before app.js loads)
        if(typeof feather !== 'undefined') {
            feather.replace();
        }
        
        // Global Modal Management (runs on every page)
        document.addEventListener('DOMContentLoaded', function() {
            // Ensure all modals are closed on page load
            document.querySelectorAll('.modal').forEach(modal => {
                modal.classList.remove('active');
            });
            document.body.classList.remove('modal-open');
            
            console.log('Global modal manager loaded');
        });
    </script>

    <!-- App JavaScript -->
    <script src="./js/app.js"></script>
</body>
</html>
