<?php
    if(!isset($_SESSION['ADMIN']) && !isset($_SESSION['BCH'])){
        echo '<script>window.location.href = "index.php";</script>';
        exit;
    }

    // Get ID lớp from URL if exists
    $idlop_filter = isset($_GET['idlop']) ? $_GET['idlop'] : null;

    // Get list sinh viên
    if($idlop_filter) {
        $list_sv = $sinhvien->SinhVienGetByIdLop($idlop_filter);
        $current_lop = $lop->LopGetbyId($idlop_filter);
    } else {
        $list_sv = $sinhvien->SinhVienGetAll();
        $current_lop = null;
    }

    $list_lop = $lop->LopGetAll();
?>

<!-- Page Header -->
<div class="page-header">
    <div class="page-header-left">
        <h1 class="page-title">
            <?php echo $current_lop ? 'Danh sách sinh viên - ' . $current_lop->TENLOP : 'Quản lý sinh viên'; ?>
        </h1>
        <p class="page-description">
            <?php echo $current_lop ? 'Khóa ' . $current_lop->KHOAHOC : 'Tất cả sinh viên trong khoa'; ?>
        </p>
    </div>
    <div class="page-header-right">
        <?php if($current_lop): ?>
        <button class="btn btn-outline" onclick="window.location.href='index.php?request=sinhvienView'">
            <i data-feather="arrow-left"></i>
            <span>Tất cả SV</span>
        </button>
        <?php endif; ?>
        <button class="btn btn-outline" onclick="exportToExcel()">
            <i data-feather="download"></i>
            <span>Xuất Excel</span>
        </button>
        <button class="btn btn-primary" data-modal="modalAddStudent">
            <i data-feather="user-plus"></i>
            <span>Thêm sinh viên</span>
        </button>
    </div>
</div>

<!-- Stats & View Toggle -->
<div class="flex items-center justify-between mb-6">
    <div class="flex gap-4">
        <div class="card" style="display: inline-flex; padding: var(--space-4);">
            <div class="flex items-center gap-3">
                <div class="stat-icon bg-primary" style="width: 48px; height: 48px;">
                    <i data-feather="users"></i>
                </div>
                <div>
                    <div class="text-sm text-secondary">Tổng sinh viên</div>
                    <div class="text-2xl font-bold"><?php echo count($list_sv); ?></div>
                </div>
            </div>
        </div>

        <div class="card" style="display: inline-flex; padding: var(--space-4);">
            <div class="flex items-center gap-3">
                <div class="stat-icon bg-success" style="width: 48px; height: 48px;">
                    <i data-feather="user-check"></i>
                </div>
                <div>
                    <div class="text-sm text-secondary">BCH</div>
                    <div class="text-2xl font-bold">
                        <?php echo count(array_filter($list_sv, function($sv) { return $sv->ISBCH == 1; })); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- View Toggle -->
    <div class="flex gap-2">
        <button class="btn btn-outline btn-sm view-toggle active" data-view="list" onclick="toggleView('list')">
            <i data-feather="list"></i>
            Danh sách
        </button>
        <button class="btn btn-outline btn-sm view-toggle" data-view="grid" onclick="toggleView('grid')">
            <i data-feather="grid"></i>
            Lưới
        </button>
    </div>
</div>

<!-- Table Container (List View) -->
<div class="table-container" id="listView">
    <div class="table-header">
        <div class="table-header-left">
            <h3>Danh sách sinh viên</h3>
            <span class="badge badge-info"><?php echo count($list_sv); ?> sinh viên</span>
        </div>
        <div class="table-header-right">
            <div class="search-box" style="width: 300px;">
                <i data-feather="search" class="search-icon"></i>
                <input
                    type="search"
                    class="search-input"
                    placeholder="Tìm kiếm tên, MSSV..."
                    id="searchInput"
                >
            </div>
            <button class="btn btn-outline btn-sm" onclick="toggleFilter()">
                <i data-feather="filter"></i>
                Lọc
            </button>
        </div>
    </div>

    <!-- Filter Panel -->
    <div id="filterPanel" class="p-4 bg-neutral-50 border-b border-neutral-300" style="display: none;">
        <div class="grid grid-cols-4 gap-4">
            <?php if(!$current_lop): ?>
            <div class="form-group">
                <label class="form-label">Lớp</label>
                <select class="form-select" id="filterLop" onchange="applyFilter()">
                    <option value="">Tất cả</option>
                    <?php foreach($list_lop as $l): ?>
                    <option value="<?php echo $l->ID_LOP; ?>"><?php echo $l->TENLOP; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <?php endif; ?>
            <div class="form-group">
                <label class="form-label">Giới tính</label>
                <select class="form-select" id="filterGender" onchange="applyFilter()">
                    <option value="">Tất cả</option>
                    <option value="1">Nam</option>
                    <option value="0">Nữ</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Chức vụ</label>
                <select class="form-select" id="filterBCH" onchange="applyFilter()">
                    <option value="">Tất cả</option>
                    <option value="1">BCH</option>
                    <option value="0">Sinh viên</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Sắp xếp</label>
                <select class="form-select" id="sortBy" onchange="applySort()">
                    <option value="name">Họ tên</option>
                    <option value="mssv">MSSV</option>
                </select>
            </div>
        </div>
    </div>

    <?php if(count($list_sv) > 0): ?>
    <div class="table-responsive">
        <table class="table" id="studentTable">
            <thead>
                <tr>
                    <th style="width: 60px;">
                        <input type="checkbox" class="form-check-input" id="selectAll">
                    </th>
                    <th style="width: 80px;">STT</th>
                    <th>Họ và Tên</th>
                    <th>MSSV</th>
                    <?php if(!$current_lop): ?>
                    <th>Lớp</th>
                    <?php endif; ?>
                    <th>Giới tính</th>
                    <th>Email</th>
                    <th>Chức vụ</th>
                    <th class="text-right" style="width: 180px;">Thao tác</th>
                </tr>
            </thead>
            <tbody>
            <?php
                $count = 0;
                foreach($list_sv as $sv):
                    $count++;
                    $sv_lop = $lop->LopGetbyId($sv->ID_LOP);
            ?>
                <tr
                    data-name="<?php echo $sv->HOTEN; ?>"
                    data-mssv="<?php echo $sv->MASOSV; ?>"
                    data-lop="<?php echo $sv->ID_LOP; ?>"
                    data-gender="<?php echo $sv->GIOITINH; ?>"
                    data-bch="<?php echo $sv->ISBCH; ?>"
                >
                    <td>
                        <input type="checkbox" class="form-check-input row-checkbox">
                    </td>
                    <td><?php echo $count; ?></td>
                    <td>
                        <div class="user-cell">
                            <img
                                src="data:image/png;base64,<?php echo $sv->HINHANH; ?>"
                                alt="Avatar"
                                class="avatar"
                            >
                            <strong><?php echo htmlspecialchars($sv->HOTEN); ?></strong>
                        </div>
                    </td>
                    <td>
                        <code><?php echo $sv->MASOSV; ?></code>
                    </td>
                    <?php if(!$current_lop): ?>
                    <td>
                        <span class="badge badge-primary"><?php echo $sv_lop->TENLOP; ?></span>
                    </td>
                    <?php endif; ?>
                    <td>
                        <span class="badge <?php echo $sv->GIOITINH ? 'badge-info' : 'badge-secondary'; ?>">
                            <i data-feather="<?php echo $sv->GIOITINH ? 'user' : 'user'; ?>"></i>
                            <?php echo $sv->GIOITINH ? 'Nam' : 'Nữ'; ?>
                        </span>
                    </td>
                    <td><?php echo $sv->EMAIL; ?></td>
                    <td>
                        <?php if($sv->ISBCH): ?>
                        <span class="badge badge-warning">
                            <i data-feather="star"></i>
                            <?php echo $sv->CHUCVU ?? 'BCH'; ?>
                        </span>
                        <?php else: ?>
                        <span class="text-secondary">Sinh viên</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-right">
                        <div class="table-actions">
                            <button class="btn btn-icon btn-sm" title="Xem hồ sơ" onclick="viewProfile(<?php echo $sv->ID_SV; ?>)">
                                <i data-feather="eye"></i>
                            </button>
                            <button class="btn btn-icon btn-sm" title="Chỉnh sửa" onclick="editStudent(<?php echo $sv->ID_SV; ?>)">
                                <i data-feather="edit"></i>
                            </button>
                            <button class="btn btn-icon btn-sm" title="Xóa" onclick="deleteStudent(<?php echo $sv->ID_SV; ?>, '<?php echo addslashes($sv->HOTEN); ?>')">
                                <i data-feather="trash-2"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="table-footer">
        <div class="table-footer-left">
            Hiển thị <strong><?php echo count($list_sv); ?></strong> sinh viên
        </div>
    </div>
    <?php else: ?>
    <div class="card-body text-center py-12">
        <i data-feather="inbox" class="w-16 h-16 text-neutral-400 mx-auto mb-4"></i>
        <h3 class="text-xl font-semibold mb-2">Chưa có sinh viên nào</h3>
        <p class="text-secondary mb-6">Hãy thêm sinh viên để bắt đầu quản lý</p>
        <button class="btn btn-primary" data-modal="modalAddStudent">
            <i data-feather="user-plus"></i>
            Thêm sinh viên
        </button>
    </div>
    <?php endif; ?>
</div>

<!-- Grid View -->
<div id="gridView" style="display: none;">
    <div class="grid grid-cols-4 gap-6">
        <?php foreach($list_sv as $sv):
            $sv_lop = $lop->LopGetbyId($sv->ID_LOP);
        ?>
        <div class="card card-user">
            <div class="card-body">
                <img
                    src="data:image/png;base64,<?php echo $sv->HINHANH; ?>"
                    alt="Avatar"
                    class="card-avatar"
                >
                <h3><?php echo htmlspecialchars($sv->HOTEN); ?></h3>
                <p class="text-muted"><?php echo $sv->MASOSV; ?></p>
                <span class="badge badge-primary"><?php echo $sv_lop->TENLOP; ?></span>
                <?php if($sv->ISBCH): ?>
                <span class="badge badge-warning mt-2">
                    <i data-feather="star"></i>
                    <?php echo $sv->CHUCVU ?? 'BCH'; ?>
                </span>
                <?php endif; ?>
            </div>
            <div class="card-footer">
                <button class="btn btn-outline btn-sm" onclick="viewProfile(<?php echo $sv->ID_SV; ?>)">
                    <i data-feather="eye"></i>
                    Xem hồ sơ
                </button>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- Modal Add Student -->
<div class="modal" id="modalAddStudent">
    <div class="modal-backdrop"></div>
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="./process/sinhvien/sinhvienAct.php?reqact=addnew" method="POST" enctype="multipart/form-data">
                <div class="modal-header">
                    <h3 class="modal-title">Thêm sinh viên mới</h3>
                    <button type="button" class="modal-close" data-dismiss="modal">
                        <i data-feather="x"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="grid grid-cols-2 gap-4">
                        <div class="form-group">
                            <label class="form-label">MSSV <span class="required">*</span></label>
                            <input type="text" name="masosv" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Họ và tên <span class="required">*</span></label>
                            <input type="text" name="hoten" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Ngày sinh</label>
                            <input type="date" name="ngaysinh" class="form-control">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Giới tính</label>
                            <select name="gioitinh" class="form-select">
                                <option value="1">Nam</option>
                                <option value="0">Nữ</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Lớp <span class="required">*</span></label>
                            <select name="idlop" class="form-select" required>
                                <option value="">Chọn lớp</option>
                                <?php foreach($list_lop as $l): ?>
                                <option value="<?php echo $l->ID_LOP; ?>" <?php echo ($current_lop && $current_lop->ID_LOP == $l->ID_LOP) ? 'selected' : ''; ?>>
                                    <?php echo $l->TENLOP; ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Số điện thoại</label>
                            <input type="tel" name="sdt" class="form-control">
                        </div>
                        <div class="form-group" style="grid-column: span 2;">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control">
                        </div>
                        <div class="form-group" style="grid-column: span 2;">
                            <label class="form-label">Địa chỉ</label>
                            <textarea name="diachi" class="form-control" rows="2"></textarea>
                        </div>
                        <div class="form-group" style="grid-column: span 2;">
                            <label class="form-label">Ảnh đại diện</label>
                            <div class="file-upload">
                                <input type="file" name="hinhanh" accept="image/*" id="imageUpload">
                                <label for="imageUpload" class="file-upload-label">
                                    <i data-feather="upload"></i>
                                    <span>Chọn ảnh</span>
                                </label>
                                <div class="file-preview"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline" data-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-primary">
                        <i data-feather="user-plus"></i>
                        Thêm sinh viên
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
feather.replace();

// Search
document.getElementById('searchInput')?.addEventListener('input', function(e) {
    const term = e.target.value.toLowerCase();
    const rows = document.querySelectorAll('#studentTable tbody tr');
    rows.forEach(row => {
        const name = row.getAttribute('data-name').toLowerCase();
        const mssv = row.getAttribute('data-mssv').toLowerCase();
        row.style.display = (name.includes(term) || mssv.includes(term)) ? '' : 'none';
    });
});

// Toggle filter
function toggleFilter() {
    const panel = document.getElementById('filterPanel');
    panel.style.display = panel.style.display === 'none' ? 'block' : 'none';
}

// Toggle view
function toggleView(view) {
    document.querySelectorAll('.view-toggle').forEach(btn => btn.classList.remove('active'));
    event.target.closest('.view-toggle').classList.add('active');

    if(view === 'grid') {
        document.getElementById('listView').style.display = 'none';
        document.getElementById('gridView').style.display = 'block';
    } else {
        document.getElementById('listView').style.display = 'block';
        document.getElementById('gridView').style.display = 'none';
    }
    feather.replace();
}

// Functions
function viewProfile(id) {
    window.location.href = `index.php?request=profile&idsv=${id}`;
}

function editStudent(id) {
    App.showToast('Chức năng đang phát triển', 'info');
}

function deleteStudent(id, name) {
    if(confirm(`Xóa sinh viên "${name}"?`)) {
        window.location.href = `./process/sinhvien/sinhvienAct.php?reqact=delete&idsv=${id}`;
    }
}

function exportToExcel() {
    App.showToast('Tính năng xuất Excel đang được phát triển', 'info');
}

function applyFilter() {
    // Implementation here
}

function applySort() {
    // Implementation here
}

// Select all
document.getElementById('selectAll')?.addEventListener('change', function(e) {
    document.querySelectorAll('.row-checkbox').forEach(cb => cb.checked = e.target.checked);
});
</script>
