# 🎨 KẾ HOẠCH CẢI TIẾN GIAO DIỆN HỆ THỐNG CHẤM ĐIỂM RÈN LUYỆN

> **Dự án:** Hệ thống Chấm Điểm Rèn Luyện - Đoàn Khoa Luật Dân Sự
> **Mục tiêu:** Modernize UI/UX, nâng cấp lên chuẩn 2024
> **Timeline:** 2-3 tuần
> **Status:** 🟡 Planning Phase

---

## 📊 MỤC LỤC

1. [Đánh Giá Hiện Trạng](#1-đánh-giá-hiện-trạng)
2. [Design System](#2-design-system)
3. [Layout Architecture](#3-layout-architecture)
4. [Component Library](#4-component-library)
5. [Page Improvements](#5-page-improvements)
6. [Technology Stack](#6-technology-stack)
7. [Implementation Roadmap](#7-implementation-roadmap)
8. [Testing Checklist](#8-testing-checklist)

---

## 1. ĐÁNH GIÁ HIỆN TRẠNG

### ❌ **Vấn đề UI/UX hiện tại**

#### **Layout & Structure**
- ❌ Header chiếm quá nhiều không gian (100px+)
- ❌ Navigation menu nằm ngang, không mở rộng được
- ❌ Không có sidebar cho admin panel
- ❌ Bảng dữ liệu không có pagination/search hiệu quả
- ❌ Breadcrumb navigation thiếu

#### **Visual Design**
- ❌ Màu sắc cơ bản (#2db5cd, yellow) chưa chuyên nghiệp
- ❌ Typography không nhất quán (Nunito Sans + Montserrat)
- ❌ Thiếu visual hierarchy rõ ràng
- ❌ Icons nhỏ, không đồng bộ
- ❌ Shadow/border quá mỏng, thiếu depth
- ❌ Không có dark mode

#### **Components**
- ❌ Buttons style cũ, padding không đều
- ❌ Forms thiếu validation feedback visual
- ❌ Tables không có hover states, sorting, filtering
- ❌ Modals/dialogs thiếu animations
- ❌ Cards layout cứng nhắc

#### **Responsive**
- ❌ Mobile menu chưa tối ưu (chuyển column đơn giản)
- ❌ Touch targets nhỏ (<44px)
- ❌ Font size mobile chưa được scale tốt
- ❌ Horizontal scrolling trên table

#### **Performance**
- ❌ Inline styles nhiều
- ❌ CSS redundancy
- ❌ jQuery cũ (3.2.1), nhiều event listeners
- ❌ No CSS/JS minification

---

## 2. DESIGN SYSTEM

### 🎨 **Color Palette**

```css
/* ==================== PRIMARY COLORS ==================== */
/* Xanh dương trầm (thay thế #2db5cd) - Màu chính của trường */
--primary-50: #e3f2fd;
--primary-100: #bbdefb;
--primary-200: #90caf9;
--primary-300: #64b5f6;
--primary-400: #42a5f5;
--primary-500: #1976d2;    /* MAIN COLOR */
--primary-600: #1565c0;
--primary-700: #0d47a1;
--primary-800: #083a7d;
--primary-900: #042e59;

/* ==================== SECONDARY COLORS ==================== */
/* Cam nhẹ (accent) - Cho highlights, buttons phụ */
--secondary-50: #fff3e0;
--secondary-100: #ffe0b2;
--secondary-500: #ff9800;  /* MAIN */
--secondary-700: #f57c00;
--secondary-900: #e65100;

/* ==================== NEUTRAL COLORS ==================== */
--neutral-50: #fafafa;
--neutral-100: #f5f5f5;
--neutral-200: #eeeeee;
--neutral-300: #e0e0e0;
--neutral-400: #bdbdbd;
--neutral-500: #9e9e9e;
--neutral-600: #757575;
--neutral-700: #616161;
--neutral-800: #424242;
--neutral-900: #212121;

/* ==================== SEMANTIC COLORS ==================== */
--success-50: #e8f5e9;
--success-500: #4caf50;
--success-700: #388e3c;

--warning-50: #fff3e0;
--warning-500: #ff9800;
--warning-700: #f57c00;

--error-50: #ffebee;
--error-500: #f44336;
--error-700: #d32f2f;

--info-50: #e3f2fd;
--info-500: #2196f3;
--info-700: #1976d2;

/* ==================== BACKGROUND COLORS ==================== */
--bg-body: #f8f9fa;
--bg-surface: #ffffff;
--bg-overlay: rgba(0, 0, 0, 0.5);

/* ==================== TEXT COLORS ==================== */
--text-primary: var(--neutral-900);
--text-secondary: var(--neutral-600);
--text-disabled: var(--neutral-400);
--text-inverse: #ffffff;
```

### ✍️ **Typography System**

```css
/* ==================== FONT FAMILIES ==================== */
--font-primary: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI',
                'Roboto', 'Helvetica Neue', Arial, sans-serif;
--font-heading: 'Poppins', var(--font-primary);
--font-mono: 'JetBrains Mono', 'Fira Code', 'Courier New', monospace;

/* ==================== FONT SIZES (1.250 - Major Third Scale) ==================== */
--text-xs: 0.75rem;      /* 12px - Captions, labels */
--text-sm: 0.875rem;     /* 14px - Small text */
--text-base: 1rem;       /* 16px - Body text */
--text-lg: 1.125rem;     /* 18px - Lead text */
--text-xl: 1.25rem;      /* 20px - H5 */
--text-2xl: 1.563rem;    /* 25px - H4 */
--text-3xl: 1.953rem;    /* 31px - H3 */
--text-4xl: 2.441rem;    /* 39px - H2 */
--text-5xl: 3.052rem;    /* 49px - H1 */

/* ==================== FONT WEIGHTS ==================== */
--font-light: 300;
--font-normal: 400;
--font-medium: 500;
--font-semibold: 600;
--font-bold: 700;
--font-extrabold: 800;

/* ==================== LINE HEIGHTS ==================== */
--leading-tight: 1.25;
--leading-normal: 1.5;
--leading-relaxed: 1.75;

/* ==================== LETTER SPACING ==================== */
--tracking-tight: -0.025em;
--tracking-normal: 0;
--tracking-wide: 0.025em;
```

### 📐 **Spacing System (8pt Grid)**

```css
/* ==================== SPACING SCALE ==================== */
--space-0: 0;
--space-1: 0.25rem;    /* 4px */
--space-2: 0.5rem;     /* 8px */
--space-3: 0.75rem;    /* 12px */
--space-4: 1rem;       /* 16px */
--space-5: 1.25rem;    /* 20px */
--space-6: 1.5rem;     /* 24px */
--space-8: 2rem;       /* 32px */
--space-10: 2.5rem;    /* 40px */
--space-12: 3rem;      /* 48px */
--space-16: 4rem;      /* 64px */
--space-20: 5rem;      /* 80px */
--space-24: 6rem;      /* 96px */
```

### 🌑 **Elevation (Shadows)**

```css
/* ==================== SHADOW SYSTEM ==================== */
--shadow-xs: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
--shadow-sm: 0 1px 3px 0 rgba(0, 0, 0, 0.1),
             0 1px 2px 0 rgba(0, 0, 0, 0.06);
--shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1),
             0 2px 4px -1px rgba(0, 0, 0, 0.06);
--shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1),
             0 4px 6px -2px rgba(0, 0, 0, 0.05);
--shadow-xl: 0 20px 25px -5px rgba(0, 0, 0, 0.1),
             0 10px 10px -5px rgba(0, 0, 0, 0.04);
--shadow-2xl: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
--shadow-inner: inset 0 2px 4px 0 rgba(0, 0, 0, 0.06);

/* ==================== FOCUS RING ==================== */
--ring-offset: 2px;
--ring-width: 3px;
--ring-color: var(--primary-500);
--ring: 0 0 0 var(--ring-offset) var(--bg-surface),
       0 0 0 calc(var(--ring-width) + var(--ring-offset)) var(--ring-color);
```

### 🔵 **Border Radius**

```css
/* ==================== BORDER RADIUS ==================== */
--radius-none: 0;
--radius-sm: 0.25rem;    /* 4px */
--radius-base: 0.375rem; /* 6px */
--radius-md: 0.5rem;     /* 8px */
--radius-lg: 0.75rem;    /* 12px */
--radius-xl: 1rem;       /* 16px */
--radius-2xl: 1.5rem;    /* 24px */
--radius-full: 9999px;
```

### ⚡ **Transitions**

```css
/* ==================== TRANSITION DURATIONS ==================== */
--duration-fast: 150ms;
--duration-base: 200ms;
--duration-slow: 300ms;
--duration-slower: 500ms;

/* ==================== EASING FUNCTIONS ==================== */
--ease-in: cubic-bezier(0.4, 0, 1, 1);
--ease-out: cubic-bezier(0, 0, 0.2, 1);
--ease-in-out: cubic-bezier(0.4, 0, 0.2, 1);
--ease-bounce: cubic-bezier(0.68, -0.55, 0.265, 1.55);
```

### 📱 **Breakpoints**

```css
/* ==================== RESPONSIVE BREAKPOINTS ==================== */
--screen-xs: 480px;   /* Mobile landscape */
--screen-sm: 640px;   /* Tablet portrait */
--screen-md: 768px;   /* Tablet landscape */
--screen-lg: 1024px;  /* Desktop */
--screen-xl: 1280px;  /* Large desktop */
--screen-2xl: 1536px; /* Extra large desktop */
```

---

## 3. LAYOUT ARCHITECTURE

### 🏗️ **New Layout Structure**

```
┌─────────────────────────────────────────────────────────────┐
│  Header (sticky, 60px)                                      │
│  ┌─────┐ ┌──────────────┐ ┌────────┐ ┌──────┐ ┌─────────┐ │
│  │Logo │ │ Breadcrumb   │ │ Search │ │ Bell │ │ Profile │ │
│  └─────┘ └──────────────┘ └────────┘ └──────┘ └─────────┘ │
├────────┬────────────────────────────────────────────────────┤
│        │                                                    │
│ Side   │  Main Content Area (max-width: 1400px)            │
│ Nav    │  ┌──────────────────────────────────────────────┐ │
│ (240px)│  │ Page Header                                  │ │
│        │  │  Title + Description + Actions               │ │
│ [Icon] │  └──────────────────────────────────────────────┘ │
│ Menu 1 │                                                    │
│ Menu 2 │  ┌────────┐ ┌────────┐ ┌────────┐               │
│ Menu 3 │  │ Card 1 │ │ Card 2 │ │ Card 3 │               │
│        │  └────────┘ └────────┘ └────────┘               │
│ ──────│                                                    │
│ [Icon] │  ┌─────────────────────────────────────────────┐ │
│ Logout │  │ Main Content (Table/Form/etc)               │ │
│        │  └─────────────────────────────────────────────┘ │
└────────┴────────────────────────────────────────────────────┘
```

### 📄 **HTML Structure Template**

```html
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page Title - Đoàn Khoa Luật Dân Sự</title>

    <!-- CSS -->
    <link rel="stylesheet" href="./css/design-system.css">
    <link rel="stylesheet" href="./css/components.css">
    <link rel="stylesheet" href="./css/layout.css">
    <link rel="stylesheet" href="./css/pages.css">
    <link rel="stylesheet" href="./css/responsive.css">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@600;700&display=swap" rel="stylesheet">
</head>
<body>
    <!-- Header -->
    <header class="app-header">
        <div class="header-left">
            <button class="sidebar-toggle" aria-label="Toggle sidebar">
                <i class="icon-menu"></i>
            </button>
            <a href="index.php" class="logo">
                <img src="./images/logodoan.png" alt="Logo">
                <span>ĐKLĐS</span>
            </a>
        </div>

        <div class="header-center">
            <nav class="breadcrumb">
                <a href="#">Trang chủ</a>
                <span>/</span>
                <span>Quản lý lớp</span>
            </nav>
        </div>

        <div class="header-right">
            <div class="search-box">
                <input type="search" placeholder="Tìm kiếm...">
                <i class="icon-search"></i>
            </div>
            <button class="notification-btn">
                <i class="icon-bell"></i>
                <span class="badge">3</span>
            </button>
            <div class="user-menu">
                <img src="avatar.jpg" alt="User">
                <span>Nguyễn Văn A</span>
                <i class="icon-chevron-down"></i>
            </div>
        </div>
    </header>

    <div class="app-layout">
        <!-- Sidebar -->
        <aside class="sidebar">
            <nav class="sidebar-nav">
                <a href="#" class="nav-item active">
                    <i class="icon-home"></i>
                    <span>Trang chủ</span>
                </a>
                <a href="#" class="nav-item">
                    <i class="icon-users"></i>
                    <span>Quản lý lớp</span>
                </a>
                <a href="#" class="nav-item">
                    <i class="icon-clipboard"></i>
                    <span>Chấm điểm</span>
                </a>
                <a href="#" class="nav-item">
                    <i class="icon-star"></i>
                    <span>Ban chấp hành</span>
                </a>
                <a href="#" class="nav-item">
                    <i class="icon-image"></i>
                    <span>Hoạt động</span>
                </a>
            </nav>

            <div class="sidebar-footer">
                <a href="#" class="nav-item">
                    <i class="icon-settings"></i>
                    <span>Cài đặt</span>
                </a>
                <a href="#" class="nav-item">
                    <i class="icon-log-out"></i>
                    <span>Đăng xuất</span>
                </a>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <div class="page-header">
                <div class="page-header-left">
                    <h1 class="page-title">Quản lý lớp</h1>
                    <p class="page-description">Danh sách các lớp trong khoa</p>
                </div>
                <div class="page-header-right">
                    <button class="btn btn-outline">
                        <i class="icon-download"></i>
                        Export
                    </button>
                    <button class="btn btn-primary">
                        <i class="icon-plus"></i>
                        Thêm lớp
                    </button>
                </div>
            </div>

            <div class="page-content">
                <!-- Content goes here -->
            </div>
        </main>
    </div>

    <!-- Scripts -->
    <script src="./js/app.js"></script>
</body>
</html>
```

---

## 4. COMPONENT LIBRARY

### 🔘 **Buttons**

#### **HTML Structure**
```html
<!-- Primary Button -->
<button class="btn btn-primary">
    <i class="icon-plus"></i>
    <span>Thêm mới</span>
</button>

<!-- Secondary Button -->
<button class="btn btn-secondary">Button</button>

<!-- Outline Button -->
<button class="btn btn-outline">Button</button>

<!-- Ghost Button -->
<button class="btn btn-ghost">Button</button>

<!-- Danger Button -->
<button class="btn btn-danger">Xóa</button>

<!-- Icon Button -->
<button class="btn btn-icon">
    <i class="icon-edit"></i>
</button>

<!-- Sizes -->
<button class="btn btn-primary btn-sm">Small</button>
<button class="btn btn-primary">Medium</button>
<button class="btn btn-primary btn-lg">Large</button>

<!-- States -->
<button class="btn btn-primary" disabled>Disabled</button>
<button class="btn btn-primary btn-loading">
    <span class="spinner"></span>
    Loading...
</button>
```

#### **CSS**
```css
.btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: var(--space-2);
    padding: var(--space-3) var(--space-4);
    font-size: var(--text-sm);
    font-weight: var(--font-medium);
    line-height: 1;
    border: 1px solid transparent;
    border-radius: var(--radius-md);
    cursor: pointer;
    transition: all var(--duration-fast) var(--ease-out);
    user-select: none;
}

.btn:focus-visible {
    outline: none;
    box-shadow: var(--ring);
}

.btn:active {
    transform: scale(0.98);
}

.btn-primary {
    background-color: var(--primary-500);
    color: white;
}

.btn-primary:hover {
    background-color: var(--primary-600);
}

/* More styles... */
```

### 📝 **Forms**

#### **HTML Structure**
```html
<!-- Text Input -->
<div class="form-group">
    <label class="form-label" for="name">
        Họ tên <span class="required">*</span>
    </label>
    <input
        type="text"
        id="name"
        class="form-control"
        placeholder="Nhập họ tên"
        required
    >
    <span class="form-help">Vui lòng nhập đầy đủ họ và tên</span>
</div>

<!-- Input with Icon -->
<div class="form-group">
    <label class="form-label">Email</label>
    <div class="input-group">
        <span class="input-icon">
            <i class="icon-mail"></i>
        </span>
        <input type="email" class="form-control" placeholder="email@example.com">
    </div>
</div>

<!-- Select -->
<div class="form-group">
    <label class="form-label">Lớp</label>
    <select class="form-select">
        <option>Chọn lớp...</option>
        <option>Luật 01K45</option>
        <option>Luật 02K45</option>
    </select>
</div>

<!-- Textarea -->
<div class="form-group">
    <label class="form-label">Ghi chú</label>
    <textarea class="form-control" rows="4"></textarea>
</div>

<!-- Checkbox -->
<div class="form-check">
    <input type="checkbox" id="check1" class="form-check-input">
    <label for="check1" class="form-check-label">
        Tôi đồng ý với điều khoản
    </label>
</div>

<!-- Radio -->
<div class="form-radio">
    <input type="radio" id="male" name="gender" class="form-radio-input">
    <label for="male" class="form-radio-label">Nam</label>
</div>

<!-- File Upload -->
<div class="form-group">
    <label class="form-label">Upload ảnh</label>
    <div class="file-upload">
        <input type="file" id="file" accept="image/*">
        <label for="file" class="file-upload-label">
            <i class="icon-upload"></i>
            <span>Chọn ảnh hoặc kéo thả vào đây</span>
        </label>
        <div class="file-preview"></div>
    </div>
</div>

<!-- Error State -->
<div class="form-group has-error">
    <label class="form-label">Email</label>
    <input type="email" class="form-control" value="invalid">
    <span class="form-error">
        <i class="icon-alert-circle"></i>
        Email không hợp lệ
    </span>
</div>

<!-- Success State -->
<div class="form-group has-success">
    <label class="form-label">Mật khẩu</label>
    <input type="password" class="form-control" value="********">
    <span class="form-success">
        <i class="icon-check-circle"></i>
        Mật khẩu đủ mạnh
    </span>
</div>
```

### 📊 **Tables**

#### **HTML Structure**
```html
<div class="table-container">
    <!-- Table Header -->
    <div class="table-header">
        <div class="table-header-left">
            <h3>Danh sách sinh viên</h3>
            <span class="badge badge-info">120 sinh viên</span>
        </div>
        <div class="table-header-right">
            <div class="search-box">
                <input type="search" placeholder="Tìm kiếm...">
            </div>
            <button class="btn btn-outline btn-sm">
                <i class="icon-filter"></i>
                Filter
            </button>
        </div>
    </div>

    <!-- Table -->
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>
                        <input type="checkbox" class="form-check-input">
                    </th>
                    <th class="sortable">
                        STT
                        <i class="icon-chevrons-up-down"></i>
                    </th>
                    <th class="sortable sorted-asc">
                        Họ tên
                        <i class="icon-chevron-up"></i>
                    </th>
                    <th>MSSV</th>
                    <th>Lớp</th>
                    <th>Điểm</th>
                    <th class="text-right">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <input type="checkbox" class="form-check-input">
                    </td>
                    <td>1</td>
                    <td>
                        <div class="user-cell">
                            <img src="avatar.jpg" alt="Avatar" class="avatar">
                            <span>Nguyễn Văn A</span>
                        </div>
                    </td>
                    <td>1951010001</td>
                    <td>
                        <span class="badge badge-primary">Luật 01K45</span>
                    </td>
                    <td>
                        <span class="badge badge-success">95</span>
                    </td>
                    <td class="text-right">
                        <div class="table-actions">
                            <button class="btn btn-icon btn-sm" title="Xem">
                                <i class="icon-eye"></i>
                            </button>
                            <button class="btn btn-icon btn-sm" title="Sửa">
                                <i class="icon-edit"></i>
                            </button>
                            <button class="btn btn-icon btn-sm" title="Xóa">
                                <i class="icon-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                <!-- More rows... -->
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="table-footer">
        <div class="table-footer-left">
            Hiển thị <strong>1-10</strong> trong <strong>120</strong> kết quả
        </div>
        <div class="pagination">
            <button class="pagination-btn" disabled>
                <i class="icon-chevron-left"></i>
            </button>
            <button class="pagination-btn active">1</button>
            <button class="pagination-btn">2</button>
            <button class="pagination-btn">3</button>
            <span>...</span>
            <button class="pagination-btn">12</button>
            <button class="pagination-btn">
                <i class="icon-chevron-right"></i>
            </button>
        </div>
    </div>
</div>
```

### 🎴 **Cards**

```html
<!-- Basic Card -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Tiêu đề</h3>
        <button class="btn btn-ghost btn-sm btn-icon">
            <i class="icon-more-vertical"></i>
        </button>
    </div>
    <div class="card-body">
        <p>Nội dung card</p>
    </div>
    <div class="card-footer">
        <button class="btn btn-outline btn-sm">Cancel</button>
        <button class="btn btn-primary btn-sm">Save</button>
    </div>
</div>

<!-- Stat Card -->
<div class="card card-stat">
    <div class="card-body">
        <div class="stat-icon">
            <i class="icon-users"></i>
        </div>
        <div class="stat-content">
            <div class="stat-label">Tổng sinh viên</div>
            <div class="stat-value">1,245</div>
            <div class="stat-change positive">
                <i class="icon-trending-up"></i>
                12% so với tháng trước
            </div>
        </div>
    </div>
</div>

<!-- User Card -->
<div class="card card-user">
    <div class="card-body">
        <img src="avatar.jpg" alt="Avatar" class="card-avatar">
        <h3>Nguyễn Văn A</h3>
        <p class="text-muted">Bí thư chi đoàn</p>
        <div class="card-stats">
            <div>
                <strong>95</strong>
                <span>Điểm RL</span>
            </div>
            <div>
                <strong>12</strong>
                <span>Hoạt động</span>
            </div>
        </div>
    </div>
    <div class="card-footer">
        <button class="btn btn-outline btn-sm">Xem profile</button>
    </div>
</div>
```

### 🪟 **Modals**

```html
<!-- Modal Trigger -->
<button class="btn btn-primary" data-modal="exampleModal">
    Mở modal
</button>

<!-- Modal Structure -->
<div class="modal" id="exampleModal">
    <div class="modal-backdrop"></div>
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Thêm sinh viên mới</h3>
                <button class="modal-close" aria-label="Close">
                    <i class="icon-x"></i>
                </button>
            </div>
            <div class="modal-body">
                <!-- Form content -->
                <form>
                    <div class="form-group">
                        <label class="form-label">Họ tên</label>
                        <input type="text" class="form-control">
                    </div>
                    <!-- More fields... -->
                </form>
            </div>
            <div class="modal-footer">
                <button class="btn btn-outline" data-dismiss="modal">
                    Hủy
                </button>
                <button class="btn btn-primary">
                    Lưu
                </button>
            </div>
        </div>
    </div>
</div>
```

### 🏷️ **Badges & Labels**

```html
<!-- Badges -->
<span class="badge badge-primary">Primary</span>
<span class="badge badge-secondary">Secondary</span>
<span class="badge badge-success">Thành công</span>
<span class="badge badge-warning">Cảnh báo</span>
<span class="badge badge-error">Lỗi</span>
<span class="badge badge-info">Thông tin</span>

<!-- Badge with icon -->
<span class="badge badge-success">
    <i class="icon-check"></i>
    Đã duyệt
</span>

<!-- Badge with dot -->
<span class="badge badge-dot badge-success">
    Đang hoạt động
</span>

<!-- Badge pill -->
<span class="badge badge-pill badge-primary">12</span>
```

### 🔔 **Alerts & Toasts**

```html
<!-- Alert -->
<div class="alert alert-success">
    <i class="icon-check-circle"></i>
    <div>
        <strong>Thành công!</strong>
        <p>Dữ liệu đã được lưu thành công.</p>
    </div>
    <button class="alert-close">
        <i class="icon-x"></i>
    </button>
</div>

<div class="alert alert-error">
    <i class="icon-alert-circle"></i>
    <div>
        <strong>Lỗi!</strong>
        <p>Có lỗi xảy ra khi xử lý dữ liệu.</p>
    </div>
</div>

<!-- Toast (positioned) -->
<div class="toast-container">
    <div class="toast toast-success">
        <i class="icon-check-circle"></i>
        <span>Đã lưu thành công</span>
        <button class="toast-close">
            <i class="icon-x"></i>
        </button>
    </div>
</div>
```

### ⏳ **Loading States**

```html
<!-- Spinner -->
<div class="spinner"></div>
<div class="spinner spinner-lg"></div>

<!-- Skeleton Loader -->
<div class="skeleton skeleton-text"></div>
<div class="skeleton skeleton-title"></div>
<div class="skeleton skeleton-avatar"></div>
<div class="skeleton skeleton-card"></div>

<!-- Loading Overlay -->
<div class="loading-overlay">
    <div class="spinner"></div>
    <p>Đang tải dữ liệu...</p>
</div>

<!-- Progress Bar -->
<div class="progress">
    <div class="progress-bar" style="width: 60%">60%</div>
</div>
```

---

## 5. PAGE IMPROVEMENTS

### 🏠 **Dashboard (default.php)**

#### **New Layout**
```html
<div class="page-content">
    <!-- Stats Grid -->
    <div class="stats-grid">
        <div class="card card-stat">
            <div class="card-body">
                <div class="stat-icon bg-primary">
                    <i class="icon-users"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-label">Tổng sinh viên</div>
                    <div class="stat-value">1,245</div>
                    <div class="stat-change positive">
                        <i class="icon-trending-up"></i>
                        12% tăng
                    </div>
                </div>
            </div>
        </div>

        <div class="card card-stat">
            <div class="card-body">
                <div class="stat-icon bg-success">
                    <i class="icon-award"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-label">Điểm TB</div>
                    <div class="stat-value">87.5</div>
                    <div class="stat-change positive">
                        <i class="icon-trending-up"></i>
                        5% tăng
                    </div>
                </div>
            </div>
        </div>

        <div class="card card-stat">
            <div class="card-body">
                <div class="stat-icon bg-warning">
                    <i class="icon-clipboard"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-label">Đợt chấm</div>
                    <div class="stat-value">3</div>
                    <div class="stat-change">
                        Học kỳ 1 - 2023/2024
                    </div>
                </div>
            </div>
        </div>

        <div class="card card-stat">
            <div class="card-body">
                <div class="stat-icon bg-error">
                    <i class="icon-alert-triangle"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-label">Chưa chấm</div>
                    <div class="stat-value">23</div>
                    <div class="stat-change negative">
                        Cần xử lý
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="grid grid-cols-2 gap-6 mt-6">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Phân bố điểm rèn luyện</h3>
            </div>
            <div class="card-body">
                <canvas id="scoreDistributionChart"></canvas>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Thống kê theo lớp</h3>
            </div>
            <div class="card-body">
                <canvas id="classStatsChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Recent Activities -->
    <div class="card mt-6">
        <div class="card-header">
            <h3 class="card-title">Hoạt động gần đây</h3>
            <a href="#" class="text-link">Xem tất cả</a>
        </div>
        <div class="card-body">
            <div class="timeline">
                <div class="timeline-item">
                    <div class="timeline-marker bg-success"></div>
                    <div class="timeline-content">
                        <div class="timeline-header">
                            <strong>Nguyễn Văn A</strong> đã nộp minh chứng
                        </div>
                        <div class="timeline-time">5 phút trước</div>
                    </div>
                </div>
                <!-- More items... -->
            </div>
        </div>
    </div>
</div>
```

### 📋 **Bảng điểm (bangdiemView.php)**

#### **Improvements**
- ✅ Tabs cho các học kỳ
- ✅ Advanced filters (Lớp, Khoảng điểm, Trạng thái)
- ✅ Export to PDF/Excel
- ✅ Color-coded scores
- ✅ Inline editing
- ✅ Bulk actions

```html
<div class="page-content">
    <!-- Tabs -->
    <div class="tabs">
        <button class="tab active">HK1 - 2023/2024</button>
        <button class="tab">HK2 - 2023/2024</button>
        <button class="tab">HK1 - 2022/2023</button>
    </div>

    <!-- Filters Bar -->
    <div class="filters-bar">
        <div class="filter-group">
            <label>Lớp</label>
            <select class="form-select">
                <option>Tất cả</option>
                <option>Luật 01K45</option>
            </select>
        </div>

        <div class="filter-group">
            <label>Xếp loại</label>
            <select class="form-select">
                <option>Tất cả</option>
                <option>Xuất sắc</option>
                <option>Tốt</option>
                <option>Khá</option>
            </select>
        </div>

        <div class="filter-group">
            <label>Trạng thái</label>
            <select class="form-select">
                <option>Tất cả</option>
                <option>Đã duyệt</option>
                <option>Chờ duyệt</option>
            </select>
        </div>

        <button class="btn btn-outline">
            <i class="icon-filter"></i>
            Bộ lọc nâng cao
        </button>
    </div>

    <!-- Score Table with color-coded -->
    <div class="table-container">
        <table class="table table-score">
            <thead>
                <tr>
                    <th>STT</th>
                    <th>Họ tên</th>
                    <th>MSSV</th>
                    <th>Lớp</th>
                    <th>Tự chấm</th>
                    <th>Lớp chấm</th>
                    <th>Khoa chấm</th>
                    <th>Xếp loại</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1</td>
                    <td>Nguyễn Văn A</td>
                    <td>1951010001</td>
                    <td>Luật 01K45</td>
                    <td>
                        <span class="score score-excellent">95</span>
                    </td>
                    <td>
                        <span class="score score-excellent">93</span>
                    </td>
                    <td>
                        <span class="score score-excellent">92</span>
                    </td>
                    <td>
                        <span class="badge badge-success">Xuất sắc</span>
                    </td>
                    <td>
                        <button class="btn btn-icon btn-sm">
                            <i class="icon-eye"></i>
                        </button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
```

### 👥 **Quản lý lớp/SV (lopView.php, sinhvienView.php)**

#### **Grid/List Toggle View**
```html
<div class="view-controls">
    <button class="view-toggle active" data-view="grid">
        <i class="icon-grid"></i>
    </button>
    <button class="view-toggle" data-view="list">
        <i class="icon-list"></i>
    </button>
</div>

<!-- Grid View -->
<div class="student-grid">
    <div class="card card-user">
        <div class="card-body">
            <img src="avatar.jpg" alt="Avatar">
            <h4>Nguyễn Văn A</h4>
            <p>1951010001</p>
            <span class="badge badge-primary">Luật 01K45</span>
        </div>
        <div class="card-footer">
            <button class="btn btn-outline btn-sm">Xem</button>
        </div>
    </div>
    <!-- More cards... -->
</div>
```

### 👤 **Profile Page (profile.php)**

```html
<div class="profile-layout">
    <!-- Left Sidebar -->
    <aside class="profile-sidebar">
        <div class="profile-card">
            <div class="profile-avatar-wrapper">
                <img src="avatar.jpg" alt="Avatar" class="profile-avatar">
                <button class="avatar-edit-btn">
                    <i class="icon-camera"></i>
                </button>
            </div>
            <h2>Nguyễn Văn A</h2>
            <p class="text-muted">1951010001</p>
            <span class="badge badge-primary">Luật 01K45</span>

            <div class="profile-stats">
                <div>
                    <strong>92</strong>
                    <span>Điểm RL</span>
                </div>
                <div>
                    <strong>15</strong>
                    <span>Hoạt động</span>
                </div>
            </div>
        </div>

        <nav class="profile-nav">
            <a href="#info" class="active">Thông tin cá nhân</a>
            <a href="#scores">Lịch sử điểm</a>
            <a href="#activities">Hoạt động</a>
            <a href="#settings">Cài đặt</a>
        </nav>
    </aside>

    <!-- Main Content -->
    <main class="profile-content">
        <div class="card">
            <div class="card-header">
                <h3>Thông tin cá nhân</h3>
                <button class="btn btn-outline btn-sm">
                    <i class="icon-edit"></i>
                    Chỉnh sửa
                </button>
            </div>
            <div class="card-body">
                <div class="info-grid">
                    <div class="info-item">
                        <label>Họ tên</label>
                        <p>Nguyễn Văn A</p>
                    </div>
                    <div class="info-item">
                        <label>Ngày sinh</label>
                        <p>01/01/2000</p>
                    </div>
                    <!-- More fields... -->
                </div>
            </div>
        </div>
    </main>
</div>
```

---

## 6. TECHNOLOGY STACK

### 🎯 **Recommended: Option B - Balanced Approach**

#### **Frontend Framework**
```
✅ Bootstrap 5.3+ (Core framework)
   - Grid system
   - Utility classes
   - Base components

✅ Custom CSS (Override & Extensions)
   - CSS Variables (Design System)
   - Custom components
   - Animations
```

#### **Icons**
```
✅ Feather Icons (Primary)
   - 280+ icons
   - Lightweight (SVG)
   - Open source
   - CDN: https://unpkg.com/feather-icons

Alternative:
- Bootstrap Icons
- Lucide Icons
```

#### **Charts**
```
✅ Chart.js 4.x
   - Simple API
   - Responsive
   - 8 chart types
   - Well documented
```

#### **JavaScript**
```
✅ Vanilla JavaScript (Core logic)
   - Modern ES6+
   - No jQuery dependency

✅ Alpine.js 3.x (UI Interactions)
   - Lightweight (15KB)
   - Vue-like syntax
   - Perfect for sprinkles of interactivity

Example:
<div x-data="{ open: false }">
    <button @click="open = !open">Toggle</button>
    <div x-show="open">Content</div>
</div>
```

#### **Additional Libraries**
```
✅ SortableJS - Drag & drop tables
✅ Choices.js - Advanced select boxes
✅ Flatpickr - Date picker
✅ Tippy.js - Tooltips/Popovers
```

#### **Build Tools (Optional)**
```
- PostCSS (Autoprefixer, CSS minification)
- Terser (JS minification)
- No complex bundler needed
```

---

## 7. IMPLEMENTATION ROADMAP

### 📅 **Timeline: 2-3 Weeks**

---

### **WEEK 1: Foundation & Core Components**

#### **Day 1-2: Setup & Design System** ✅
- [x] Create folder structure
  ```
  css/
  ├── design-system.css    (Variables, base styles)
  ├── components.css       (Buttons, forms, etc)
  ├── layout.css          (Header, sidebar, grid)
  ├── pages.css           (Page-specific styles)
  └── responsive.css      (Media queries)
  ```
- [x] Implement CSS variables (colors, spacing, typography)
- [x] Import Google Fonts (Inter, Poppins)
- [x] Setup Feather Icons
- [x] Create base reset/normalize styles

**Files to create:**
- `css/design-system.css`
- `css/reset.css`

---

#### **Day 3: Layout Components** 🏗️
- [ ] Create new header component
  - Logo, breadcrumb, search, notifications, user menu
  - Sticky positioning with backdrop blur
  - Mobile hamburger menu
- [ ] Build sidebar navigation
  - Active states with indicator
  - Collapsible for mobile
  - Footer with logout
- [ ] Setup responsive grid system
  - Container max-width
  - Breakpoints
  - Spacing utilities

**Files to modify:**
- `index.php` (New HTML structure)
- `css/layout.css`

---

#### **Day 4-5: Core Components** 🔘
- [ ] Buttons
  - All variants (primary, secondary, outline, ghost, danger)
  - Sizes (sm, md, lg)
  - States (hover, active, disabled, loading)
  - Icon buttons
- [ ] Forms
  - Text inputs, textareas
  - Selects, checkboxes, radios
  - File uploads with preview
  - Validation states (error, success)
  - Floating labels
- [ ] Badges & Labels
  - Color variants
  - Sizes
  - With icons

**Files to create:**
- `css/components.css`
- `js/components/forms.js`

---

#### **Day 6-7: Advanced Components** 🎴
- [ ] Tables
  - Striped rows
  - Hover states
  - Sortable headers
  - Sticky header
  - Pagination
  - Responsive (mobile card view)
- [ ] Cards
  - Basic card
  - Stat card
  - User card
  - Card with header/footer
- [ ] Modals
  - Backdrop blur
  - Animations
  - Focus trap
  - Accessibility (ESC to close, ARIA)

**Files to create:**
- `js/components/table.js`
- `js/components/modal.js`

---

### **WEEK 2: Page Implementation**

#### **Day 8-9: Dashboard Page** 🏠
- [ ] Stats cards grid (4 cards)
  - Total students
  - Average score
  - Active scoring periods
  - Pending items
- [ ] Charts integration
  - Score distribution chart
  - Class statistics chart
- [ ] Recent activities timeline
- [ ] Quick actions panel

**Files to modify:**
- `default.php`
- `css/pages.css`
- `js/pages/dashboard.js`

---

#### **Day 10-11: Quản lý Lớp & Sinh viên** 👥
- [ ] Rebuild `lopView.php`
  - New table design
  - Filters
  - Search functionality
  - Add/Edit modals
- [ ] Rebuild `sinhvienView.php`
  - Grid/List toggle view
  - Avatar thumbnails
  - Bulk actions
  - Advanced filters sidebar
- [ ] Student profile page improvements

**Files to modify:**
- `process/lop/lopView.php`
- `process/lop/lopAdd.php`
- `process/lop/lopUpdate.php`
- `process/sinhvien/sinhvienView.php`
- `process/sinhvien/sinhvienAdd.php`
- `process/sinhvien/sinhvienUpdate.php`

---

#### **Day 12-13: Bảng Điểm** 📋
- [ ] Rebuild `bangdiemView.php`
  - Tabs for semesters
  - Advanced filters bar
  - Color-coded scores
  - Export buttons (PDF, Excel)
- [ ] Scoring interface (`bcs_cham.php`)
  - Better form layout
  - File upload preview
  - Progress indicator
  - Validation feedback
- [ ] Score history view

**Files to modify:**
- `process/bangdiem/bangdiemView.php`
- `process/bangdiem/bcs_cham.php`
- `process/bangdiem/bangdiemWatch.php`

---

#### **Day 14: Other Pages** 📄
- [ ] BCH management page
  - Card grid view
  - Member profiles
- [ ] VBHD (Activities) page
  - Timeline view
  - Image gallery
  - Like/Comment improvements
- [ ] Account management
  - Better table design
  - Lock/Unlock visual feedback

**Files to modify:**
- `process/bch/bchView.php`
- `process/vbhd/vbhdView.php`
- `process/taikhoan/taikhoanView.php`

---

### **WEEK 3: Polish & Optimization**

#### **Day 15-16: Animations & Interactions** ✨
- [ ] Page transitions
- [ ] Button micro-interactions
- [ ] Hover effects
- [ ] Loading states & skeletons
- [ ] Toast notifications
- [ ] Smooth scrolling

**Files to create:**
- `js/animations.js`
- `css/animations.css`

---

#### **Day 17: Mobile Optimization** 📱
- [ ] Test all pages on mobile
- [ ] Fix touch targets (<44px)
- [ ] Optimize font sizes
- [ ] Test sidebar collapse
- [ ] Fix table responsiveness
- [ ] Test modals on mobile

**Files to modify:**
- `css/responsive.css`

---

#### **Day 18: JavaScript Refactoring** ⚡
- [ ] Remove jQuery dependencies
- [ ] Rewrite in Vanilla JS
- [ ] Add Alpine.js for reactive components
- [ ] Code splitting
- [ ] Minification

**Files to modify:**
- `js/js.js` → `js/app.js`
- Create modular JS files

---

#### **Day 19: Accessibility & SEO** ♿
- [ ] Add ARIA labels
- [ ] Keyboard navigation
- [ ] Focus management
- [ ] Color contrast check (WCAG AA)
- [ ] Screen reader testing
- [ ] Semantic HTML
- [ ] Meta tags

---

#### **Day 20-21: Testing & Bug Fixes** 🐛
- [ ] Cross-browser testing
  - Chrome, Firefox, Safari, Edge
- [ ] Mobile testing
  - iOS Safari, Chrome Android
- [ ] Performance testing
  - PageSpeed Insights
  - Lighthouse audit
- [ ] User testing
- [ ] Bug fixes
- [ ] Final polish

---

## 8. TESTING CHECKLIST

### ✅ **Functional Testing**

#### **Header & Navigation**
- [ ] Logo click redirects to home
- [ ] Breadcrumb navigation works
- [ ] Search bar functional
- [ ] Notifications dropdown
- [ ] User menu dropdown
- [ ] Sidebar toggle on mobile
- [ ] Active menu item highlights
- [ ] Logout works

#### **Forms**
- [ ] All inputs accept text
- [ ] Validation shows errors
- [ ] Success states work
- [ ] File uploads work
- [ ] Select dropdowns functional
- [ ] Checkboxes/radios work
- [ ] Form submission works

#### **Tables**
- [ ] Sorting columns works
- [ ] Pagination works
- [ ] Search filters data
- [ ] Row selection works
- [ ] Bulk actions work
- [ ] Mobile card view displays

#### **Modals**
- [ ] Open/close animations
- [ ] ESC key closes
- [ ] Backdrop click closes
- [ ] Focus trap works
- [ ] Form inside modal works

---

### ✅ **Visual Testing**

#### **Layout**
- [ ] Header aligns properly
- [ ] Sidebar width correct
- [ ] Content max-width respected
- [ ] Spacing consistent (8pt grid)
- [ ] Cards align in grid

#### **Typography**
- [ ] Font families load
- [ ] Headings hierarchy correct
- [ ] Line heights readable
- [ ] Letter spacing correct

#### **Colors**
- [ ] Primary color consistent
- [ ] Semantic colors correct
- [ ] Hover states visible
- [ ] Active states highlighted

---

### ✅ **Responsive Testing**

#### **Breakpoints**
- [ ] Mobile (< 640px)
- [ ] Tablet (640px - 1024px)
- [ ] Desktop (> 1024px)

#### **Components**
- [ ] Header responsive
- [ ] Sidebar collapses
- [ ] Tables scroll or switch to cards
- [ ] Modals fit screen
- [ ] Forms stack vertically
- [ ] Images scale properly

---

### ✅ **Performance Testing**

#### **Metrics**
- [ ] PageSpeed score > 90
- [ ] First Contentful Paint < 1.5s
- [ ] Largest Contentful Paint < 2.5s
- [ ] Total Blocking Time < 300ms
- [ ] Cumulative Layout Shift < 0.1

#### **Optimizations**
- [ ] CSS minified
- [ ] JS minified
- [ ] Images optimized
- [ ] Fonts preloaded
- [ ] No unused CSS

---

### ✅ **Accessibility Testing**

#### **WCAG 2.1 Level AA**
- [ ] Color contrast ratio ≥ 4.5:1
- [ ] All interactive elements focusable
- [ ] Focus indicators visible
- [ ] ARIA labels present
- [ ] Keyboard navigation works
- [ ] Screen reader friendly
- [ ] No flashing content

---

### ✅ **Browser Compatibility**

- [ ] Chrome (latest)
- [ ] Firefox (latest)
- [ ] Safari (latest)
- [ ] Edge (latest)
- [ ] Chrome Android
- [ ] iOS Safari

---

### ✅ **User Acceptance Testing**

- [ ] Admin can manage classes
- [ ] BCH can create scoring periods
- [ ] BCS can score students
- [ ] Students can self-score
- [ ] All exports work (PDF, Excel)
- [ ] Profile update works
- [ ] Password change works

---

## 📝 IMPLEMENTATION NOTES

### **File Organization**

```
project-root/
├── css/
│   ├── reset.css              (Browser reset)
│   ├── design-system.css      (Variables, base styles)
│   ├── layout.css             (Header, sidebar, grid)
│   ├── components.css         (Reusable components)
│   ├── pages.css              (Page-specific styles)
│   ├── animations.css         (Transitions, keyframes)
│   └── responsive.css         (Media queries)
├── js/
│   ├── app.js                 (Main entry point)
│   ├── components/
│   │   ├── modal.js
│   │   ├── table.js
│   │   ├── forms.js
│   │   └── notifications.js
│   └── pages/
│       ├── dashboard.js
│       ├── scores.js
│       └── students.js
└── images/
    └── icons/                 (Custom SVG icons)
```

---

### **Coding Standards**

#### **CSS**
```css
/* Use BEM naming convention */
.block {}
.block__element {}
.block--modifier {}

/* Example */
.btn {}
.btn__icon {}
.btn--primary {}
.btn--large {}
```

#### **JavaScript**
```js
// Use modern ES6+
const app = {
  init() {
    this.bindEvents();
  },

  bindEvents() {
    // Event listeners
  }
};

// Use arrow functions
const handleClick = (e) => {
  e.preventDefault();
  // Handle click
};
```

---

### **Git Workflow**

```bash
# Create feature branch
git checkout -b feature/ui-improvement

# Commit messages format
git commit -m "feat: add new button component"
git commit -m "fix: resolve table sorting issue"
git commit -m "style: update color variables"
git commit -m "refactor: convert jQuery to vanilla JS"

# Push to remote
git push origin feature/ui-improvement
```

---

### **Documentation**

Create these files:
1. `CHANGELOG.md` - Track all changes
2. `COMPONENTS.md` - Component usage guide
3. `STYLE-GUIDE.md` - Design system reference

---

## 🎯 SUCCESS METRICS

### **Before vs After**

| Metric | Before | Target |
|--------|--------|--------|
| PageSpeed Score | ~60 | 90+ |
| Mobile-Friendly | ❌ | ✅ |
| UI Consistency | 4/10 | 9/10 |
| User Satisfaction | - | 8/10+ |
| Load Time | 3s+ | <1.5s |

---

## 🚀 NEXT STEPS

1. **Review this plan with team**
2. **Get approval from stakeholders**
3. **Setup development environment**
4. **Start Week 1 - Day 1**
5. **Daily standup to track progress**
6. **Weekly demo to show progress**

---

## 📞 CONTACT & SUPPORT

- **Developer:** [Your Name]
- **Project Manager:** [PM Name]
- **Designer:** [Designer Name]
- **Repository:** [GitHub URL]

---

**Last Updated:** 2025-10-07
**Version:** 1.0
**Status:** 🟡 Ready for Implementation
