<?php
    if(!isset($_SESSION['ADMIN']) && !isset($_SESSION['BCH']) && !isset($_SESSION['STUDENT']) && !isset($_SESSION['BCS'])){
        echo '<script>window.location.href = "index.php";</script>';
        exit;
    }

    // Get account info
    $taikhoan_info = $taikhoan->TaiKhoanGetByUsername($username);
?>

<!-- Page Header -->
<div class="page-header">
    <div class="page-header-left">
        <h1 class="page-title">Hồ sơ cá nhân</h1>
        <p class="page-description">Thông tin tài khoản của bạn</p>
    </div>
    <div class="page-header-right">
        <button class="btn btn-outline" onclick="window.history.back()">
            <i data-feather="arrow-left"></i>
            <span>Quay lại</span>
        </button>
    </div>
</div>

<!-- Profile Layout -->
<div class="grid grid-cols-3 gap-6">
    <!-- Left Sidebar - Profile Card -->
    <div class="card">
        <div class="card-body text-center">
            <!-- Avatar -->
            <div class="relative inline-block mb-4">
                <img
                    src="data:image/png;base64,<?php echo $getsinhvien->HINHANH; ?>"
                    alt="Avatar"
                    class="profile-avatar-large"
                >
                <?php if(isset($_SESSION['ADMIN']) || isset($_SESSION['BCH'])): ?>
                <div class="absolute bottom-0 right-0">
                    <span class="badge badge-warning" style="font-size: 10px;">
                        <i data-feather="star"></i>
                        <?php
                        if(isset($_SESSION['ADMIN'])) echo 'Admin';
                        else if(isset($_SESSION['BCH'])) echo 'BCH';
                        ?>
                    </span>
                </div>
                <?php endif; ?>
            </div>

            <!-- Name -->
            <h2 class="text-2xl font-bold mb-2"><?php echo htmlspecialchars($getsinhvien->HOTEN); ?></h2>
            <p class="text-secondary mb-4"><?php echo $getsinhvien->MASOSV; ?></p>

            <!-- Badge -->
            <div class="flex justify-center gap-2 mb-6">
                <span class="badge badge-primary">
                    <?php echo $getlop->TENLOP; ?>
                </span>
                <?php if($getsinhvien->ISBCH): ?>
                <span class="badge badge-warning">
                    <i data-feather="star"></i>
                    <?php echo $getsinhvien->CHUCVU ?? 'BCH'; ?>
                </span>
                <?php endif; ?>
            </div>

            <!-- Stats -->
            <div class="divider"></div>
            <div class="profile-stats">
                <div>
                    <div class="stat-value">
                        <?php
                        $myScores = $bangdiem->BangdiemGetbyIdSV($getsinhvien->ID_SV);
                        $avgScore = 0;
                        $count = 0;
                        foreach($myScores as $s) {
                            if($s->TONGDIEMKHOA > 0) {
                                $avgScore += $s->TONGDIEMKHOA;
                                $count++;
                            }
                        }
                        echo $count > 0 ? round($avgScore / $count, 1) : '-';
                        ?>
                    </div>
                    <div class="stat-label">Điểm TB</div>
                </div>
                <div>
                    <div class="stat-value"><?php echo count($myScores); ?></div>
                    <div class="stat-label">Học kỳ</div>
                </div>
            </div>

            <div class="divider"></div>

            <!-- Actions -->
            <div class="flex flex-col gap-2 mt-6">
                <button class="btn btn-primary w-full" onclick="toggleEditMode()">
                    <i data-feather="edit"></i>
                    <span>Chỉnh sửa</span>
                </button>
                <button class="btn btn-outline w-full" data-modal="modalChangePassword">
                    <i data-feather="lock"></i>
                    <span>Đổi mật khẩu</span>
                </button>
                <button class="btn btn-outline w-full" onclick="logout()">
                    <i data-feather="log-out"></i>
                    <span>Đăng xuất</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Right Content - Tabs -->
    <div class="col-span-2">
        <!-- Tabs -->
        <div class="tabs-container mb-6">
            <div class="tabs">
                <button class="tab active" data-tab="info" onclick="switchTab('info')">
                    <i data-feather="user"></i>
                    Thông tin cá nhân
                </button>
                <button class="tab" data-tab="account" onclick="switchTab('account')">
                    <i data-feather="settings"></i>
                    Tài khoản
                </button>
                <button class="tab" data-tab="history" onclick="switchTab('history')">
                    <i data-feather="clock"></i>
                    Lịch sử điểm
                </button>
            </div>
        </div>

        <!-- Tab Content: Personal Info -->
        <div class="tab-content active" id="tab-info">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Thông tin sinh viên</h3>
                    <button class="btn btn-ghost btn-sm" id="btnEditToggle" onclick="toggleEditMode()">
                        <i data-feather="edit"></i>
                        Chỉnh sửa
                    </button>
                </div>
                <div class="card-body">
                    <form id="formUpdateProfile">
                        <div class="grid grid-cols-2 gap-4">
                            <div class="form-group">
                                <label class="form-label">MSSV</label>
                                <input
                                    type="text"
                                    class="form-control"
                                    value="<?php echo $getsinhvien->MASOSV; ?>"
                                    readonly
                                >
                            </div>

                            <div class="form-group">
                                <label class="form-label">Họ và tên</label>
                                <input
                                    type="text"
                                    name="hoten"
                                    class="form-control editable-field"
                                    value="<?php echo htmlspecialchars($getsinhvien->HOTEN); ?>"
                                    readonly
                                >
                            </div>

                            <div class="form-group">
                                <label class="form-label">Ngày sinh</label>
                                <input
                                    type="date"
                                    name="ngaysinh"
                                    class="form-control editable-field"
                                    value="<?php echo $getsinhvien->NGAYSINH; ?>"
                                    readonly
                                >
                            </div>

                            <div class="form-group">
                                <label class="form-label">Giới tính</label>
                                <select name="gioitinh" class="form-select editable-field" disabled>
                                    <option value="1" <?php echo $getsinhvien->GIOITINH == 1 ? 'selected' : ''; ?>>Nam</option>
                                    <option value="0" <?php echo $getsinhvien->GIOITINH == 0 ? 'selected' : ''; ?>>Nữ</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Số điện thoại</label>
                                <input
                                    type="tel"
                                    name="sdt"
                                    class="form-control editable-field"
                                    value="<?php echo $getsinhvien->SDT; ?>"
                                    readonly
                                >
                            </div>

                            <div class="form-group">
                                <label class="form-label">Email</label>
                                <input
                                    type="email"
                                    name="email"
                                    class="form-control editable-field"
                                    value="<?php echo $getsinhvien->EMAIL; ?>"
                                    readonly
                                >
                            </div>

                            <div class="form-group" style="grid-column: span 2;">
                                <label class="form-label">Địa chỉ</label>
                                <textarea
                                    name="diachi"
                                    class="form-control editable-field"
                                    rows="2"
                                    readonly
                                ><?php echo $getsinhvien->DIACHI; ?></textarea>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Lớp</label>
                                <input
                                    type="text"
                                    class="form-control"
                                    value="<?php echo $getlop->TENLOP; ?>"
                                    readonly
                                >
                            </div>

                            <?php if($getsinhvien->ISBCH): ?>
                            <div class="form-group">
                                <label class="form-label">Chức vụ</label>
                                <input
                                    type="text"
                                    class="form-control"
                                    value="<?php echo $getsinhvien->CHUCVU; ?>"
                                    readonly
                                >
                            </div>
                            <?php endif; ?>
                        </div>

                        <div class="edit-actions" style="display: none; margin-top: var(--space-6);">
                            <button type="button" class="btn btn-outline" onclick="cancelEdit()">
                                <i data-feather="x"></i>
                                Hủy
                            </button>
                            <button type="submit" class="btn btn-primary">
                                <i data-feather="save"></i>
                                Lưu thay đổi
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Tab Content: Account -->
        <div class="tab-content" id="tab-account">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Thông tin tài khoản</h3>
                </div>
                <div class="card-body">
                    <div class="space-y-4">
                        <div class="flex items-center justify-between p-4 bg-neutral-50 rounded-lg">
                            <div>
                                <div class="font-semibold">Tên đăng nhập</div>
                                <div class="text-sm text-secondary"><?php echo $username; ?></div>
                            </div>
                            <span class="badge badge-primary">
                                <?php
                                if(isset($_SESSION['ADMIN'])) echo 'Admin';
                                else if(isset($_SESSION['BCH'])) echo 'Ban chấp hành';
                                else if(isset($_SESSION['BCS'])) echo 'Ban cán sự';
                                else echo 'Sinh viên';
                                ?>
                            </span>
                        </div>

                        <div class="flex items-center justify-between p-4 bg-neutral-50 rounded-lg">
                            <div>
                                <div class="font-semibold">Mật khẩu</div>
                                <div class="text-sm text-secondary">••••••••</div>
                            </div>
                            <button class="btn btn-outline btn-sm" data-modal="modalChangePassword">
                                <i data-feather="edit"></i>
                                Đổi mật khẩu
                            </button>
                        </div>

                        <div class="flex items-center justify-between p-4 bg-neutral-50 rounded-lg">
                            <div>
                                <div class="font-semibold">Trạng thái tài khoản</div>
                                <div class="text-sm text-secondary">
                                    <?php echo $taikhoan_info->TRANGTHAI == 1 ? 'Đang hoạt động' : 'Bị khóa'; ?>
                                </div>
                            </div>
                            <span class="badge <?php echo $taikhoan_info->TRANGTHAI == 1 ? 'badge-success' : 'badge-error'; ?>">
                                <i data-feather="<?php echo $taikhoan_info->TRANGTHAI == 1 ? 'check' : 'x'; ?>"></i>
                                <?php echo $taikhoan_info->TRANGTHAI == 1 ? 'Hoạt động' : 'Khóa'; ?>
                            </span>
                        </div>

                        <div class="flex items-center justify-between p-4 bg-neutral-50 rounded-lg">
                            <div>
                                <div class="font-semibold">Ngày cấp tài khoản</div>
                                <div class="text-sm text-secondary">
                                    <?php echo date('d/m/Y', strtotime($taikhoan_info->NGAYCAP)); ?>
                                </div>
                            </div>
                            <i data-feather="calendar" class="text-secondary"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tab Content: Score History -->
        <div class="tab-content" id="tab-history">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Lịch sử điểm rèn luyện</h3>
                    <button class="btn btn-outline btn-sm" onclick="exportHistory()">
                        <i data-feather="download"></i>
                        Xuất PDF
                    </button>
                </div>
                <div class="card-body">
                    <?php
                    $myScores = $bangdiem->BangdiemGetbyIdSV($getsinhvien->ID_SV);
                    if(count($myScores) > 0):
                    ?>
                    <div class="space-y-4">
                        <?php foreach($myScores as $score):
                            $scoreValue = $score->TONGDIEMKHOA ?? 0;
                        ?>
                        <div class="flex items-center justify-between p-4 border border-neutral-300 rounded-lg hover:bg-neutral-50 transition">
                            <div class="flex items-center gap-4">
                                <div class="stat-icon <?php echo $scoreValue >= 80 ? 'bg-success' : 'bg-info'; ?>" style="width: 48px; height: 48px;">
                                    <i data-feather="award"></i>
                                </div>
                                <div>
                                    <div class="font-semibold">
                                        Học kỳ <?php echo $score->HOCKY; ?> - <?php echo $score->NAMHOC; ?>
                                    </div>
                                    <div class="text-sm text-secondary">
                                        <?php echo date('d/m/Y', strtotime($score->TUNGAY)); ?> -
                                        <?php echo date('d/m/Y', strtotime($score->DENNGAY)); ?>
                                    </div>
                                </div>
                            </div>
                            <div class="flex items-center gap-4">
                                <div class="text-right">
                                    <div class="text-3xl font-bold <?php echo $scoreValue > 0 ? '' : 'text-disabled'; ?>">
                                        <?php echo $scoreValue > 0 ? $scoreValue : '-'; ?>
                                    </div>
                                    <?php if($scoreValue > 0): ?>
                                    <span class="badge <?php
                                        if($scoreValue >= 90) echo 'badge-success';
                                        else if($scoreValue >= 80) echo 'badge-info';
                                        else if($scoreValue >= 65) echo 'badge-warning';
                                        else echo 'badge-error';
                                    ?>">
                                        <?php
                                        if($scoreValue >= 90) echo 'Xuất sắc';
                                        else if($scoreValue >= 80) echo 'Tốt';
                                        else if($scoreValue >= 65) echo 'Khá';
                                        else echo 'Trung bình';
                                        ?>
                                    </span>
                                    <?php endif; ?>
                                </div>
                                <button class="btn btn-icon" onclick="viewDetail(<?php echo $score->ID_BD; ?>)">
                                    <i data-feather="eye"></i>
                                </button>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php else: ?>
                    <div class="text-center py-8">
                        <i data-feather="inbox" class="w-16 h-16 text-neutral-400 mx-auto mb-3"></i>
                        <p class="text-secondary">Chưa có lịch sử điểm</p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Change Password -->
<div class="modal" id="modalChangePassword">
    <div class="modal-backdrop"></div>
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="./process/taikhoan/taikhoanAct.php?reqact=changePassword" method="POST" id="formChangePassword">
                <div class="modal-header">
                    <h3 class="modal-title">Đổi mật khẩu</h3>
                    <button type="button" class="modal-close" data-dismiss="modal">
                        <i data-feather="x"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label">Mật khẩu hiện tại <span class="required">*</span></label>
                        <input
                            type="password"
                            name="passOld"
                            class="form-control"
                            placeholder="Nhập mật khẩu hiện tại"
                            required
                        >
                    </div>
                    <div class="form-group">
                        <label class="form-label">Mật khẩu mới <span class="required">*</span></label>
                        <input
                            type="password"
                            name="passNew"
                            id="passNew"
                            class="form-control"
                            placeholder="Nhập mật khẩu mới"
                            required
                            minlength="6"
                        >
                        <span class="form-help">Mật khẩu phải có ít nhất 6 ký tự</span>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Xác nhận mật khẩu mới <span class="required">*</span></label>
                        <input
                            type="password"
                            id="passConfirm"
                            class="form-control"
                            placeholder="Nhập lại mật khẩu mới"
                            required
                        >
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline" data-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-primary">
                        <i data-feather="lock"></i>
                        Đổi mật khẩu
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
feather.replace();

// Switch tabs
function switchTab(tabName) {
    // Remove active class from all tabs
    document.querySelectorAll('.tab').forEach(tab => tab.classList.remove('active'));
    document.querySelectorAll('.tab-content').forEach(content => content.classList.remove('active'));

    // Add active class to selected tab
    document.querySelector(`[data-tab="${tabName}"]`).classList.add('active');
    document.getElementById(`tab-${tabName}`).classList.add('active');

    feather.replace();
}

// Toggle edit mode
let isEditMode = false;
function toggleEditMode() {
    isEditMode = !isEditMode;
    const fields = document.querySelectorAll('.editable-field');
    const editActions = document.querySelector('.edit-actions');
    const btnEdit = document.getElementById('btnEditToggle');

    fields.forEach(field => {
        if(field.tagName === 'SELECT') {
            field.disabled = !isEditMode;
        } else {
            field.readOnly = !isEditMode;
        }
        if(isEditMode) {
            field.style.backgroundColor = 'var(--bg-surface)';
        } else {
            field.style.backgroundColor = 'var(--neutral-100)';
        }
    });

    editActions.style.display = isEditMode ? 'flex' : 'none';
    editActions.style.justifyContent = 'flex-end';
    editActions.style.gap = 'var(--space-3)';

    btnEdit.innerHTML = isEditMode
        ? '<i data-feather="x"></i> Hủy'
        : '<i data-feather="edit"></i> Chỉnh sửa';

    feather.replace();
}

function cancelEdit() {
    toggleEditMode();
    // Reload page to reset values
    location.reload();
}

// Validate password
document.getElementById('formChangePassword')?.addEventListener('submit', function(e) {
    const passNew = document.getElementById('passNew').value;
    const passConfirm = document.getElementById('passConfirm').value;

    if(passNew !== passConfirm) {
        e.preventDefault();
        App.showToast('Mật khẩu xác nhận không khớp', 'error');
    }
});

// Functions
function logout() {
    if(confirm('Bạn có chắc muốn đăng xuất?')) {
        window.location.href = './process/taikhoan/taikhoanAct.php?reqact=logout';
    }
}

function viewDetail(idbd) {
    window.location.href = 'index.php?request=scoreWatch&idbd=' + idbd;
}

function exportHistory() {
    App.showToast('Tính năng xuất PDF đang được phát triển', 'info');
}
</script>

<style>
.profile-avatar-large {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    object-fit: cover;
    border: 4px solid var(--neutral-200);
}

.profile-stats {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: var(--space-4);
    margin-top: var(--space-4);
}

.profile-stats .stat-value {
    font-size: var(--text-3xl);
    font-weight: var(--font-bold);
    color: var(--text-primary);
    line-height: 1;
}

.profile-stats .stat-label {
    font-size: var(--text-sm);
    color: var(--text-secondary);
    margin-top: var(--space-1);
}

.tabs-container {
    background-color: var(--bg-surface);
    border-radius: var(--radius-lg);
    padding: var(--space-2);
    box-shadow: var(--shadow-sm);
}

.tabs {
    display: flex;
    gap: var(--space-2);
}

.tab {
    flex: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: var(--space-2);
    padding: var(--space-3) var(--space-4);
    border-radius: var(--radius-md);
    font-size: var(--text-sm);
    font-weight: var(--font-medium);
    color: var(--text-secondary);
    background-color: transparent;
    transition: all var(--duration-fast) var(--ease-out);
}

.tab:hover {
    background-color: var(--neutral-100);
    color: var(--text-primary);
}

.tab.active {
    background-color: var(--primary-500);
    color: white;
}

.tab svg {
    width: 18px;
    height: 18px;
}

.tab-content {
    display: none;
}

.tab-content.active {
    display: block;
}

.space-y-4 > * + * {
    margin-top: var(--space-4);
}

.col-span-2 {
    grid-column: span 2;
}

.relative { position: relative; }
.absolute { position: absolute; }
.inline-block { display: inline-block; }
.justify-center { justify-content: center; }
.flex-col { flex-direction: column; }
</style>
