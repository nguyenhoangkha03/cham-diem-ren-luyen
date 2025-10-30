<?php
    if(!isset($_SESSION['ADMIN'])){
        echo '<script>window.location.href = "index.php";</script>';
    }
    require './database/quyenCls.php';
    $quyen = new Quyen();
    $list_taikhoan = $taikhoan->TaiKhoanGetAll();
    $getAllSV = $sinhvien->SinhvienGetAll();
?>

<style>
/* Account Management Styles */
.account-stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: var(--space-6);
    margin-bottom: var(--space-8);
}

.account-stat-card {
    background: white;
    border-radius: var(--radius-xl);
    padding: var(--space-6);
    box-shadow: var(--shadow-md);
    border: 1px solid rgba(0, 0, 0, 0.05);
    display: flex;
    align-items: center;
    gap: var(--space-4);
    transition: all 0.3s ease;
}

.account-stat-card:hover {
    transform: translateY(-4px);
    box-shadow: var(--shadow-lg);
}

.account-stat-icon {
    width: 60px;
    height: 60px;
    border-radius: var(--radius-xl);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.account-stat-icon.total {
    background: linear-gradient(135deg, #1976d2 0%, #42a5f5 100%);
}

.account-stat-icon.active {
    background: linear-gradient(135deg, #4caf50 0%, #81c784 100%);
}

.account-stat-icon.locked {
    background: linear-gradient(135deg, #f44336 0%, #e57373 100%);
}

.account-stat-icon svg {
    width: 28px;
    height: 28px;
    color: white;
}

.account-stat-content {
    flex: 1;
}

.account-stat-label {
    font-size: var(--text-sm);
    color: var(--text-secondary);
    margin-bottom: var(--space-1);
}

.account-stat-value {
    font-size: var(--text-2xl);
    font-weight: var(--font-bold);
    color: var(--text-primary);
}

/* Table Container */
.account-table-container {
    background: white;
    border-radius: var(--radius-xl);
    box-shadow: var(--shadow-md);
    overflow: hidden;
}

.account-table-header {
    padding: var(--space-6);
    border-bottom: 1px solid var(--neutral-200);
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: var(--space-4);
    flex-wrap: wrap;
}

.account-search {
    display: flex;
    align-items: center;
    gap: var(--space-3);
}

.account-search label {
    font-size: var(--text-sm);
    color: var(--text-secondary);
    white-space: nowrap;
}

.mySelect {
    min-width: 250px;
    padding: var(--space-2) var(--space-3);
    border: 1px solid var(--neutral-300);
    border-radius: var(--radius-md);
    font-size: var(--text-sm);
    background: white;
    cursor: pointer;
    transition: all 0.2s ease;
}

.mySelect:hover {
    border-color: var(--primary-500);
}

.mySelect:focus {
    outline: none;
    border-color: var(--primary-500);
    box-shadow: 0 0 0 3px rgba(25, 118, 210, 0.1);
}

/* Modern Table */
.modern-account-table {
    width: 100%;
    border-collapse: collapse;
}

.modern-account-table thead {
    background: linear-gradient(135deg, #f5f7fa 0%, #f0f2f5 100%);
}

.modern-account-table th {
    padding: var(--space-4) var(--space-4);
    text-align: left;
    font-size: var(--text-sm);
    font-weight: var(--font-semibold);
    color: var(--text-secondary);
    text-transform: uppercase;
    letter-spacing: 0.5px;
    white-space: nowrap;
}

.modern-account-table tbody tr {
    border-bottom: 1px solid var(--neutral-200);
    transition: all 0.2s ease;
}

.modern-account-table tbody tr:hover {
    background: var(--primary-50);
}

.modern-account-table td {
    padding: var(--space-4) var(--space-4);
    font-size: var(--text-sm);
    color: var(--text-primary);
    vertical-align: middle;
}

/* Status Badge */
.status-badge {
    display: inline-flex;
    align-items: center;
    gap: var(--space-2);
    padding: var(--space-1) var(--space-3);
    border-radius: var(--radius-full);
    font-size: var(--text-xs);
    font-weight: var(--font-semibold);
    white-space: nowrap;
}

.status-badge.active {
    background: var(--success-100);
    color: var(--success-700);
}

.status-badge.locked {
    background: var(--error-100);
    color: var(--error-700);
}

.status-badge svg {
    width: 14px;
    height: 14px;
}

/* Role Badge */
.role-badge {
    display: inline-flex;
    padding: var(--space-1) var(--space-3);
    border-radius: var(--radius-md);
    font-size: var(--text-xs);
    font-weight: var(--font-medium);
    white-space: nowrap;
}

.role-badge.admin {
    background: var(--primary-100);
    color: var(--primary-700);
}

.role-badge.bch {
    background: var(--warning-100);
    color: var(--warning-700);
}

.role-badge.bcs {
    background: var(--info-100);
    color: var(--info-700);
}

.role-badge.student {
    background: var(--neutral-100);
    color: var(--neutral-700);
}

/* Account Actions */
.account-actions {
    display: flex;
    gap: var(--space-2);
    align-items: center;
}

.account-action-btn {
    display: inline-flex;
    align-items: center;
    gap: var(--space-1);
    padding: var(--space-2) var(--space-3);
    border-radius: var(--radius-md);
    font-size: var(--text-xs);
    font-weight: var(--font-medium);
    border: none;
    cursor: pointer;
    transition: all 0.2s ease;
    white-space: nowrap;
}

.account-action-btn svg {
    width: 14px;
    height: 14px;
}

.account-action-btn.lock {
    background: var(--warning-50);
    color: var(--warning-700);
}

.account-action-btn.lock:hover {
    background: var(--warning-100);
}

.account-action-btn.unlock {
    background: var(--success-50);
    color: var(--success-700);
}

.account-action-btn.unlock:hover {
    background: var(--success-100);
}

.account-action-btn.edit {
    background: var(--primary-50);
    color: var(--primary-700);
}

.account-action-btn.edit:hover {
    background: var(--primary-100);
}

.account-action-btn.delete {
    background: var(--error-50);
    color: var(--error-700);
}

.account-action-btn.delete:hover {
    background: var(--error-100);
}

/* Empty State */
.empty-account-state {
    padding: var(--space-12);
    text-align: center;
}

.empty-account-state svg {
    width: 80px;
    height: 80px;
    color: var(--neutral-300);
    margin: 0 auto var(--space-4);
}

.empty-account-state h3 {
    font-size: var(--text-xl);
    font-weight: var(--font-semibold);
    color: var(--text-primary);
    margin-bottom: var(--space-2);
}

.empty-account-state p {
    color: var(--text-secondary);
    margin-bottom: var(--space-6);
}

/* Responsive */
@media (max-width: 1200px) {
    .modern-account-table {
        font-size: var(--text-xs);
    }

    .account-actions {
        flex-direction: column;
        align-items: flex-start;
    }
}

@media (max-width: 768px) {
    .account-stats {
        grid-template-columns: 1fr;
    }

    .account-table-header {
        flex-direction: column;
        align-items: stretch;
    }

    .mySelect {
        width: 100%;
    }
}
</style>

<!-- Page Header -->
<div class="page-header">
    <div class="page-header-left">
        <h1 class="page-title">Quản Lý Tài Khoản</h1>
        <p class="page-description">Quản lý tài khoản người dùng trong hệ thống</p>
    </div>
    <div class="page-header-right">
        <button class="btn btn-primary addnew-taikhoan">
            <i data-feather="user-plus"></i>
            <span>Cấp tài khoản</span>
        </button>
    </div>
</div>

<!-- Statistics -->
<div class="account-stats">
    <div class="account-stat-card">
        <div class="account-stat-icon total">
            <i data-feather="users"></i>
        </div>
        <div class="account-stat-content">
            <div class="account-stat-label">Tổng tài khoản</div>
            <div class="account-stat-value"><?php echo count($list_taikhoan); ?></div>
        </div>
    </div>

    <div class="account-stat-card">
        <div class="account-stat-icon active">
            <i data-feather="check-circle"></i>
        </div>
        <div class="account-stat-content">
            <div class="account-stat-label">Đang hoạt động</div>
            <div class="account-stat-value">
                <?php
                    $active = array_filter($list_taikhoan, fn($tk) => $tk->TRANGTHAI == 1);
                    echo count($active);
                ?>
            </div>
        </div>
    </div>

    <div class="account-stat-card">
        <div class="account-stat-icon locked">
            <i data-feather="lock"></i>
        </div>
        <div class="account-stat-content">
            <div class="account-stat-label">Bị khóa</div>
            <div class="account-stat-value">
                <?php
                    $locked = array_filter($list_taikhoan, fn($tk) => $tk->TRANGTHAI == 0);
                    echo count($locked);
                ?>
            </div>
        </div>
    </div>
</div>

<!-- Table Container -->
<div class="account-table-container">
    <div class="account-table-header">
        <div class="account-search">
            <label for="sinhvien">
                <i data-feather="search"></i>
                Tìm theo sinh viên:
            </label>
            <select name="selectSV" class="mySelect search-taikhoan" id="sinhvien">
                <option value="">-- Tất cả sinh viên --</option>
                <?php foreach($getAllSV as $sv): ?>
                    <option value="<?php echo $sv->ID_SV; ?>">
                        <?php echo $sv->MASOSV . " - " . $sv->HOTEN; ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>

    <?php if(count($list_taikhoan) > 0): ?>
    <table class="modern-account-table">
        <thead>
            <tr>
                <th style="width: 60px;">STT</th>
                <th>Username</th>
                <th>Sinh Viên</th>
                <th>Lớp</th>
                <th>Quyền</th>
                <th>Ngày Cấp</th>
                <th>Trạng Thái</th>
                <th style="text-align: center;">Thao Tác</th>
            </tr>
        </thead>
        <tbody>
        <?php
            $count = 0;
            foreach($list_taikhoan as $tk):
                $getsv = $sinhvien->SinhVienGetByIDTK($tk->ID_TK);
                $getquyen = $quyen->QuyenGetbyId($tk->ID_QUYEN);
                $getlop = null;
                if($getsv != null) {
                    $getlop = $lop->LopGetbyId($getsv->ID_LOP);
                }

                // Determine role class
                $roleClass = 'student';
                if($getquyen->TENQUYEN == 'ADMIN') $roleClass = 'admin';
                elseif($getquyen->TENQUYEN == 'BCH') $roleClass = 'bch';
                elseif($getquyen->TENQUYEN == 'BCS') $roleClass = 'bcs';
        ?>
            <tr>
                <td><?php echo ++$count; ?></td>
                <td>
                    <strong><?php echo $tk->USERNAME; ?></strong>
                </td>
                <td>
                    <?php if($getsv != null): ?>
                        <div style="display: flex; flex-direction: column; gap: 2px;">
                            <span style="font-weight: 500;"><?php echo $getsv->HOTEN; ?></span>
                            <span style="font-size: var(--text-xs); color: var(--text-secondary);">
                                <?php echo $getsv->MASOSV; ?>
                            </span>
                        </div>
                    <?php else: ?>
                        <span style="color: var(--text-secondary); font-style: italic;">Chưa gán</span>
                    <?php endif; ?>
                </td>
                <td>
                    <?php echo $getlop != null ? $getlop->TENLOP : '-'; ?>
                </td>
                <td>
                    <span class="role-badge <?php echo $roleClass; ?>">
                        <?php echo $getquyen->TENQUYEN; ?>
                    </span>
                </td>
                <td>
                    <?php echo date('d/m/Y', strtotime($tk->NGAYCAP)); ?>
                </td>
                <td>
                    <?php if($tk->TRANGTHAI == 1): ?>
                        <span class="status-badge active">
                            <i data-feather="check-circle"></i>
                            Hoạt động
                        </span>
                    <?php else: ?>
                        <span class="status-badge locked">
                            <i data-feather="lock"></i>
                            Bị khóa
                        </span>
                    <?php endif; ?>
                </td>
                <td>
                    <div class="account-actions" style="justify-content: center;">
                        <button class="account-action-btn <?php echo $tk->TRANGTHAI == 1 ? 'lock' : 'unlock'; ?> lock-taikhoan"
                                value="<?php echo $tk->ID_TK; ?>"
                                title="<?php echo $tk->TRANGTHAI == 1 ? 'Khóa tài khoản' : 'Mở khóa'; ?>">
                            <?php if($tk->TRANGTHAI == 1): ?>
                                <i data-feather="lock"></i>
                                <span>Khóa</span>
                            <?php else: ?>
                                <i data-feather="unlock"></i>
                                <span>Mở</span>
                            <?php endif; ?>
                        </button>

                        <button class="account-action-btn edit update-taikhoan"
                                value="<?php echo $tk->ID_TK; ?>"
                                title="Sửa thông tin">
                            <i data-feather="edit-2"></i>
                            <span>Sửa</span>
                        </button>

                        <button class="account-action-btn delete delete-taikhoan"
                                value="<?php echo $tk->ID_TK; ?>"
                                title="Xóa tài khoản">
                            <i data-feather="trash-2"></i>
                            <span>Xóa</span>
                        </button>
                    </div>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <?php else: ?>
    <!-- Empty State -->
    <div class="empty-account-state">
        <i data-feather="users" style="width: 80px; height: 80px; color: var(--neutral-300); margin: 0 auto var(--space-4);"></i>
        <h3>Chưa có tài khoản nào</h3>
        <p>Bắt đầu bằng cách cấp tài khoản cho sinh viên</p>
        <button class="btn btn-primary addnew-taikhoan">
            <i data-feather="user-plus"></i>
            Cấp tài khoản
        </button>
    </div>
    <?php endif; ?>
</div>

<script>
// Initialize Feather Icons
feather.replace();

// Select2 initialization
$(document).ready(function() {
    if($('.mySelect').length > 0) {
        $('.mySelect').select2({
            placeholder: "-- Tất cả sinh viên --",
            allowClear: true,
            width: '100%'
        });
    }
});
</script>
