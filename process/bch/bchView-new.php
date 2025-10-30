<?php
    require './database/mangxahoiCls.php';
    $mxh = new MXH();
    $getAllBCH = $sinhvien->SinhVienGetByBCH();
?>

<style>
/* BCH Cards Grid */
.bch-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
    gap: var(--space-6);
    margin-bottom: var(--space-8);
}

/* BCH Card */
.bch-card {
    background: white;
    border-radius: var(--radius-xl);
    overflow: hidden;
    box-shadow: var(--shadow-md);
    border: 1px solid rgba(0, 0, 0, 0.05);
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
}

.bch-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.12);
}

.bch-card-header {
    background: linear-gradient(135deg, #1976d2 0%, #2196f3 50%, #42a5f5 100%);
    padding: var(--space-6) var(--space-6) var(--space-12);
    text-align: center;
    position: relative;
}

.bch-card-header::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -20%;
    width: 300px;
    height: 300px;
    background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, transparent 70%);
    border-radius: 50%;
}

.bch-avatar-wrapper {
    position: relative;
    display: inline-block;
    margin-top: var(--space-4);
}

.bch-avatar {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    border: 5px solid white;
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.2);
    object-fit: cover;
    position: relative;
    z-index: 1;
}

.bch-card-body {
    padding: var(--space-6);
    margin-top: -40px;
    position: relative;
    z-index: 2;
}

.bch-name {
    font-size: var(--text-xl);
    font-weight: var(--font-bold);
    color: var(--text-primary);
    margin-bottom: var(--space-2);
    text-align: center;
}

.bch-position {
    display: inline-block;
    background: linear-gradient(135deg, #1976d2 0%, #42a5f5 100%);
    color: white;
    padding: var(--space-2) var(--space-4);
    border-radius: var(--radius-full);
    font-size: var(--text-sm);
    font-weight: var(--font-semibold);
    margin: 0 auto var(--space-4);
    display: block;
    text-align: center;
    width: fit-content;
    margin-left: auto;
    margin-right: auto;
}

.bch-divider {
    text-align: center;
    color: var(--primary-500);
    margin: var(--space-4) 0;
    font-size: var(--text-xl);
}

.bch-contact-info {
    margin-bottom: var(--space-4);
}

.bch-email {
    display: flex;
    align-items: center;
    gap: var(--space-2);
    color: var(--text-secondary);
    font-size: var(--text-sm);
    text-decoration: none;
    padding: var(--space-2);
    border-radius: var(--radius-md);
    transition: all 0.2s ease;
    justify-content: center;
}

.bch-email:hover {
    background: var(--primary-50);
    color: var(--primary-600);
}

.bch-email svg {
    width: 16px;
    height: 16px;
}

.bch-social {
    display: flex;
    gap: var(--space-3);
    justify-content: center;
    margin-bottom: var(--space-4);
}

.bch-social-link {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
    text-decoration: none;
}

.bch-social-link.facebook {
    background: #1877f2;
    color: white;
}

.bch-social-link.instagram {
    background: linear-gradient(45deg, #f09433 0%, #e6683c 25%, #dc2743 50%, #cc2366 75%, #bc1888 100%);
    color: white;
}

.bch-social-link:hover {
    transform: translateY(-3px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
}

.bch-social-link svg {
    width: 20px;
    height: 20px;
}

.bch-contact-btn {
    width: 100%;
    padding: var(--space-3) var(--space-4);
    background: linear-gradient(135deg, #1976d2 0%, #42a5f5 100%);
    color: white;
    border: none;
    border-radius: var(--radius-lg);
    font-weight: var(--font-semibold);
    cursor: pointer;
    transition: all 0.3s ease;
    margin-bottom: var(--space-4);
}

.bch-contact-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 16px rgba(25, 118, 210, 0.3);
}

.bch-info-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: var(--space-3);
    padding: var(--space-4);
    background: var(--neutral-50);
    border-radius: var(--radius-lg);
    margin-bottom: var(--space-4);
}

.bch-info-item {
    text-align: center;
}

.bch-info-label {
    font-size: var(--text-xs);
    color: var(--text-secondary);
    text-transform: uppercase;
    font-weight: var(--font-semibold);
    margin-bottom: var(--space-1);
}

.bch-info-value {
    font-size: var(--text-sm);
    font-weight: var(--font-bold);
    color: var(--primary-600);
}

.bch-actions {
    display: flex;
    gap: var(--space-2);
}

.bch-actions button {
    flex: 1;
    padding: var(--space-2) var(--space-3);
    border-radius: var(--radius-md);
    font-size: var(--text-sm);
    font-weight: var(--font-medium);
    border: none;
    cursor: pointer;
    transition: all 0.2s ease;
}

.bch-edit-btn {
    background: var(--primary-50);
    color: var(--primary-600);
}

.bch-edit-btn:hover {
    background: var(--primary-100);
}

.bch-delete-btn {
    background: var(--error-50);
    color: var(--error-600);
}

.bch-delete-btn:hover {
    background: var(--error-100);
}

/* Empty State */
.empty-state {
    text-align: center;
    padding: var(--space-12);
}

.empty-state svg {
    width: 80px;
    height: 80px;
    color: var(--neutral-300);
    margin: 0 auto var(--space-4);
}

/* Responsive */
@media (max-width: 768px) {
    .bch-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<!-- Page Header -->
<div class="page-header">
    <div class="page-header-left">
        <h1 class="page-title">Ban Chấp Hành</h1>
        <p class="page-description">Danh sách Ban Chấp Hành Khoa Luật Dân Sự</p>
    </div>
    <div class="page-header-right">
        <?php if(isset($_SESSION['ADMIN'])): ?>
        <button class="btn btn-primary" data-modal="modalAddBCH">
            <i data-feather="user-plus"></i>
            <span>Thêm BCH</span>
        </button>
        <?php endif; ?>
    </div>
</div>

<!-- Stats -->
<div class="grid grid-cols-3 gap-4 mb-6">
    <div class="card">
        <div class="card-body">
            <div class="flex items-center gap-4">
                <div class="stat-icon bg-primary">
                    <i data-feather="users"></i>
                </div>
                <div>
                    <div class="text-sm text-secondary">Tổng thành viên</div>
                    <div class="text-2xl font-bold text-primary"><?php echo count($getAllBCH); ?></div>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="flex items-center gap-4">
                <div class="stat-icon bg-success">
                    <i data-feather="award"></i>
                </div>
                <div>
                    <div class="text-sm text-secondary">Đang hoạt động</div>
                    <div class="text-2xl font-bold text-primary"><?php echo count($getAllBCH); ?></div>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="flex items-center gap-4">
                <div class="stat-icon bg-warning">
                    <i data-feather="star"></i>
                </div>
                <div>
                    <div class="text-sm text-secondary">Nhiệm kỳ</div>
                    <div class="text-2xl font-bold text-primary">2024-2025</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- BCH Cards Grid -->
<?php if(count($getAllBCH) > 0): ?>
<div class="bch-grid">
    <?php foreach($getAllBCH as $bch):
        $getmxh = $mxh->MXHGetByIDSV($bch->ID_SV);
        $getlop = $lop->LopGetbyId($bch->ID_LOP);
    ?>
    <div class="bch-card">
        <div class="bch-card-header">
            <div class="bch-avatar-wrapper">
                <img src="data:image/png;base64,<?php echo $bch->HINHANH; ?>"
                     alt="<?php echo $bch->HOTEN; ?>"
                     class="bch-avatar">
            </div>
        </div>

        <div class="bch-card-body">
            <h3 class="bch-name"><?php echo $bch->HOTEN; ?></h3>
            <span class="bch-position"><?php echo $bch->CHUCVU; ?></span>

            <div class="bch-divider">◆ ◆ ◆</div>

            <div class="bch-contact-info">
                <a href="mailto:<?php echo $bch->EMAIL; ?>" class="bch-email">
                    <i data-feather="mail"></i>
                    <span><?php echo $bch->EMAIL; ?></span>
                </a>
            </div>

            <div class="bch-social">
                <a href="<?php echo $getmxh == null || empty($getmxh->LINKFACEBOOK) ? 'https://www.facebook.com/' : $getmxh->LINKFACEBOOK; ?>"
                   target="_blank"
                   class="bch-social-link facebook"
                   title="Facebook">
                    <i data-feather="facebook"></i>
                </a>
                <a href="<?php echo $getmxh == null || empty($getmxh->LINKINSTAGRAM) ? 'https://www.instagram.com/' : $getmxh->LINKINSTAGRAM; ?>"
                   target="_blank"
                   class="bch-social-link instagram"
                   title="Instagram">
                    <i data-feather="instagram"></i>
                </a>
            </div>

            <a href="<?php echo $getmxh == null || empty($getmxh->LINKFACEBOOK) ? 'https://www.facebook.com/' : $getmxh->LINKFACEBOOK; ?>"
               target="_blank">
                <button class="bch-contact-btn">
                    <i data-feather="message-circle"></i>
                    Liên hệ ngay
                </button>
            </a>

            <div class="bch-info-grid">
                <div class="bch-info-item">
                    <div class="bch-info-label">Khóa</div>
                    <div class="bch-info-value"><?php echo $getlop->KHOAHOC; ?></div>
                </div>
                <div class="bch-info-item">
                    <div class="bch-info-label">Lớp</div>
                    <div class="bch-info-value"><?php echo $getlop->TENLOP; ?></div>
                </div>
                <div class="bch-info-item">
                    <div class="bch-info-label">MSSV</div>
                    <div class="bch-info-value"><?php echo $bch->MASOSV; ?></div>
                </div>
            </div>

            <?php if(isset($_SESSION['ADMIN'])): ?>
            <div class="bch-actions">
                <button class="bch-edit-btn" onclick="editBCH(<?php echo $bch->ID_SV; ?>)">
                    <i data-feather="edit-2"></i>
                    Sửa
                </button>
                <button class="bch-delete-btn" onclick="deleteBCH(<?php echo $bch->ID_SV; ?>, '<?php echo addslashes($bch->HOTEN); ?>')">
                    <i data-feather="trash-2"></i>
                    Xóa
                </button>
            </div>
            <?php endif; ?>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<?php else: ?>
<!-- Empty State -->
<div class="card">
    <div class="empty-state">
        <i data-feather="users" style="width: 80px; height: 80px; color: var(--neutral-300); margin: 0 auto var(--space-4);"></i>
        <h3 class="text-xl font-semibold mb-2">Chưa có thành viên BCH</h3>
        <p class="text-secondary mb-6">Thêm thành viên Ban Chấp Hành để bắt đầu</p>
        <?php if(isset($_SESSION['ADMIN'])): ?>
        <button class="btn btn-primary" data-modal="modalAddBCH">
            <i data-feather="user-plus"></i>
            Thêm BCH
        </button>
        <?php endif; ?>
    </div>
</div>
<?php endif; ?>

<script>
// Initialize Feather Icons
feather.replace();

// Edit BCH
function editBCH(idSV) {
    window.location.href = 'index.php?request=bchUpdate&idsv=' + idSV;
}

// Delete BCH
function deleteBCH(idSV, name) {
    if(confirm(`Bạn có chắc muốn xóa "${name}" khỏi Ban Chấp Hành?`)) {
        window.location.href = './process/bch/bchAct.php?reqact=delete&idsv=' + idSV;
    }
}
</script>
