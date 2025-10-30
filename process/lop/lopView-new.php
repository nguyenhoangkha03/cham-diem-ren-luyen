<?php
    if(!isset($_SESSION['ADMIN']) && !isset($_SESSION['BCH'])){
        echo '<script>window.location.href = "index.php";</script>';
        exit;
    }

    $list_lop = $lop->LopGetAll();
?>

<!-- Page Header -->
<div class="page-header">
    <div class="page-header-left">
        <h1 class="page-title">Quản lý lớp</h1>
        <p class="page-description">Danh sách các lớp trong Khoa Luật Dân Sự</p>
    </div>
    <div class="page-header-right">
        <button class="btn btn-outline" onclick="exportToExcel()">
            <i data-feather="download"></i>
            <span>Xuất Excel</span>
        </button>
        <button class="btn btn-primary" data-modal="modalAddClass">
            <i data-feather="plus"></i>
            <span>Thêm lớp mới</span>
        </button>
    </div>
</div>

<!-- Stats Cards -->
<div class="grid grid-cols-3 gap-4 mb-6">
    <div class="card">
        <div class="card-body">
            <div class="flex items-center gap-4">
                <div class="stat-icon bg-primary">
                    <i data-feather="book-open"></i>
                </div>
                <div>
                    <div class="text-sm text-secondary">Tổng số lớp</div>
                    <div class="text-2xl font-bold text-primary"><?php echo count($list_lop); ?></div>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="flex items-center gap-4">
                <div class="stat-icon bg-success">
                    <i data-feather="users"></i>
                </div>
                <div>
                    <div class="text-sm text-secondary">Tổng sinh viên</div>
                    <div class="text-2xl font-bold text-primary">
                        <?php
                        $totalStudents = 0;
                        foreach($list_lop as $l) {
                            $totalStudents += count($sinhvien->SinhVienGetByIdLop($l->ID_LOP));
                        }
                        echo $totalStudents;
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="flex items-center gap-4">
                <div class="stat-icon bg-warning">
                    <i data-feather="calendar"></i>
                </div>
                <div>
                    <div class="text-sm text-secondary">Khóa học</div>
                    <div class="text-2xl font-bold text-primary">
                        <?php
                        $khoas = array_unique(array_map(function($l) { return $l->KHOAHOC; }, $list_lop));
                        echo count($khoas);
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Table Container -->
<div class="table-container">
    <!-- Table Header -->
    <div class="table-header">
        <div class="table-header-left">
            <h3>Danh sách lớp</h3>
            <span class="badge badge-info"><?php echo count($list_lop); ?> lớp</span>
        </div>
        <div class="table-header-right">
            <div class="search-box" style="width: 300px;">
                <i data-feather="search" class="search-icon"></i>
                <input
                    type="search"
                    class="search-input search-class"
                    placeholder="Tìm kiếm tên lớp..."
                    id="searchInput"
                >
            </div>
            <button class="btn btn-outline btn-sm" onclick="toggleFilter()">
                <i data-feather="filter"></i>
                Lọc
            </button>
        </div>
    </div>

    <!-- Filter Panel (Hidden by default) -->
    <div id="filterPanel" class="p-4 bg-neutral-50 border-b border-neutral-300" style="display: none;">
        <div class="grid grid-cols-3 gap-4">
            <div class="form-group">
                <label class="form-label">Khóa học</label>
                <select class="form-select" id="filterKhoa" onchange="applyFilter()">
                    <option value="">Tất cả</option>
                    <?php
                    $khoas = array_unique(array_map(function($l) { return $l->KHOAHOC; }, $list_lop));
                    sort($khoas);
                    foreach($khoas as $khoa) {
                        echo "<option value='$khoa'>$khoa</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Sắp xếp theo</label>
                <select class="form-select" id="sortBy" onchange="applySort()">
                    <option value="name">Tên lớp</option>
                    <option value="students">Số lượng SV</option>
                    <option value="khoa">Khóa học</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Thứ tự</label>
                <select class="form-select" id="sortOrder" onchange="applySort()">
                    <option value="asc">Tăng dần</option>
                    <option value="desc">Giảm dần</option>
                </select>
            </div>
        </div>
    </div>

    <?php if(count($list_lop) > 0): ?>
    <!-- Table -->
    <div class="table-responsive">
        <table class="table" id="classTable">
            <thead>
                <tr>
                    <th style="width: 60px;">
                        <input type="checkbox" class="form-check-input" id="selectAll">
                    </th>
                    <th style="width: 80px;">STT</th>
                    <th class="sortable" data-column="name">
                        Tên Lớp
                        <i data-feather="chevrons-up-down"></i>
                    </th>
                    <th class="sortable" data-column="khoa">
                        Khóa Học
                        <i data-feather="chevrons-up-down"></i>
                    </th>
                    <th class="sortable" data-column="students">
                        Số Lượng SV
                        <i data-feather="chevrons-up-down"></i>
                    </th>
                    <th class="text-right" style="width: 200px;">Thao Tác</th>
                </tr>
            </thead>
            <tbody>
            <?php
                $count = 0;
                foreach($list_lop as $l):
                    $getsvbylop = $sinhvien->SinhVienGetByIdLop($l->ID_LOP);
                    $count++;
            ?>
                <tr data-khoa="<?php echo $l->KHOAHOC; ?>" data-students="<?php echo count($getsvbylop); ?>" data-name="<?php echo $l->TENLOP; ?>">
                    <td>
                        <input type="checkbox" class="form-check-input row-checkbox">
                    </td>
                    <td><?php echo $count; ?></td>
                    <td>
                        <strong><?php echo htmlspecialchars($l->TENLOP); ?></strong>
                    </td>
                    <td>
                        <span class="badge badge-primary"><?php echo $l->KHOAHOC; ?></span>
                    </td>
                    <td>
                        <span class="badge badge-secondary">
                            <i data-feather="users"></i>
                            <?php echo count($getsvbylop); ?> sinh viên
                        </span>
                    </td>
                    <td class="text-right">
                        <div class="table-actions">
                            <button
                                class="btn btn-icon btn-sm"
                                title="Danh sách sinh viên"
                                onclick="window.location.href='index.php?request=sinhvienView&idlop=<?php echo $l->ID_LOP; ?>'"
                            >
                                <i data-feather="list"></i>
                            </button>
                            <button
                                class="btn btn-icon btn-sm"
                                title="Chỉnh sửa"
                                onclick="editClass(<?php echo $l->ID_LOP; ?>)"
                            >
                                <i data-feather="edit"></i>
                            </button>
                            <button
                                class="btn btn-icon btn-sm"
                                title="Xóa"
                                onclick="deleteClass(<?php echo $l->ID_LOP; ?>, '<?php echo addslashes($l->TENLOP); ?>')"
                            >
                                <i data-feather="trash-2"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- Table Footer (Pagination) -->
    <div class="table-footer">
        <div class="table-footer-left">
            Hiển thị <strong id="showing">1-<?php echo min(10, count($list_lop)); ?></strong>
            trong <strong><?php echo count($list_lop); ?></strong> kết quả
        </div>
        <div class="pagination" id="pagination">
            <!-- Pagination will be generated by JavaScript -->
        </div>
    </div>

    <?php else: ?>
    <!-- Empty State -->
    <div class="card-body text-center py-12">
        <i data-feather="inbox" class="w-16 h-16 text-neutral-400 mx-auto mb-4"></i>
        <h3 class="text-xl font-semibold mb-2">Chưa có lớp nào</h3>
        <p class="text-secondary mb-6">Hãy thêm lớp đầu tiên để bắt đầu quản lý</p>
        <button class="btn btn-primary" data-modal="modalAddClass">
            <i data-feather="plus"></i>
            Thêm lớp mới
        </button>
    </div>
    <?php endif; ?>
</div>

<!-- Modal Add Class -->
<div class="modal" id="modalAddClass">
    <div class="modal-backdrop"></div>
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="./process/lop/lopAct.php?reqact=addnew" method="POST" id="formAddClass">
                <div class="modal-header">
                    <h3 class="modal-title">Thêm lớp mới</h3>
                    <button type="button" class="modal-close" data-dismiss="modal">
                        <i data-feather="x"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label">
                            Tên lớp <span class="required">*</span>
                        </label>
                        <input
                            type="text"
                            name="tenlop"
                            class="form-control"
                            placeholder="Ví dụ: Luật 01K45"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            Khóa học <span class="required">*</span>
                        </label>
                        <input
                            type="text"
                            name="khoahoc"
                            class="form-control"
                            placeholder="Ví dụ: K45"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            Số lượng sinh viên
                        </label>
                        <input
                            type="number"
                            name="soluongsv"
                            class="form-control"
                            placeholder="0"
                            min="0"
                            value="0"
                        >
                        <span class="form-help">Có thể cập nhật sau khi thêm sinh viên</span>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline" data-dismiss="modal">
                        Hủy
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i data-feather="plus"></i>
                        Thêm lớp
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Class -->
<div class="modal" id="modalEditClass">
    <div class="modal-backdrop"></div>
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="./process/lop/lopAct.php?reqact=update" method="POST" id="formEditClass">
                <input type="hidden" name="idlop" id="edit_idlop">
                <div class="modal-header">
                    <h3 class="modal-title">Chỉnh sửa lớp</h3>
                    <button type="button" class="modal-close" data-dismiss="modal">
                        <i data-feather="x"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label">
                            Tên lớp <span class="required">*</span>
                        </label>
                        <input
                            type="text"
                            name="tenlop"
                            id="edit_tenlop"
                            class="form-control"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            Khóa học <span class="required">*</span>
                        </label>
                        <input
                            type="text"
                            name="khoahoc"
                            id="edit_khoahoc"
                            class="form-control"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            Số lượng sinh viên
                        </label>
                        <input
                            type="number"
                            name="soluongsv"
                            id="edit_soluongsv"
                            class="form-control"
                            min="0"
                        >
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline" data-dismiss="modal">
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

<script>
// Reinitialize Feather Icons
feather.replace();

// Search functionality
document.getElementById('searchInput')?.addEventListener('input', function(e) {
    const searchTerm = e.target.value.toLowerCase();
    const rows = document.querySelectorAll('#classTable tbody tr');

    rows.forEach(row => {
        const className = row.getAttribute('data-name').toLowerCase();
        if(className.includes(searchTerm)) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
});

// Toggle filter panel
function toggleFilter() {
    const panel = document.getElementById('filterPanel');
    panel.style.display = panel.style.display === 'none' ? 'block' : 'none';
}

// Apply filter
function applyFilter() {
    const khoaFilter = document.getElementById('filterKhoa').value;
    const rows = document.querySelectorAll('#classTable tbody tr');

    rows.forEach(row => {
        const khoa = row.getAttribute('data-khoa');
        if(!khoaFilter || khoa === khoaFilter) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}

// Apply sort
function applySort() {
    const sortBy = document.getElementById('sortBy').value;
    const sortOrder = document.getElementById('sortOrder').value;
    const tbody = document.querySelector('#classTable tbody');
    const rows = Array.from(tbody.querySelectorAll('tr'));

    rows.sort((a, b) => {
        let aVal, bVal;

        switch(sortBy) {
            case 'name':
                aVal = a.getAttribute('data-name');
                bVal = b.getAttribute('data-name');
                break;
            case 'students':
                aVal = parseInt(a.getAttribute('data-students'));
                bVal = parseInt(b.getAttribute('data-students'));
                break;
            case 'khoa':
                aVal = a.getAttribute('data-khoa');
                bVal = b.getAttribute('data-khoa');
                break;
        }

        if(sortOrder === 'asc') {
            return aVal > bVal ? 1 : -1;
        } else {
            return aVal < bVal ? 1 : -1;
        }
    });

    rows.forEach(row => tbody.appendChild(row));

    // Update STT
    rows.forEach((row, index) => {
        row.querySelector('td:nth-child(2)').textContent = index + 1;
    });
}

// Select all checkbox
document.getElementById('selectAll')?.addEventListener('change', function(e) {
    const checkboxes = document.querySelectorAll('.row-checkbox');
    checkboxes.forEach(checkbox => {
        checkbox.checked = e.target.checked;
    });
});

// Edit class
function editClass(idlop) {
    // Fetch class data via AJAX or use existing data
    // For now, we'll open the modal and populate it
    App.showLoading('Đang tải dữ liệu...');

    // Simulate API call
    setTimeout(() => {
        App.hideLoading();

        // Find the row and get data
        const row = document.querySelector(`button[onclick*="${idlop}"]`).closest('tr');
        const tenlop = row.getAttribute('data-name');
        const khoa = row.getAttribute('data-khoa');
        const soluongsv = row.getAttribute('data-students');

        // Populate form
        document.getElementById('edit_idlop').value = idlop;
        document.getElementById('edit_tenlop').value = tenlop;
        document.getElementById('edit_khoahoc').value = khoa;
        document.getElementById('edit_soluongsv').value = soluongsv;

        // Open modal
        App.openModal('modalEditClass');
        feather.replace();
    }, 300);
}

// Delete class
function deleteClass(idlop, tenlop) {
    if(confirm(`Bạn có chắc muốn xóa lớp "${tenlop}"?\n\nLưu ý: Thao tác này sẽ ảnh hưởng đến tất cả sinh viên thuộc lớp này.`)) {
        App.showLoading('Đang xóa...');
        window.location.href = `./process/lop/lopAct.php?reqact=delete&idlop=${idlop}`;
    }
}

// Export to Excel (placeholder)
function exportToExcel() {
    App.showToast('Tính năng xuất Excel đang được phát triển', 'info');
}
</script>

<style>
.items-center { align-items: center; }
.gap-4 { gap: var(--space-4); }
.flex { display: flex; }
.w-16 { width: 4rem; }
.h-16 { height: 4rem; }
.py-12 { padding-top: 3rem; padding-bottom: 3rem; }
.mb-2 { margin-bottom: var(--space-2); }
.mb-4 { margin-bottom: var(--space-4); }
.mb-6 { margin-bottom: var(--space-6); }
</style>
