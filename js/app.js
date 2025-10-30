/**
 * Main Application JavaScript
 * Hệ thống Chấm Điểm Rèn Luyện - Đoàn Khoa Luật Dân Sự
 * No jQuery - Pure Vanilla JavaScript
 */

(function() {
  'use strict';

  // ==================== APP INITIALIZATION ====================
  const App = {
    init() {
      this.initSidebar();
      this.initUserMenu();
      this.initModals();
      this.initToasts();
      this.initForms();
      this.initTables();
      this.initFeatherIcons();
      this.initActiveNav();
    },

    // Initialize Feather Icons
    initFeatherIcons() {
      if (typeof feather !== 'undefined') {
        feather.replace();
      }
    },

    // Active Navigation based on URL
    initActiveNav() {
      const currentPath = window.location.search;
      const navItems = document.querySelectorAll('.nav-item');

      navItems.forEach(item => {
        const href = item.getAttribute('href');
        if (href && href.includes(currentPath) && currentPath !== '') {
          navItems.forEach(i => i.classList.remove('active'));
          item.classList.add('active');
        }
      });
    },

    // ==================== SIDEBAR ====================
    initSidebar() {
      const sidebarToggle = document.getElementById('sidebarToggle');
      const sidebar = document.getElementById('sidebar');
      const sidebarOverlay = document.getElementById('sidebarOverlay');
      const body = document.body;

      if (!sidebarToggle || !sidebar) return;

      // Toggle sidebar
      sidebarToggle.addEventListener('click', (e) => {
        e.stopPropagation();
        if (window.innerWidth <= 768) {
          const isOpen = sidebar.classList.toggle('show');
          body.classList.toggle('sidebar-open', isOpen);
          if (sidebarOverlay) {
            sidebarOverlay.style.display = isOpen ? 'block' : 'none';
          }
        } else {
          sidebar.classList.toggle('collapsed');
          body.classList.toggle('sidebar-collapsed');
          localStorage.setItem('sidebar-collapsed', sidebar.classList.contains('collapsed'));
        }
      });

      // Close sidebar when clicking overlay (mobile)
      if (sidebarOverlay) {
        sidebarOverlay.addEventListener('click', () => {
          sidebar.classList.remove('show');
          body.classList.remove('sidebar-open');
          sidebarOverlay.style.display = 'none';
        });
      }

      // Close sidebar when clicking outside (mobile)
      document.addEventListener('click', (e) => {
        if (window.innerWidth <= 768) {
          if (!sidebar.contains(e.target) && !sidebarToggle.contains(e.target)) {
            sidebar.classList.remove('show');
            body.classList.remove('sidebar-open');
            if (sidebarOverlay) {
              sidebarOverlay.style.display = 'none';
            }
          }
        }
      });

      // Restore sidebar state from localStorage
      const sidebarCollapsed = localStorage.getItem('sidebar-collapsed') === 'true';
      if (sidebarCollapsed && window.innerWidth > 768) {
        sidebar.classList.add('collapsed');
        body.classList.add('sidebar-collapsed');
      }

      // Remove init class after applying proper classes
      document.documentElement.classList.remove('sidebar-collapsed-init');

      // Handle window resize
      window.addEventListener('resize', () => {
        if (window.innerWidth > 768) {
          sidebar.classList.remove('show');
          body.classList.remove('sidebar-open');
          if (sidebarOverlay) {
            sidebarOverlay.style.display = 'none';
          }
        } else {
          sidebar.classList.remove('collapsed');
          body.classList.remove('sidebar-collapsed');
        }
      });
    },

    // ==================== USER MENU ====================
    initUserMenu() {
      const userMenu = document.getElementById('userMenu');
      if (!userMenu) return;

      userMenu.addEventListener('click', (e) => {
        e.stopPropagation();
        userMenu.classList.toggle('active');
        // Re-initialize feather icons for dropdown
        setTimeout(() => {
          if (typeof feather !== 'undefined') {
            feather.replace();
          }
        }, 50);
      });

      // Close dropdown when clicking outside
      document.addEventListener('click', (e) => {
        if (!userMenu.contains(e.target)) {
          userMenu.classList.remove('active');
        }
      });

      // Prevent dropdown from closing when clicking inside
      const userDropdown = userMenu.querySelector('.user-dropdown');
      if (userDropdown) {
        userDropdown.addEventListener('click', (e) => {
          e.stopPropagation();
        });
      }
    },

    // ==================== MODALS ====================
    initModals() {
      const modalTriggers = document.querySelectorAll('[data-modal]');
      const modals = document.querySelectorAll('.modal');

      modalTriggers.forEach(trigger => {
        trigger.addEventListener('click', (e) => {
          e.preventDefault();
          const modalId = trigger.getAttribute('data-modal');
          this.openModal(modalId);
        });
      });

      modals.forEach(modal => {
        // Close button
        const closeBtn = modal.querySelector('.modal-close, [data-dismiss="modal"]');
        if (closeBtn) {
          closeBtn.addEventListener('click', () => {
            this.closeModal(modal);
          });
        }

        // Backdrop click
        const backdrop = modal.querySelector('.modal-backdrop');
        if (backdrop) {
          backdrop.addEventListener('click', () => {
            this.closeModal(modal);
          });
        }

        // ESC key
        document.addEventListener('keydown', (e) => {
          if (e.key === 'Escape' && modal.classList.contains('show')) {
            this.closeModal(modal);
          }
        });
      });
    },

    openModal(modalId) {
      const modal = document.getElementById(modalId);
      if (!modal) return;

      modal.classList.add('show');
      document.body.classList.add('modal-open');
      document.body.style.overflow = 'hidden';

      // Focus trap
      const focusableElements = modal.querySelectorAll(
        'button, [href], input, select, textarea, [tabindex]:not([tabindex="-1"])'
      );
      if (focusableElements.length) {
        focusableElements[0].focus();
      }
    },

    closeModal(modal) {
      modal.classList.remove('show');
      document.body.classList.remove('modal-open');
      document.body.style.overflow = '';
    },

    // ==================== TOASTS ====================
    initToasts() {
      // Create toast container if not exists
      if (!document.querySelector('.toast-container')) {
        const container = document.createElement('div');
        container.className = 'toast-container';
        document.body.appendChild(container);
      }
    },

    showToast(message, type = 'info', duration = 3000) {
      const container = document.querySelector('.toast-container');
      if (!container) return;

      const icons = {
        success: '<i data-feather="check-circle"></i>',
        error: '<i data-feather="alert-circle"></i>',
        warning: '<i data-feather="alert-triangle"></i>',
        info: '<i data-feather="info"></i>'
      };

      const toast = document.createElement('div');
      toast.className = `toast toast-${type}`;
      toast.innerHTML = `
        ${icons[type] || icons.info}
        <span>${message}</span>
        <button class="toast-close">
          <i data-feather="x"></i>
        </button>
      `;

      container.appendChild(toast);

      // Re-initialize feather icons
      if (typeof feather !== 'undefined') {
        feather.replace();
      }

      // Close button
      const closeBtn = toast.querySelector('.toast-close');
      closeBtn.addEventListener('click', () => {
        this.removeToast(toast);
      });

      // Auto remove after duration
      if (duration > 0) {
        setTimeout(() => {
          this.removeToast(toast);
        }, duration);
      }
    },

    removeToast(toast) {
      toast.style.animation = 'slideOutRight 0.3s ease-out';
      setTimeout(() => {
        toast.remove();
      }, 300);
    },

    // ==================== FORMS ====================
    initForms() {
      // File upload preview
      const fileInputs = document.querySelectorAll('input[type="file"]');
      fileInputs.forEach(input => {
        input.addEventListener('change', (e) => {
          this.handleFilePreview(e.target);
        });
      });

      // Form validation
      const forms = document.querySelectorAll('.needs-validation');
      forms.forEach(form => {
        form.addEventListener('submit', (e) => {
          if (!form.checkValidity()) {
            e.preventDefault();
            e.stopPropagation();
          }
          form.classList.add('was-validated');
        });
      });
    },

    handleFilePreview(input) {
      const files = input.files;
      if (!files || files.length === 0) return;

      const preview = input.parentElement.querySelector('.file-preview');
      if (!preview) return;

      preview.innerHTML = '';

      Array.from(files).forEach(file => {
        if (file.type.startsWith('image/')) {
          const reader = new FileReader();
          reader.onload = (e) => {
            const img = document.createElement('img');
            img.src = e.target.result;
            img.style.maxWidth = '200px';
            img.style.marginTop = '10px';
            img.style.borderRadius = 'var(--radius-md)';
            preview.appendChild(img);
          };
          reader.readAsDataURL(file);
        } else {
          const fileInfo = document.createElement('div');
          fileInfo.className = 'file-info';
          fileInfo.textContent = file.name;
          fileInfo.style.marginTop = '10px';
          fileInfo.style.padding = '10px';
          fileInfo.style.backgroundColor = 'var(--neutral-100)';
          fileInfo.style.borderRadius = 'var(--radius-md)';
          preview.appendChild(fileInfo);
        }
      });
    },

    // ==================== TABLES ====================
    initTables() {
      // Sortable table headers
      const sortableHeaders = document.querySelectorAll('.table th.sortable');
      sortableHeaders.forEach(header => {
        header.addEventListener('click', () => {
          this.sortTable(header);
        });
      });

      // Select all checkbox
      const selectAllCheckbox = document.querySelector('.table thead input[type="checkbox"]');
      if (selectAllCheckbox) {
        selectAllCheckbox.addEventListener('change', (e) => {
          const checkboxes = document.querySelectorAll('.table tbody input[type="checkbox"]');
          checkboxes.forEach(checkbox => {
            checkbox.checked = e.target.checked;
          });
        });
      }
    },

    sortTable(header) {
      const table = header.closest('table');
      const tbody = table.querySelector('tbody');
      const rows = Array.from(tbody.querySelectorAll('tr'));
      const columnIndex = Array.from(header.parentElement.children).indexOf(header);
      const isAscending = header.classList.contains('sorted-asc');

      // Remove all sorted classes
      table.querySelectorAll('th').forEach(th => {
        th.classList.remove('sorted-asc', 'sorted-desc');
      });

      // Add sorted class
      header.classList.add(isAscending ? 'sorted-desc' : 'sorted-asc');

      // Sort rows
      rows.sort((a, b) => {
        const aValue = a.children[columnIndex].textContent.trim();
        const bValue = b.children[columnIndex].textContent.trim();

        const aNum = parseFloat(aValue);
        const bNum = parseFloat(bValue);

        if (!isNaN(aNum) && !isNaN(bNum)) {
          return isAscending ? bNum - aNum : aNum - bNum;
        }

        return isAscending
          ? bValue.localeCompare(aValue)
          : aValue.localeCompare(bValue);
      });

      // Reorder rows
      rows.forEach(row => tbody.appendChild(row));
    },

    // ==================== UTILITIES ====================
    // Debounce function
    debounce(func, wait) {
      let timeout;
      return function executedFunction(...args) {
        const later = () => {
          clearTimeout(timeout);
          func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
      };
    },

    // Show loading overlay
    showLoading(message = 'Đang tải...') {
      const existing = document.querySelector('.loading-overlay');
      if (existing) return;

      const overlay = document.createElement('div');
      overlay.className = 'loading-overlay';
      overlay.innerHTML = `
        <div class="spinner spinner-lg"></div>
        <p>${message}</p>
      `;
      document.body.appendChild(overlay);
    },

    hideLoading() {
      const overlay = document.querySelector('.loading-overlay');
      if (overlay) {
        overlay.remove();
      }
    },

    // Confirm dialog
    confirm(message, callback) {
      if (window.confirm(message)) {
        callback();
      }
    }
  };

  // ==================== SEARCH FUNCTIONALITY ====================
  const Search = {
    init() {
      const searchInput = document.querySelector('.search-input');
      if (!searchInput) return;

      searchInput.addEventListener('input', App.debounce((e) => {
        this.performSearch(e.target.value);
      }, 300));
    },

    performSearch(query) {
      if (!query) return;
      // Implement search logic here
      console.log('Searching for:', query);
    }
  };

  // ==================== AJAX UTILITIES ====================
  const Ajax = {
    async request(url, options = {}) {
      const defaults = {
        method: 'GET',
        headers: {
          'Content-Type': 'application/json'
        }
      };

      const config = { ...defaults, ...options };

      try {
        const response = await fetch(url, config);
        if (!response.ok) {
          throw new Error(`HTTP error! status: ${response.status}`);
        }
        return await response.json();
      } catch (error) {
        console.error('Ajax request failed:', error);
        App.showToast('Có lỗi xảy ra khi tải dữ liệu', 'error');
        throw error;
      }
    },

    get(url) {
      return this.request(url);
    },

    post(url, data) {
      return this.request(url, {
        method: 'POST',
        body: JSON.stringify(data)
      });
    },

    put(url, data) {
      return this.request(url, {
        method: 'PUT',
        body: JSON.stringify(data)
      });
    },

    delete(url) {
      return this.request(url, {
        method: 'DELETE'
      });
    }
  };

  // ==================== INITIALIZE ON DOM READY ====================
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => {
      App.init();
      Search.init();
    });
  } else {
    App.init();
    Search.init();
  }

  // Expose App and Ajax to global scope
  window.App = App;
  window.Ajax = Ajax;

})();

// ==================== KEYFRAMES FOR ANIMATIONS ====================
const style = document.createElement('style');
style.textContent = `
  @keyframes slideOutRight {
    from {
      opacity: 1;
      transform: translateX(0);
    }
    to {
      opacity: 0;
      transform: translateX(100%);
    }
  }
`;
document.head.appendChild(style);
