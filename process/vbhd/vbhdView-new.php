<?php
    date_default_timezone_set('Asia/Ho_Chi_Minh');
    require './database/vbhdCls.php';
    require './database/fileCls.php';
    require './database/hinhanhCls.php';
    require './database/likesCls.php';
    require './database/luotxemCls.php';

    $vbhd = new VBHD();
    $file = new File();
    $hinhanh = new Hinhanh();
    $like = new LIKES();
    $luotxem = new Luotxem();
    $getAllByDatetime = $vbhd->VBHDGetAllByDatetime();

    function timeAgo($datetime) {
        $timestamp = strtotime($datetime);
        $diff = time() - $timestamp;

        if ($diff < 60) return $diff . ' giây trước';
        if ($diff < 3600) return floor($diff / 60) . ' phút trước';
        if ($diff < 86400) return floor($diff / 3600) . ' giờ trước';
        if ($diff < 604800) return floor($diff / 86400) . ' ngày trước';
        return date('d/m/Y', $timestamp);
    }
?>

<style>
/* Feed Layout */
.feed-container {
    max-width: 800px;
    margin: 0 auto;
}

/* Create Post Card */
.create-post-card {
    background: white;
    border-radius: var(--radius-xl);
    padding: var(--space-6);
    box-shadow: var(--shadow-md);
    margin-bottom: var(--space-6);
    border: 1px solid rgba(0, 0, 0, 0.05);
}

.create-post-header {
    display: flex;
    align-items: center;
    gap: var(--space-3);
    margin-bottom: var(--space-4);
}

.create-post-avatar {
    width: 48px;
    height: 48px;
    border-radius: 50%;
    border: 2px solid var(--primary-200);
}

.create-post-input {
    flex: 1;
    padding: var(--space-3) var(--space-4);
    background: var(--neutral-100);
    border: 2px solid transparent;
    border-radius: var(--radius-full);
    cursor: pointer;
    transition: all 0.3s ease;
}

.create-post-input:hover {
    background: var(--neutral-200);
}

.create-post-actions {
    display: flex;
    gap: var(--space-4);
    padding-top: var(--space-4);
    border-top: 1px solid var(--border-color);
}

.create-action-btn {
    flex: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: var(--space-2);
    padding: var(--space-3);
    border-radius: var(--radius-lg);
    cursor: pointer;
    transition: all 0.2s ease;
    font-size: var(--text-sm);
    font-weight: var(--font-medium);
    color: var(--text-secondary);
}

.create-action-btn:hover {
    background: var(--neutral-100);
}

.create-action-btn svg {
    width: 20px;
    height: 20px;
}

/* Post Card */
.post-card {
    background: white;
    border-radius: var(--radius-xl);
    box-shadow: var(--shadow-md);
    margin-bottom: var(--space-6);
    overflow: hidden;
    border: 1px solid rgba(0, 0, 0, 0.05);
    transition: all 0.3s ease;
}

.post-card:hover {
    box-shadow: var(--shadow-lg);
}

.post-header {
    padding: var(--space-4) var(--space-6);
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.post-author {
    display: flex;
    align-items: center;
    gap: var(--space-3);
}

.post-avatar {
    width: 48px;
    height: 48px;
    border-radius: 50%;
    border: 2px solid var(--primary-200);
}

.post-author-info h4 {
    font-size: var(--text-base);
    font-weight: var(--font-semibold);
    color: var(--text-primary);
    margin-bottom: 2px;
}

.post-time {
    font-size: var(--text-xs);
    color: var(--text-secondary);
}

.post-menu-btn {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: background 0.2s;
}

.post-menu-btn:hover {
    background: var(--neutral-100);
}

.post-content {
    padding: 0 var(--space-6) var(--space-4);
}

.post-text {
    font-size: var(--text-base);
    line-height: var(--leading-relaxed);
    color: var(--text-primary);
    margin-bottom: var(--space-4);
}

/* Post Gallery */
.post-gallery {
    margin-bottom: var(--space-4);
}

.post-gallery-grid {
    display: grid;
    gap: 2px;
}

.post-gallery-grid.single {
    grid-template-columns: 1fr;
}

.post-gallery-grid.double {
    grid-template-columns: repeat(2, 1fr);
}

.post-gallery-grid.multiple {
    grid-template-columns: repeat(2, 1fr);
}

.post-image {
    width: 100%;
    height: auto;
    object-fit: cover;
    cursor: pointer;
    transition: transform 0.3s ease;
}

.post-gallery-grid.single .post-image {
    max-height: 600px;
}

.post-gallery-grid.double .post-image,
.post-gallery-grid.multiple .post-image {
    height: 300px;
}

.post-image:hover {
    transform: scale(1.02);
}

/* Post Stats */
.post-stats {
    padding: var(--space-3) var(--space-6);
    display: flex;
    align-items: center;
    justify-content: space-between;
    border-top: 1px solid var(--border-color);
    border-bottom: 1px solid var(--border-color);
    font-size: var(--text-sm);
    color: var(--text-secondary);
}

.post-stats-item {
    display: flex;
    align-items: center;
    gap: var(--space-2);
}

/* Post Actions */
.post-actions {
    padding: var(--space-2) var(--space-6) var(--space-4);
    display: flex;
    gap: var(--space-2);
}

.post-action-btn {
    flex: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: var(--space-2);
    padding: var(--space-3);
    border-radius: var(--radius-lg);
    cursor: pointer;
    transition: all 0.2s ease;
    font-size: var(--text-sm);
    font-weight: var(--font-semibold);
    color: var(--text-secondary);
}

.post-action-btn:hover {
    background: var(--neutral-100);
}

.post-action-btn.liked {
    color: var(--error-500);
}

.post-action-btn svg {
    width: 20px;
    height: 20px;
}

/* Files List */
.post-files {
    padding: 0 var(--space-6) var(--space-4);
}

.file-item {
    display: flex;
    align-items: center;
    gap: var(--space-3);
    padding: var(--space-3) var(--space-4);
    background: var(--neutral-50);
    border-radius: var(--radius-lg);
    margin-bottom: var(--space-2);
    cursor: pointer;
    transition: all 0.2s ease;
}

.file-item:hover {
    background: var(--neutral-100);
}

.file-icon {
    width: 40px;
    height: 40px;
    background: var(--primary-100);
    color: var(--primary-600);
    border-radius: var(--radius-md);
    display: flex;
    align-items: center;
    justify-content: center;
}

.file-info {
    flex: 1;
}

.file-name {
    font-size: var(--text-sm);
    font-weight: var(--font-medium);
    color: var(--text-primary);
}

/* Empty State */
.empty-feed {
    text-align: center;
    padding: var(--space-12);
}

/* Responsive */
@media (max-width: 768px) {
    .feed-container {
        max-width: 100%;
    }

    .post-header {
        padding: var(--space-3) var(--space-4);
    }

    .post-content {
        padding: 0 var(--space-4) var(--space-3);
    }

    .post-stats,
    .post-actions {
        padding-left: var(--space-4);
        padding-right: var(--space-4);
    }
}
</style>

<!-- Page Header -->
<div class="page-header">
    <div class="page-header-left">
        <h1 class="page-title">Hoạt động & Thông báo</h1>
        <p class="page-description">Cập nhật hoạt động và văn bản hướng dẫn của khoa</p>
    </div>
</div>

<div class="feed-container">
    <!-- Create Post Card -->
    <?php if(isset($_SESSION['ADMIN']) || isset($_SESSION['BCH'])): ?>
    <div class="create-post-card">
        <div class="create-post-header">
            <img src="data:image/png;base64,<?php echo $getsinhvien->HINHANH; ?>"
                 alt="Avatar"
                 class="create-post-avatar">
            <div class="create-post-input" id="openCreateModal">
                Bạn đang nghĩ gì, <?php echo explode(' ', $getsinhvien->HOTEN)[count(explode(' ', $getsinhvien->HOTEN))-1]; ?>?
            </div>
        </div>
        <div class="create-post-actions">
            <div class="create-action-btn" id="addImage">
                <i data-feather="image"></i>
                <span>Ảnh</span>
            </div>
            <div class="create-action-btn" id="addFile">
                <i data-feather="file-text"></i>
                <span>Tài liệu</span>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Posts Feed -->
    <?php if(count($getAllByDatetime) > 0):
        foreach($getAllByDatetime as $post):
            $author = $sinhvien->SinhVienGetById($post->ID_SV);
            $images = $hinhanh->HinhanhGetByIDVBHD($post->ID_VBHD);
            $files = $file->FileGetByIDVBHD($post->ID_VBHD);
            $likes = $like->LikesGetByIDVBHD($post->ID_VBHD);
            $views = $luotxem->LuotxemGetByIDVBHD($post->ID_VBHD);
            $imageCount = count($images);
    ?>
    <div class="post-card">
        <!-- Post Header -->
        <div class="post-header">
            <div class="post-author">
                <img src="data:image/png;base64,<?php echo $author->HINHANH; ?>"
                     alt="<?php echo $author->HOTEN; ?>"
                     class="post-avatar">
                <div class="post-author-info">
                    <h4><?php echo $author->HOTEN; ?></h4>
                    <div class="post-time">
                        <i data-feather="clock"></i>
                        <?php echo timeAgo($post->THOIGIANTAO); ?>
                    </div>
                </div>
            </div>
            <?php if(isset($_SESSION['ADMIN']) || isset($_SESSION['BCH']) || $post->ID_SV == $getsinhvien->ID_SV): ?>
            <div class="post-menu-btn" onclick="showPostMenu(<?php echo $post->ID_VBHD; ?>)">
                <i data-feather="more-horizontal"></i>
            </div>
            <?php endif; ?>
        </div>

        <!-- Post Content -->
        <div class="post-content">
            <div class="post-text"><?php echo nl2br(htmlspecialchars($post->NOIDUNG)); ?></div>
        </div>

        <!-- Post Gallery -->
        <?php if($imageCount > 0): ?>
        <div class="post-gallery">
            <div class="post-gallery-grid <?php
                echo $imageCount == 1 ? 'single' : ($imageCount == 2 ? 'double' : 'multiple');
            ?>">
                <?php
                $displayCount = min($imageCount, 4);
                for($i = 0; $i < $displayCount; $i++):
                ?>
                <img src="data:image/png;base64,<?php echo $images[$i]->HINHANH; ?>"
                     alt="Post image"
                     class="post-image"
                     onclick="viewImage('data:image/png;base64,<?php echo $images[$i]->HINHANH; ?>')">
                <?php endfor; ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- Post Files -->
        <?php if(count($files) > 0): ?>
        <div class="post-files">
            <?php foreach($files as $f): ?>
            <a href="<?php echo $f->LINKFILE; ?>" target="_blank" class="file-item">
                <div class="file-icon">
                    <i data-feather="file"></i>
                </div>
                <div class="file-info">
                    <div class="file-name"><?php echo $f->TENFILE; ?></div>
                </div>
                <i data-feather="download"></i>
            </a>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <!-- Post Stats -->
        <div class="post-stats">
            <div class="post-stats-item">
                <i data-feather="heart"></i>
                <span><?php echo count($likes); ?> lượt thích</span>
            </div>
            <div class="post-stats-item">
                <i data-feather="eye"></i>
                <span><?php echo count($views); ?> lượt xem</span>
            </div>
        </div>

        <!-- Post Actions -->
        <div class="post-actions">
            <div class="post-action-btn" onclick="toggleLike(<?php echo $post->ID_VBHD; ?>)">
                <i data-feather="heart"></i>
                <span>Thích</span>
            </div>
            <div class="post-action-btn">
                <i data-feather="share-2"></i>
                <span>Chia sẻ</span>
            </div>
        </div>
    </div>
    <?php endforeach; ?>

    <?php else: ?>
    <!-- Empty State -->
    <div class="card">
        <div class="empty-feed">
            <i data-feather="inbox" style="width: 80px; height: 80px; color: var(--neutral-300); margin: 0 auto var(--space-4);"></i>
            <h3 class="text-xl font-semibold mb-2">Chưa có bài viết nào</h3>
            <p class="text-secondary">Hãy là người đầu tiên đăng bài viết</p>
        </div>
    </div>
    <?php endif; ?>
</div>

<!-- Modal Create Post -->
<div class="modal" id="modalCreatePost">
    <div class="modal-backdrop"></div>
    <div class="modal-dialog" style="max-width: 600px;">
        <div class="modal-content">
            <form action="./process/vbhd/vbhdAct.php?reqact=addNew&idsv=<?php echo $getsinhvien->ID_SV; ?>" method="POST" enctype="multipart/form-data">
                <div class="modal-header">
                    <h3 class="modal-title">Tạo bài viết</h3>
                    <button type="button" class="modal-close" data-dismiss="modal">
                        <i data-feather="x"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="create-post-header" style="margin-bottom: var(--space-4);">
                        <img src="data:image/png;base64,<?php echo $getsinhvien->HINHANH; ?>"
                             alt="Avatar"
                             class="create-post-avatar">
                        <div>
                            <h4 style="font-weight: 600;"><?php echo $getsinhvien->HOTEN; ?></h4>
                            <p class="text-secondary text-sm">Đăng công khai</p>
                        </div>
                    </div>

                    <div class="form-group">
                        <textarea
                            class="form-control"
                            name="noidung"
                            rows="5"
                            placeholder="Bạn đang nghĩ gì?"
                            required
                            style="border: none; resize: none; font-size: var(--text-lg);"
                        ></textarea>
                    </div>

                    <div id="imagePreviewModal" class="mb-4"></div>
                    <div id="filePreviewModal" class="mb-4"></div>

                    <div class="create-post-actions">
                        <label class="create-action-btn" style="cursor: pointer;">
                            <i data-feather="image"></i>
                            <span>Ảnh</span>
                            <input type="file" name="fileanh[]" accept="image/*" multiple style="display: none;" onchange="previewImages(event)">
                        </label>
                        <label class="create-action-btn" style="cursor: pointer;">
                            <i data-feather="file-text"></i>
                            <span>Tài liệu</span>
                            <input type="file" name="files[]" accept=".pdf,.doc,.docx" multiple style="display: none;" onchange="previewFiles(event)">
                        </label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline" data-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-primary">Đăng bài</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Initialize Feather Icons
feather.replace();

// Open create post modal
document.getElementById('openCreateModal')?.addEventListener('click', () => {
    App.openModal('modalCreatePost');
    setTimeout(() => feather.replace(), 100);
});

document.getElementById('addImage')?.addEventListener('click', () => {
    App.openModal('modalCreatePost');
    setTimeout(() => feather.replace(), 100);
});

document.getElementById('addFile')?.addEventListener('click', () => {
    App.openModal('modalCreatePost');
    setTimeout(() => feather.replace(), 100);
});

// Preview images
function previewImages(event) {
    const container = document.getElementById('imagePreviewModal');
    container.innerHTML = '';

    const files = event.target.files;
    for(let file of files) {
        const reader = new FileReader();
        reader.onload = (e) => {
            const img = document.createElement('img');
            img.src = e.target.result;
            img.style.maxWidth = '100%';
            img.style.borderRadius = 'var(--radius-lg)';
            img.style.marginBottom = 'var(--space-2)';
            container.appendChild(img);
        };
        reader.readAsDataURL(file);
    }
}

// Preview files
function previewFiles(event) {
    const container = document.getElementById('filePreviewModal');
    container.innerHTML = '';

    const files = event.target.files;
    for(let file of files) {
        const div = document.createElement('div');
        div.className = 'file-item';
        div.innerHTML = `
            <div class="file-icon"><i data-feather="file"></i></div>
            <div class="file-info">
                <div class="file-name">${file.name}</div>
            </div>
        `;
        container.appendChild(div);
    }
    feather.replace();
}

// View image lightbox
function viewImage(src) {
    // Simple lightbox - could be enhanced
    const lightbox = document.createElement('div');
    lightbox.style.cssText = `
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0,0,0,0.9);
        z-index: 9999;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
    `;
    lightbox.onclick = () => lightbox.remove();

    const img = document.createElement('img');
    img.src = src;
    img.style.maxWidth = '100%';
    img.style.maxHeight = '100%';
    img.style.objectFit = 'contain';

    lightbox.appendChild(img);
    document.body.appendChild(lightbox);
}

// Toggle like
function toggleLike(idVBHD) {
    // AJAX call to toggle like
    App.showToast('Chức năng đang được phát triển', 'info');
}

// Show post menu
function showPostMenu(idVBHD) {
    if(confirm('Bạn có muốn xóa bài viết này?')) {
        window.location.href = './process/vbhd/vbhdAct.php?reqact=delete&idvbhd=' + idVBHD;
    }
}
</script>
