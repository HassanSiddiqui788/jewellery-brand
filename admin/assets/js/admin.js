/**
 * LOREM Atelier — Luxury Jewellery Admin Panel Scripts
 * Pure Vanilla JavaScript (Zero external dependencies)
 */

(function () {
    'use strict';

    /* ======================================================================
       1. Core UI Namespace: Toasts, Modals & Sidebar Drawer
       ====================================================================== */
    const AdminUI = {
        pendingDeleteCallback: null,

        init: function () {
            this.initSidebar();
            this.initModals();
            this.initChartSwitcher();
            this.initDropzones();
            this.initProductsPage();
            this.initCategoriesPage();
            this.initReviewsPage();
            this.initOrdersPage();
            this.initCustomersPage();
            this.initInventoryPage();
            this.initMessagesPage();
            this.initSettingsPage();
        },

        toast: function (message, type = 'success') {
            const container = document.getElementById('adminToastContainer');
            if (!container) return;

            const toast = document.createElement('div');
            toast.className = `admin-toast ${type}`;

            const iconClass = type === 'error'
                ? 'fas fa-exclamation-triangle'
                : 'fas fa-check-circle';

            toast.innerHTML = `
                <i class="${iconClass}" aria-hidden="true"></i>
                <span style="flex:1;">${this.escapeHtml(message)}</span>
                <button type="button" style="background:none;border:none;color:rgba(255,255,255,0.65);font-size:12px;" aria-label="Dismiss">&times;</button>
            `;

            toast.querySelector('button').addEventListener('click', () => toast.remove());
            container.appendChild(toast);

            setTimeout(() => {
                if (toast.parentNode) {
                    toast.style.opacity = '0';
                    toast.style.transform = 'translateY(6px)';
                    toast.style.transition = 'all 0.2s ease';
                    setTimeout(() => toast.remove(), 220);
                }
            }, 3500);
        },

        showAlert: function (containerId, message, type = 'success') {
            const box = document.getElementById(containerId);
            if (!box) return;
            box.className = `admin-alert admin-alert-${type}`;
            box.innerHTML = `
                <span><i class="fas ${type === 'error' ? 'fa-exclamation-triangle' : 'fa-check-circle'}" style="margin-right:8px;"></i>${this.escapeHtml(message)}</span>
                <button type="button" style="background:none;border:none;color:inherit;font-size:16px;" aria-label="Close">&times;</button>
            `;
            box.style.display = 'flex';
            box.querySelector('button').addEventListener('click', () => {
                box.style.display = 'none';
            });
        },

        escapeHtml: function (str) {
            return String(str)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        },

        openModal: function (modalId) {
            const modal = document.getElementById(modalId);
            if (!modal) return;
            modal.classList.add('open');
            modal.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';
        },

        closeModal: function (modalId) {
            const modal = document.getElementById(modalId);
            if (!modal) return;
            modal.classList.remove('open');
            modal.setAttribute('aria-hidden', 'true');
            if (!document.querySelector('.admin-modal-overlay.open')) {
                document.body.style.overflow = '';
            }
        },

        confirmDelete: function ({ title, message, onConfirm }) {
            const titleEl = document.getElementById('deleteModalTitle');
            const msgEl = document.getElementById('deleteModalMessage');
            if (titleEl) titleEl.textContent = title || 'Confirm Deletion';
            if (msgEl) msgEl.textContent = message || 'Are you sure you want to remove this item? This action cannot be undone.';
            this.pendingDeleteCallback = onConfirm;
            this.openModal('adminDeleteModal');
        },

        /* ------------------------------------------------------------------
           Sidebar Mobile Drawer
           ------------------------------------------------------------------ */
        initSidebar: function () {
            const sidebar = document.getElementById('adminSidebar');
            const backdrop = document.getElementById('sidebarBackdrop');
            const openBtn = document.getElementById('mobileSidebarToggle');
            const closeBtn = document.getElementById('sidebarCloseBtn');

            if (!sidebar) return;

            const toggle = (show) => {
                sidebar.classList.toggle('open', show);
                if (backdrop) backdrop.classList.toggle('open', show);
            };

            if (openBtn) openBtn.addEventListener('click', () => toggle(true));
            if (closeBtn) closeBtn.addEventListener('click', () => toggle(false));
            if (backdrop) backdrop.addEventListener('click', () => toggle(false));
        },

        /* ------------------------------------------------------------------
           Modal Backdrop & Confirmation Handler
           ------------------------------------------------------------------ */
        initModals: function () {
            document.querySelectorAll('.admin-modal-overlay').forEach((overlay) => {
                overlay.addEventListener('click', (e) => {
                    if (e.target === overlay) {
                        this.closeModal(overlay.id);
                    }
                });
            });

            document.querySelectorAll('[data-close-modal]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const id = btn.getAttribute('data-close-modal');
                    this.closeModal(id);
                });
            });

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') {
                    document.querySelectorAll('.admin-modal-overlay.open').forEach((m) => {
                        this.closeModal(m.id);
                    });
                }
            });

            const confirmBtn = document.getElementById('confirmDeleteBtn');
            if (confirmBtn) {
                confirmBtn.addEventListener('click', () => {
                    if (typeof this.pendingDeleteCallback === 'function') {
                        this.pendingDeleteCallback();
                        this.pendingDeleteCallback = null;
                    }
                    this.closeModal('adminDeleteModal');
                });
            }
        },

        /* ------------------------------------------------------------------
           Dashboard Monthly Sales Chart Range Switcher (6M vs 12M)
           ------------------------------------------------------------------ */
        initChartSwitcher: function () {
            const rangeBtns = document.querySelectorAll('.chart-range-btn');
            const bars = document.querySelectorAll('.sales-bar-col');
            const totalRevEl = document.getElementById('chartTotalRevenue');
            const totalOrdEl = document.getElementById('chartTotalOrders');

            if (!rangeBtns.length || !bars.length) return;

            rangeBtns.forEach((btn) => {
                btn.addEventListener('click', () => {
                    rangeBtns.forEach((b) => b.classList.remove('active'));
                    btn.classList.add('active');

                    const months = parseInt(btn.getAttribute('data-months') || '12', 10);
                    const totalCount = bars.length;
                    let sumRev = 0;
                    let sumOrd = 0;

                    bars.forEach((col, idx) => {
                        const visible = idx >= totalCount - months;
                        col.style.display = visible ? 'flex' : 'none';
                        if (visible) {
                            sumRev += parseFloat(col.getAttribute('data-revenue') || '0');
                            sumOrd += parseInt(col.getAttribute('data-orders') || '0', 10);
                        }
                    });

                    if (totalRevEl) {
                        totalRevEl.textContent = '$' + sumRev.toLocaleString('en-US', { minimumFractionDigits: 0 });
                    }
                    if (totalOrdEl) {
                        totalOrdEl.textContent = sumOrd + ' orders';
                    }
                });
            });
        },

        /* ------------------------------------------------------------------
           Reusable Image Dropzone Previewer
           ------------------------------------------------------------------ */
        initDropzones: function () {
            document.querySelectorAll('[data-dropzone]').forEach((zone) => {
                const inputId = zone.getAttribute('data-dropzone');
                if (inputId === 'prodImagesInput') return; // Managed with multi-image gallery state in initProductsPage
                const previewId = zone.getAttribute('data-preview');
                const multiple = zone.getAttribute('data-multiple') === 'true';
                const input = document.getElementById(inputId);
                const previewBox = document.getElementById(previewId);

                if (!input || !previewBox) return;

                zone.addEventListener('click', () => input.click());

                zone.addEventListener('dragover', (e) => {
                    e.preventDefault();
                    zone.classList.add('dragover');
                });

                zone.addEventListener('dragleave', () => {
                    zone.classList.remove('dragover');
                });

                zone.addEventListener('drop', (e) => {
                    e.preventDefault();
                    zone.classList.remove('dragover');
                    if (e.dataTransfer && e.dataTransfer.files.length) {
                        if (typeof DataTransfer !== 'undefined') {
                            const dt = new DataTransfer();
                            Array.from(e.dataTransfer.files).forEach((f, idx) => {
                                if (!multiple && idx > 0) return;
                                dt.items.add(f);
                            });
                            input.files = dt.files;
                        }
                        this.handleFiles(input.files, previewBox, multiple);
                    }
                });

                input.addEventListener('change', () => {
                    if (input.files && input.files.length) {
                        this.handleFiles(input.files, previewBox, multiple);
                    }
                });
            });
        },

        handleFiles: function (files, previewBox, multiple) {
            if (!multiple) {
                previewBox.innerHTML = '';
            }
            const fileArr = Array.from(files);
            fileArr.forEach((file) => {
                if (!file.type.startsWith('image/')) {
                    this.toast(`"${file.name}" is not a valid image file.`, 'error');
                    return;
                }
                const reader = new FileReader();
                reader.onload = (ev) => {
                    this.appendPreviewThumb(previewBox, ev.target.result, file.name);
                };
                reader.readAsDataURL(file);
            });
        },

        appendPreviewThumb: function (previewBox, src, altText) {
            const item = document.createElement('div');
            item.className = 'preview-item';
            const isFirst = previewBox.children.length === 0;
            item.innerHTML = `
                <img src="${src}" alt="${this.escapeHtml(altText || 'Preview')}">
                ${isFirst ? '<span class="preview-badge">Main</span>' : ''}
                <button type="button" class="preview-remove" title="Remove image" aria-label="Remove image">&times;</button>
            `;
            item.querySelector('.preview-remove').addEventListener('click', (e) => {
                e.stopPropagation();
                item.remove();
                // Ensure remaining first item gets the Main badge
                if (previewBox.children.length > 0 && !previewBox.querySelector('.preview-badge')) {
                    const badge = document.createElement('span');
                    badge.className = 'preview-badge';
                    badge.textContent = 'Main';
                    previewBox.children[0].appendChild(badge);
                }
            });
            previewBox.appendChild(item);
        },

        /* ------------------------------------------------------------------
           Empty State & Unified Table Paginator
           ------------------------------------------------------------------ */
        updateEmptyState: function (itemsSelector, emptyId) {
            const emptyEl = document.getElementById(emptyId);
            if (!emptyEl) return;
            const visibleCount = Array.from(document.querySelectorAll(itemsSelector))
                .filter((el) => el.style.display !== 'none').length;
            emptyEl.classList.toggle('visible', visibleCount === 0);
        },

        createTablePaginator: function ({ tableBody, emptyStateId, matchesRow, defaultPerPage = 10 }) {
            if (!tableBody) return { refresh: () => {} };
            const tableWrap = tableBody.closest('.admin-table-wrap');
            if (!tableWrap || !tableWrap.parentNode) return { refresh: () => {} };

            let bar = tableWrap.parentNode.querySelector('.admin-pagination-bar');
            if (!bar) {
                bar = document.createElement('div');
                bar.className = 'admin-pagination-bar';
                tableWrap.insertAdjacentElement('afterend', bar);
            }

            let perPage = defaultPerPage;
            let currentPage = 1;

            const buildPageRange = (page, totalPages) => {
                if (totalPages <= 7) {
                    return Array.from({ length: totalPages }, (_, i) => i + 1);
                }
                const list = [1];
                const start = Math.max(2, page - 1);
                const end = Math.min(totalPages - 1, page + 1);
                if (start > 2) list.push('...');
                for (let p = start; p <= end; p++) list.push(p);
                if (end < totalPages - 1) list.push('...');
                list.push(totalPages);
                return list;
            };

            const renderBar = (totalMatched, totalPages) => {
                if (totalMatched === 0) {
                    bar.style.display = 'none';
                    return;
                }
                bar.style.display = 'flex';
                const startIdx = (currentPage - 1) * perPage + 1;
                const endIdx = Math.min(totalMatched, currentPage * perPage);
                const pageBtns = buildPageRange(currentPage, totalPages).map((p) => {
                    if (p === '...') return '<span class="pagination-ellipsis">&hellip;</span>';
                    return `<button type="button" class="pagination-btn ${p === currentPage ? 'active' : ''}" data-page="${p}" aria-label="Page ${p}">${p}</button>`;
                }).join('');

                bar.innerHTML = `
                    <div class="pagination-info">Showing <strong>${startIdx}&ndash;${endIdx}</strong> of <strong>${totalMatched}</strong> item(s)</div>
                    <div class="pagination-controls">
                        <label class="pagination-size-wrap">
                            <span>Per page:</span>
                            <select class="pagination-per-page" aria-label="Rows per page">
                                ${[10, 25, 50, 100].map((n) => `<option value="${n}" ${n === perPage ? 'selected' : ''}>${n}</option>`).join('')}
                            </select>
                        </label>
                        <div class="pagination-pages">
                            <button type="button" class="pagination-btn" data-page="${currentPage - 1}" ${currentPage <= 1 ? 'disabled' : ''} aria-label="Previous page"><i class="fas fa-chevron-left" aria-hidden="true"></i></button>
                            ${pageBtns}
                            <button type="button" class="pagination-btn" data-page="${currentPage + 1}" ${currentPage >= totalPages ? 'disabled' : ''} aria-label="Next page"><i class="fas fa-chevron-right" aria-hidden="true"></i></button>
                        </div>
                    </div>
                `;
            };

            const apply = (resetPage = false) => {
                if (resetPage) currentPage = 1;
                const allRows = Array.from(tableBody.querySelectorAll('tr'));
                const matched = [];
                allRows.forEach((row) => {
                    if (!matchesRow || matchesRow(row)) {
                        matched.push(row);
                    } else {
                        row.style.display = 'none';
                    }
                });

                const totalMatched = matched.length;
                const totalPages = Math.max(1, Math.ceil(totalMatched / perPage));
                if (currentPage > totalPages) currentPage = totalPages;

                const sliceStart = (currentPage - 1) * perPage;
                const sliceEnd = sliceStart + perPage;
                matched.forEach((row, idx) => {
                    row.style.display = (idx >= sliceStart && idx < sliceEnd) ? '' : 'none';
                });

                if (emptyStateId) {
                    const emptyEl = document.getElementById(emptyStateId);
                    if (emptyEl) emptyEl.classList.toggle('visible', totalMatched === 0);
                }

                renderBar(totalMatched, totalPages);
            };

            bar.addEventListener('click', (e) => {
                const btn = e.target.closest('.pagination-btn[data-page]');
                if (!btn || btn.disabled) return;
                const targetPage = parseInt(btn.getAttribute('data-page') || '1', 10);
                if (!isNaN(targetPage) && targetPage !== currentPage) {
                    currentPage = Math.max(1, targetPage);
                    apply(false);
                    tableWrap.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                }
            });

            bar.addEventListener('change', (e) => {
                const sel = e.target.closest('.pagination-per-page');
                if (!sel) return;
                perPage = Math.max(1, parseInt(sel.value || '10', 10));
                apply(true);
            });

            apply(true);
            return { refresh: apply };
        },

        /* ------------------------------------------------------------------
           Products Management Page
           ------------------------------------------------------------------ */
        initProductsPage: function () {
            const tableBody = document.getElementById('productsTableBody');
            if (!tableBody) return;

            const searchInput = document.getElementById('productSearch');
            const categorySelect = document.getElementById('productCategoryFilter');
            const statusSelect = document.getElementById('productStatusFilter');
            const formPanel = document.getElementById('productFormPanel');
            const productForm = document.getElementById('productForm');
            const formTitle = document.getElementById('productFormTitle');
            const openAddBtn = document.getElementById('openAddProductBtn');
            const emptyAddBtn = document.getElementById('emptyAddProductBtn');
            const cancelFormBtn = document.getElementById('cancelProductFormBtn');
            const resetFilterBtn = document.getElementById('resetProductFiltersBtn');
            const previewBox = document.getElementById('productImagePreviews');

            const paginator = this.createTablePaginator({
                tableBody,
                emptyStateId: 'productsEmptyState',
                defaultPerPage: 10,
                matchesRow: (row) => {
                    const q = (searchInput?.value || '').trim().toLowerCase();
                    const cat = categorySelect?.value || 'all';
                    const status = statusSelect?.value || 'all';
                    const name = (row.getAttribute('data-name') || '').toLowerCase();
                    const sku = (row.getAttribute('data-sku') || '').toLowerCase();
                    const rCat = row.getAttribute('data-category') || '';
                    const rStatus = row.getAttribute('data-status') || '';

                    const matchQ = !q || name.includes(q) || sku.includes(q);
                    const matchCat = cat === 'all' || rCat === cat;
                    const matchStatus = status === 'all' || rStatus === status;
                    return matchQ && matchCat && matchStatus;
                },
            });

            const filterRows = (resetPage = true) => paginator.refresh(resetPage);

            [searchInput, categorySelect, statusSelect].forEach((el) => {
                if (el) el.addEventListener(el.tagName === 'INPUT' ? 'input' : 'change', () => filterRows(true));
            });

            if (resetFilterBtn) {
                resetFilterBtn.addEventListener('click', () => {
                    if (searchInput) searchInput.value = '';
                    if (categorySelect) categorySelect.value = 'all';
                    if (statusSelect) statusSelect.value = 'all';
                    filterRows(true);
                });
            }

            const openForm = (mode = 'add', data = null) => {
                if (!formPanel || !productForm) return;
                const savedToken = csrfInput ? csrfInput.value : '';
                productForm.reset();
                if (csrfInput && savedToken) csrfInput.value = savedToken;
                if (fileInput) fileInput.value = '';
                galleryItems = [];
                previewBox.innerHTML = '';
                document.getElementById('editingProductId').value = '';

                if (mode === 'edit' && data) {
                    formTitle.textContent = 'Edit Product: ' + data.name;
                    document.getElementById('editingProductId').value = data.id;
                    document.getElementById('prodName').value = data.name;
                    document.getElementById('prodCategory').value = data.category;
                    document.getElementById('prodPrice').value = data.price;
                    document.getElementById('prodDiscountPrice').value = data.discount_price || '';
                    if (document.getElementById('prodSku')) document.getElementById('prodSku').value = data.sku || '';
                    document.getElementById('prodStock').value = data.stock;
                    if (document.getElementById('prodThreshold')) document.getElementById('prodThreshold').value = (data.low_stock_threshold ?? 5);
                    if (document.getElementById('prodAvailability')) document.getElementById('prodAvailability').value = data.is_available === false ? '0' : '1';
                    document.getElementById('prodStatus').value = data.status;
                    if (featuredInput) featuredInput.value = data.is_featured ? '1' : '0';
                    document.getElementById('prodDescription').value = data.description || '';

                    (data.images || []).forEach((imgPath, idx) => {
                        const rel = imgPath.startsWith('../') ? imgPath.slice(3) : imgPath;
                        const src = imgPath.startsWith('data:') || imgPath.startsWith('../') || imgPath.startsWith('http')
                            ? imgPath
                            : '../' + rel;
                        galleryItems.push({
                            type: 'existing',
                            path: rel,
                            src,
                            label: data.name,
                            isMain: idx === 0,
                        });
                    });
                    renderGalleryPreviews();
                } else {
                    formTitle.textContent = 'Add New Jewellery Product';
                    document.getElementById('prodStatus').value = 'Active';
                    if (featuredInput) featuredInput.value = '0';
                    if (document.getElementById('prodSku')) document.getElementById('prodSku').value = '';
                    document.getElementById('prodStock').value = '15';
                    if (document.getElementById('prodThreshold')) document.getElementById('prodThreshold').value = '5';
                    if (document.getElementById('prodAvailability')) document.getElementById('prodAvailability').value = '1';
                }

                formPanel.classList.add('active');
                formPanel.scrollIntoView({ behavior: 'smooth', block: 'start' });
            };

            const fileInput = document.getElementById('prodImagesInput');
            const dropzone = document.querySelector('[data-dropzone="prodImagesInput"]');
            const csrfInput = document.getElementById('adminCsrfToken');
            const featuredInput = document.getElementById('prodFeatured');
            const countLabel = document.getElementById('productsCountLabel');
            let galleryItems = [];

            const formatPkr = (amount) => 'Rs. ' + Math.round(Number(amount) || 0).toLocaleString('en-US');

            const renderGalleryPreviews = () => {
                previewBox.innerHTML = '';
                if (galleryItems.length && !galleryItems.some((it) => it.isMain)) {
                    galleryItems[0].isMain = true;
                }
                galleryItems.forEach((item, idx) => {
                    const box = document.createElement('div');
                    box.className = 'preview-item' + (item.isMain ? ' is-main' : '');
                    box.innerHTML = `
                        <img src="${this.escapeHtml(item.src)}" alt="${this.escapeHtml(item.label || 'Product image')}">
                        ${item.isMain
                            ? '<span class="preview-badge">Main</span>'
                            : '<button type="button" class="preview-set-main" title="Set as main thumbnail">Set Main</button>'}
                        <button type="button" class="preview-remove" title="Remove image" aria-label="Remove image">&times;</button>
                    `;
                    const setMainBtn = box.querySelector('.preview-set-main');
                    if (setMainBtn) {
                        setMainBtn.addEventListener('click', (ev) => {
                            ev.stopPropagation();
                            galleryItems.forEach((g, i) => { g.isMain = (i === idx); });
                            renderGalleryPreviews();
                        });
                    }
                    box.querySelector('.preview-remove').addEventListener('click', (ev) => {
                        ev.stopPropagation();
                        galleryItems.splice(idx, 1);
                        renderGalleryPreviews();
                    });
                    previewBox.appendChild(box);
                });
            };

            const addNewFiles = (fileList) => {
                Array.from(fileList || []).forEach((file) => {
                    if (!file.type.startsWith('image/')) {
                        this.toast(`"${file.name}" is not a valid image file.`, 'error');
                        return;
                    }
                    const reader = new FileReader();
                    reader.onload = (ev) => {
                        galleryItems.push({
                            type: 'new',
                            file,
                            src: ev.target.result,
                            label: file.name,
                            isMain: galleryItems.length === 0,
                        });
                        renderGalleryPreviews();
                    };
                    reader.readAsDataURL(file);
                });
            };

            if (dropzone && fileInput) {
                dropzone.addEventListener('click', () => fileInput.click());
                dropzone.addEventListener('dragover', (e) => { e.preventDefault(); dropzone.classList.add('dragover'); });
                dropzone.addEventListener('dragleave', () => dropzone.classList.remove('dragover'));
                dropzone.addEventListener('drop', (e) => {
                    e.preventDefault();
                    dropzone.classList.remove('dragover');
                    if (e.dataTransfer && e.dataTransfer.files.length) {
                        addNewFiles(e.dataTransfer.files);
                    }
                });
                fileInput.addEventListener('change', () => {
                    if (fileInput.files && fileInput.files.length) {
                        addNewFiles(fileInput.files);
                        fileInput.value = '';
                    }
                });
            }

            if (openAddBtn) openAddBtn.addEventListener('click', () => openForm('add'));
            if (emptyAddBtn) emptyAddBtn.addEventListener('click', () => openForm('add'));
            if (cancelFormBtn) {
                cancelFormBtn.addEventListener('click', () => {
                    formPanel.classList.remove('active');
                });
            }

            // Open add form automatically if ?action=add is in URL
            const params = new URLSearchParams(window.location.search);
            if (params.get('action') === 'add') {
                openForm('add');
            }

            const updateRowCountLabel = () => {
                if (countLabel) {
                    const total = tableBody.querySelectorAll('tr').length;
                    countLabel.textContent = `${total} live products in database`;
                }
            };

            // Delegate Edit / Delete / Quick Toggles on table rows
            tableBody.addEventListener('click', async (e) => {
                const editBtn = e.target.closest('.btn-edit-product');
                const deleteBtn = e.target.closest('.btn-delete-product');
                const featBtn = e.target.closest('.btn-toggle-featured');
                const statBtn = e.target.closest('.btn-toggle-status');

                if (editBtn) {
                    const row = editBtn.closest('tr');
                    const data = JSON.parse(row.getAttribute('data-product') || '{}');
                    openForm('edit', data);
                    return;
                }

                if (featBtn) {
                    const row = featBtn.closest('tr');
                    const prodId = row.getAttribute('data-id') || '';
                    try {
                        const fd = new FormData();
                        fd.append('action', 'toggle_featured');
                        fd.append('id', prodId);
                        if (csrfInput) fd.append('_token', csrfInput.value);
                        const res = await fetch('product-save.php', { method: 'POST', body: fd });
                        const payload = await res.json();
                        if (!res.ok || !payload.success) throw new Error(payload.message || 'Failed');
                        featBtn.textContent = payload.is_featured ? 'Featured' : 'Standard';
                        featBtn.className = 'badge badge-toggle-btn btn-toggle-featured ' + (payload.is_featured ? 'badge-featured' : 'badge-neutral');
                        const d = JSON.parse(row.getAttribute('data-product') || '{}');
                        d.is_featured = !!payload.is_featured;
                        row.setAttribute('data-product', JSON.stringify(d));
                        this.toast(payload.is_featured ? 'Marked as Featured product.' : 'Removed from Featured.');
                    } catch (err) {
                        this.toast(err.message || 'Unable to update featured status.', 'error');
                    }
                    return;
                }

                if (statBtn) {
                    const row = statBtn.closest('tr');
                    const prodId = row.getAttribute('data-id') || '';
                    try {
                        const fd = new FormData();
                        fd.append('action', 'toggle_status');
                        fd.append('id', prodId);
                        if (csrfInput) fd.append('_token', csrfInput.value);
                        const res = await fetch('product-save.php', { method: 'POST', body: fd });
                        const payload = await res.json();
                        if (!res.ok || !payload.success) throw new Error(payload.message || 'Failed');
                        statBtn.textContent = payload.status;
                        statBtn.className = 'badge badge-toggle-btn btn-toggle-status ' + (payload.status === 'Active' ? 'badge-success' : 'badge-neutral');
                        row.setAttribute('data-status', payload.status);
                        const d = JSON.parse(row.getAttribute('data-product') || '{}');
                        d.status = payload.status;
                        row.setAttribute('data-product', JSON.stringify(d));
                        this.toast(`Status updated to ${payload.status}.`);
                    } catch (err) {
                        this.toast(err.message || 'Unable to update status.', 'error');
                    }
                    return;
                }

                if (deleteBtn) {
                    const row = deleteBtn.closest('tr');
                    const prodId = row.getAttribute('data-id') || '';
                    const name = row.getAttribute('data-name') || 'this product';
                    this.confirmDelete({
                        title: 'Delete Product',
                        message: `Are you sure you want to delete "${name}" from the database?`,
                        onConfirm: async () => {
                            try {
                                const fd = new FormData();
                                fd.append('action', 'delete');
                                fd.append('id', prodId);
                                if (csrfInput) fd.append('_token', csrfInput.value);
                                const res = await fetch('product-save.php', { method: 'POST', body: fd });
                                const payload = await res.json();
                                if (!res.ok || !payload.success) throw new Error(payload.message || 'Delete failed.');
                                row.remove();
                                this.toast(payload.message || `"${name}" deleted.`);
                                filterRows(false);
                                updateRowCountLabel();
                            } catch (err) {
                                this.showAlert('productsAlertBox', err.message || 'Unable to delete product.', 'error');
                                this.toast(err.message || 'Unable to delete product.', 'error');
                            }
                        },
                    });
                }
            });

            // Save Add/Edit Product + Multi-Image Gallery to Database
            if (productForm) {
                productForm.addEventListener('submit', async (e) => {
                    e.preventDefault();
                    const editId = document.getElementById('editingProductId').value.trim();
                    const name = document.getElementById('prodName').value.trim();
                    const category = document.getElementById('prodCategory').value;
                    const price = parseFloat(document.getElementById('prodPrice').value);
                    const discountRaw = document.getElementById('prodDiscountPrice').value.trim();
                    const discountPrice = discountRaw !== '' ? parseFloat(discountRaw) : null;
                    const stock = parseInt(document.getElementById('prodStock').value, 10);
                    const skuVal = document.getElementById('prodSku') ? document.getElementById('prodSku').value.trim() : '';
                    const thrVal = document.getElementById('prodThreshold') ? parseInt(document.getElementById('prodThreshold').value, 10) : 5;
                    const availVal = document.getElementById('prodAvailability') ? document.getElementById('prodAvailability').value : '1';
                    const status = document.getElementById('prodStatus').value;
                    const isFeatured = featuredInput ? featuredInput.value : '0';
                    const description = document.getElementById('prodDescription').value.trim();

                    if (!name || isNaN(price) || price <= 0) {
                        this.showAlert('productsAlertBox', 'Please enter a valid Product Name and Price (PKR).', 'error');
                        return;
                    }
                    if (discountPrice !== null && (discountPrice <= 0 || discountPrice >= price)) {
                        this.showAlert('productsAlertBox', 'Discount Price should be greater than 0 and lower than the Regular Price.', 'error');
                        return;
                    }
                    if (!galleryItems.length && !editId) {
                        this.showAlert('productsAlertBox', 'Please upload at least one product image.', 'error');
                        return;
                    }

                    const submitBtn = productForm.querySelector('button[type="submit"]');
                    const origHtml = submitBtn ? submitBtn.innerHTML : '';
                    if (submitBtn) {
                        submitBtn.disabled = true;
                        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Saving...';
                    }

                    try {
                        const fd = new FormData();
                        if (csrfInput) fd.append('_token', csrfInput.value);
                        fd.append('action', 'save');
                        if (editId) fd.append('id', editId);
                        fd.append('name', name);
                        fd.append('category', category);
                        fd.append('price', String(price));
                        fd.append('discount_price', discountRaw);
                        fd.append('stock', String(isNaN(stock) ? 0 : Math.max(0, stock)));
                        fd.append('sku', skuVal);
                        fd.append('low_stock_threshold', String(isNaN(thrVal) ? 5 : Math.max(0, thrVal)));
                        fd.append('is_available', availVal);
                        fd.append('status', status);
                        fd.append('is_featured', isFeatured);
                        fd.append('description', description);

                        let newFileIdx = 0;
                        let mainChoice = '';
                        galleryItems.forEach((item) => {
                            if (item.type === 'existing') {
                                fd.append('existing_images[]', item.path);
                                if (item.isMain) mainChoice = 'existing:' + item.path;
                            } else if (item.type === 'new' && item.file) {
                                fd.append('images[]', item.file);
                                if (item.isMain) mainChoice = 'new:' + newFileIdx;
                                newFileIdx++;
                            }
                        });
                        if (mainChoice) fd.append('main_choice', mainChoice);

                        const res = await fetch('product-save.php', { method: 'POST', body: fd });
                        const payload = await res.json();
                        if (!res.ok || !payload.success || !payload.product) {
                            throw new Error(payload.message || 'Unable to save product.');
                        }

                        const productObj = payload.product;
                        const firstRel = (productObj.images && productObj.images[0])
                            ? productObj.images[0]
                            : 'assets/icons/logo.png?v=4';
                        const thumbSrc = firstRel.startsWith('http') || firstRel.startsWith('../')
                            ? firstRel
                            : '../' + firstRel.replace(/^\/+/, '');

                        const priceHtml = productObj.discount_price
                            ? `<span class="price-sale">${formatPkr(productObj.discount_price)}</span><span class="price-strike">${formatPkr(productObj.price)}</span>`
                            : `<span class="price-current">${formatPkr(productObj.price)}</span>`;

                        const sm = productObj.stock_status || {};
                        const stockBadge = sm.badge_class
                            ? `<span class="badge ${this.escapeHtml(sm.badge_class)}">${this.escapeHtml(sm.admin_label)} (${productObj.stock})</span>`
                            : (productObj.stock <= 0
                                ? `<span class="badge badge-danger">Out of Stock (0)</span>`
                                : productObj.stock <= 5
                                    ? `<span class="badge badge-warning">Low Stock (${productObj.stock})</span>`
                                    : `<span class="badge badge-success">In Stock (${productObj.stock})</span>`);

                        const featBadge = productObj.is_featured
                            ? `<button type="button" class="badge badge-toggle-btn btn-toggle-featured badge-featured" title="Click to toggle Featured">Featured</button>`
                            : `<button type="button" class="badge badge-toggle-btn btn-toggle-featured badge-neutral" title="Click to toggle Featured">Standard</button>`;

                        const statusBadge = productObj.status === 'Active'
                            ? `<button type="button" class="badge badge-toggle-btn btn-toggle-status badge-success" title="Click to toggle Active / Inactive">Active</button>`
                            : `<button type="button" class="badge badge-toggle-btn btn-toggle-status badge-neutral" title="Click to toggle Active / Inactive">Inactive</button>`;

                        const ratingHtml = productObj.review_count > 0
                            ? `<span class="table-rating-pill"><i class="fas fa-star"></i> ${Number(productObj.rating_avg).toFixed(1)} (${productObj.review_count})</span>`
                            : `<span class="table-sub-text">No reviews</span>`;

                        const buildRowHtml = (obj) => `
                            <td>
                                <div class="table-product-cell">
                                    <img src="${this.escapeHtml(thumbSrc)}" alt="${this.escapeHtml(obj.name)}" class="table-thumb">
                                    <div>
                                        <span class="table-primary-text">${this.escapeHtml(obj.name)}</span>
                                        <span class="table-sub-text">SKU: ${this.escapeHtml(obj.sku)} &bull; ${(obj.images || []).length} photo(s)</span>
                                    </div>
                                </div>
                            </td>
                            <td>${this.escapeHtml(obj.category)}</td>
                            <td>${priceHtml}</td>
                            <td>${stockBadge}</td>
                            <td>${featBadge}</td>
                            <td>${statusBadge}</td>
                            <td>${ratingHtml}</td>
                            <td>
                                <div class="table-actions">
                                    <a href="${this.escapeHtml(obj.url)}" target="_blank" rel="noopener" class="btn-icon" title="View on Storefront"><i class="fas fa-external-link-alt"></i></a>
                                    <button type="button" class="btn-icon btn-edit-product" title="Edit Product"><i class="fas fa-edit"></i></button>
                                    <button type="button" class="btn-icon delete btn-delete-product" title="Delete Product"><i class="fas fa-trash-alt"></i></button>
                                </div>
                            </td>
                        `;

                        if (editId) {
                            const existingRow = tableBody.querySelector(`tr[data-id="${editId}"]`);
                            if (existingRow) {
                                existingRow.setAttribute('data-sku', productObj.sku);
                                existingRow.setAttribute('data-name', productObj.name);
                                existingRow.setAttribute('data-category', productObj.category);
                                existingRow.setAttribute('data-status', productObj.status);
                                existingRow.setAttribute('data-product', JSON.stringify(productObj));
                                existingRow.innerHTML = buildRowHtml(productObj);
                            }
                            this.showAlert('productsAlertBox', payload.message, 'success');
                            this.toast(payload.message);
                            formPanel.classList.remove('active');
                            filterRows(false);
                        } else {
                            const tr = document.createElement('tr');
                            tr.setAttribute('data-id', productObj.id);
                            tr.setAttribute('data-sku', productObj.sku);
                            tr.setAttribute('data-name', productObj.name);
                            tr.setAttribute('data-category', productObj.category);
                            tr.setAttribute('data-status', productObj.status);
                            tr.setAttribute('data-product', JSON.stringify(productObj));
                            tr.innerHTML = buildRowHtml(productObj);
                            tableBody.prepend(tr);
                            this.showAlert('productsAlertBox', payload.message, 'success');
                            this.toast(payload.message);
                            formPanel.classList.remove('active');
                            filterRows(true);
                        }

                        updateRowCountLabel();
                    } catch (err) {
                        this.showAlert('productsAlertBox', err.message || 'Unable to save product.', 'error');
                        this.toast(err.message || 'Unable to save product.', 'error');
                    } finally {
                        if (submitBtn) {
                            submitBtn.disabled = false;
                            submitBtn.innerHTML = origHtml;
                        }
                    }
                });
            }
        },

        /* ------------------------------------------------------------------
           Categories Management Page
           ------------------------------------------------------------------ */
        initCategoriesPage: function () {
            const grid = document.getElementById('categoriesGrid');
            if (!grid) return;

            const addBtn = document.getElementById('openAddCategoryBtn');
            const emptyAddBtn = document.getElementById('emptyAddCategoryBtn');
            const catForm = document.getElementById('categoryForm');
            const modalTitle = document.getElementById('categoryModalTitle');
            const previewBox = document.getElementById('categoryImagePreview');
            const catFileInput = document.getElementById('catImageInput');
            const catStatusEl = document.getElementById('catStatus');
            const catCsrfEl = document.getElementById('adminCatCsrfToken');

            const openCatModal = (mode = 'add', card = null) => {
                catForm.reset();
                if (catFileInput) catFileInput.value = '';
                previewBox.innerHTML = '';
                document.getElementById('editingCategoryId').value = '';

                if (mode === 'edit' && card) {
                    const data = JSON.parse(card.getAttribute('data-category') || '{}');
                    modalTitle.textContent = 'Edit Category';
                    document.getElementById('editingCategoryId').value = data.id;
                    document.getElementById('catName').value = data.name || '';
                    if (catStatusEl) catStatusEl.value = data.status || 'Active';
                    document.getElementById('catDescription').value = data.description || '';
                    if (data.image) {
                        const src = data.image.startsWith('data:') || data.image.startsWith('../')
                            ? data.image
                            : '../' + data.image;
                        this.appendPreviewThumb(previewBox, src, data.name);
                    }
                } else {
                    modalTitle.textContent = 'Add New Category';
                    if (catStatusEl) catStatusEl.value = 'Active';
                }

                this.openModal('categoryModal');
            };

            if (addBtn) addBtn.addEventListener('click', () => openCatModal('add'));
            if (emptyAddBtn) emptyAddBtn.addEventListener('click', () => openCatModal('add'));

            grid.addEventListener('click', (e) => {
                const editBtn = e.target.closest('.btn-edit-category');
                const deleteBtn = e.target.closest('.btn-delete-category');

                if (editBtn) {
                    openCatModal('edit', editBtn.closest('.category-admin-card'));
                }
                if (deleteBtn) {
                    const card = deleteBtn.closest('.category-admin-card');
                    const data = JSON.parse(card.getAttribute('data-category') || '{}');
                    this.confirmDelete({
                        title: 'Delete Category',
                        message: `Delete "${data.name}"? Categories with existing products cannot be deleted.`,
                        onConfirm: async () => {
                            try {
                                const fd = new FormData();
                                fd.append('action', 'delete');
                                fd.append('id', data.id);
                                if (catCsrfEl) fd.append('_token', catCsrfEl.value);
                                const res = await fetch('category-save.php', { method: 'POST', body: fd });
                                const payload = await res.json();
                                if (!res.ok || !payload.success) throw new Error(payload.message || 'Delete failed.');
                                card.remove();
                                this.toast(payload.message || `Category "${data.name}" removed.`);
                                this.updateEmptyState('#categoriesGrid .category-admin-card', 'categoriesEmptyState');
                            } catch (err) {
                                this.showAlert('categoriesAlertBox', err.message || 'Cannot delete category.', 'error');
                                this.toast(err.message || 'Cannot delete category.', 'error');
                            }
                        },
                    });
                }
            });

            if (catForm) {
                catForm.addEventListener('submit', async (e) => {
                    e.preventDefault();
                    const editId = document.getElementById('editingCategoryId').value.trim();
                    const name = document.getElementById('catName').value.trim();
                    const desc = document.getElementById('catDescription').value.trim();
                    const status = catStatusEl ? catStatusEl.value : 'Active';

                    if (!name) {
                        this.toast('Category Name is required.', 'error');
                        return;
                    }

                    try {
                        const fd = new FormData();
                        if (catCsrfEl) fd.append('_token', catCsrfEl.value);
                        fd.append('action', 'save');
                        if (editId) fd.append('id', editId);
                        fd.append('name', name);
                        fd.append('description', desc);
                        fd.append('status', status);
                        if (catFileInput && catFileInput.files && catFileInput.files[0]) {
                            fd.append('image', catFileInput.files[0]);
                        }

                        const res = await fetch('category-save.php', { method: 'POST', body: fd });
                        const payload = await res.json();
                        if (!res.ok || !payload.success || !payload.category) {
                            throw new Error(payload.message || 'Could not save category.');
                        }

                        const catObj = payload.category;
                        const imgSrc = catObj.image.startsWith('../') || catObj.image.startsWith('http')
                            ? catObj.image
                            : '../' + catObj.image.replace(/^\/+/, '');
                        const badgeCls = catObj.status === 'Active' ? 'badge-success' : 'badge-neutral';

                        if (editId) {
                            const card = grid.querySelector(`.category-admin-card[data-id="${editId}"]`);
                            if (card) {
                                card.setAttribute('data-category', JSON.stringify(catObj));
                                card.querySelector('.category-card-title').textContent = catObj.name;
                                card.querySelector('.category-card-desc').textContent = catObj.description;
                                card.querySelector('.category-card-media img').src = imgSrc;
                                const badge = card.querySelector('.badge');
                                if (badge) {
                                    badge.className = 'badge ' + badgeCls;
                                    badge.textContent = catObj.status;
                                }
                            }
                            this.showAlert('categoriesAlertBox', payload.message, 'success');
                            this.toast(payload.message);
                        } else {
                            const card = document.createElement('article');
                            card.className = 'category-admin-card';
                            card.setAttribute('data-id', catObj.id);
                            card.setAttribute('data-category', JSON.stringify(catObj));
                            card.innerHTML = `
                                <div class="category-card-media">
                                    <img src="${this.escapeHtml(imgSrc)}" alt="${this.escapeHtml(catObj.name)}">
                                    <span class="category-count-pill">${catObj.count} Pieces</span>
                                </div>
                                <div class="category-card-body">
                                    <div>
                                        <h2 class="category-card-title">${this.escapeHtml(catObj.name)}</h2>
                                        <p class="category-card-desc">${this.escapeHtml(catObj.description)}</p>
                                    </div>
                                    <div class="category-card-actions">
                                        <span class="badge ${badgeCls}">${this.escapeHtml(catObj.status)}</span>
                                        <div class="table-actions">
                                            <button type="button" class="btn-icon btn-edit-category" title="Edit Category"><i class="fas fa-edit"></i></button>
                                            <button type="button" class="btn-icon delete btn-delete-category" title="Delete Category"><i class="fas fa-trash-alt"></i></button>
                                        </div>
                                    </div>
                                </div>
                            `;
                            grid.appendChild(card);
                            this.showAlert('categoriesAlertBox', payload.message, 'success');
                            this.toast(payload.message);
                        }

                        this.closeModal('categoryModal');
                        this.updateEmptyState('#categoriesGrid .category-admin-card', 'categoriesEmptyState');
                    } catch (err) {
                        this.showAlert('categoriesAlertBox', err.message || 'Save failed.', 'error');
                        this.toast(err.message || 'Save failed.', 'error');
                    }
                });
            }
        },

        /* ------------------------------------------------------------------
           Customer Reviews Moderation Page
           ------------------------------------------------------------------ */
        initReviewsPage: function () {
            const tableBody = document.getElementById('reviewsTableBody');
            if (!tableBody) return;

            const searchInput = document.getElementById('reviewSearch');
            const statusFilter = document.getElementById('reviewStatusFilter');
            const csrfEl = document.getElementById('adminRevCsrfToken');

            const paginator = this.createTablePaginator({
                tableBody,
                emptyStateId: 'reviewsEmptyState',
                defaultPerPage: 10,
                matchesRow: (row) => {
                    const q = (searchInput?.value || '').trim().toLowerCase();
                    const st = statusFilter?.value || 'all';
                    const hay = row.getAttribute('data-search') || '';
                    const rSt = row.getAttribute('data-status') || '';
                    return (!q || hay.includes(q)) && (st === 'all' || rSt === st);
                },
            });

            const filterReviews = (resetPage = true) => paginator.refresh(resetPage);

            if (searchInput) searchInput.addEventListener('input', () => filterReviews(true));
            if (statusFilter) statusFilter.addEventListener('change', () => filterReviews(true));

            tableBody.addEventListener('click', async (e) => {
                const btn = e.target.closest('.btn-mod-review');
                if (!btn) return;
                const row = btn.closest('tr');
                const id = row.getAttribute('data-id') || '';
                const action = btn.getAttribute('data-action') || '';

                const runAction = async () => {
                    try {
                        const fd = new FormData();
                        fd.append('action', action);
                        fd.append('id', id);
                        if (csrfEl) fd.append('_token', csrfEl.value);
                        const res = await fetch('review-save.php', { method: 'POST', body: fd });
                        const payload = await res.json();
                        if (!res.ok || !payload.success) throw new Error(payload.message || 'Action failed.');

                        if (action === 'delete') {
                            row.remove();
                        } else {
                            row.setAttribute('data-status', payload.status);
                            const badge = row.querySelector('.review-status-badge');
                            if (badge) {
                                badge.textContent = payload.status.charAt(0).toUpperCase() + payload.status.slice(1);
                                badge.className = 'badge review-status-badge ' + (payload.status === 'approved' ? 'badge-success' : (payload.status === 'pending' ? 'badge-warning' : 'badge-danger'));
                            }
                        }
                        this.showAlert('reviewsAlertBox', payload.message, 'success');
                        this.toast(payload.message);
                        filterReviews();
                    } catch (err) {
                        this.toast(err.message || 'Moderation failed.', 'error');
                    }
                };

                if (action === 'delete') {
                    this.confirmDelete({
                        title: 'Delete Review',
                        message: 'Permanently delete this customer review?',
                        onConfirm: runAction,
                    });
                } else {
                    await runAction();
                }
            });
        },

        /* ------------------------------------------------------------------
           Orders Management Page
           ------------------------------------------------------------------ */
        initOrdersPage: function () {
            const tableBody = document.getElementById('ordersTableBody');
            if (!tableBody) return;

            const searchInput = document.getElementById('orderSearch');
            const filterPills = document.querySelectorAll('#orderStatusFilters .filter-pill');
            const resetBtn = document.getElementById('resetOrderFiltersBtn');
            let currentStatus = 'all';

            const paginator = this.createTablePaginator({
                tableBody,
                emptyStateId: 'ordersEmptyState',
                defaultPerPage: 10,
                matchesRow: (row) => {
                    const q = (searchInput?.value || '').trim().toLowerCase();
                    const oid = (row.getAttribute('data-id') || '').toLowerCase();
                    const cust = (row.getAttribute('data-customer') || '').toLowerCase();
                    const status = row.getAttribute('data-status') || '';
                    const matchQ = !q || oid.includes(q) || cust.includes(q);
                    const matchS = currentStatus === 'all' || status === currentStatus;
                    return matchQ && matchS;
                },
            });

            const filterOrders = (resetPage = true) => paginator.refresh(resetPage);

            if (searchInput) searchInput.addEventListener('input', () => filterOrders(true));

            filterPills.forEach((pill) => {
                pill.addEventListener('click', () => {
                    filterPills.forEach((p) => p.classList.remove('active'));
                    pill.classList.add('active');
                    currentStatus = pill.getAttribute('data-status') || 'all';
                    filterOrders();
                });
            });

            if (resetBtn) {
                resetBtn.addEventListener('click', () => {
                    if (searchInput) searchInput.value = '';
                    currentStatus = 'all';
                    filterPills.forEach((p) => p.classList.toggle('active', p.getAttribute('data-status') === 'all'));
                    filterOrders();
                });
            }

            const statusBadgeClass = (status) => {
                switch (status) {
                    case 'Delivered': return 'badge-success';
                    case 'Shipped': return 'badge-info';
                    case 'Processing': return 'badge-warning';
                    case 'Pending': return 'badge-warning';
                    case 'Cancelled': return 'badge-danger';
                    default: return 'badge-neutral';
                }
            };

            let activeOrderRow = null;

            tableBody.addEventListener('click', (e) => {
                const viewBtn = e.target.closest('.btn-view-order');
                const deleteBtn = e.target.closest('.btn-delete-order');

                if (viewBtn) {
                    activeOrderRow = viewBtn.closest('tr');
                    const order = JSON.parse(activeOrderRow.getAttribute('data-order') || '{}');

                    document.getElementById('detailOrderId').textContent = order.id;
                    document.getElementById('detailOrderDate').textContent = order.date;
                    document.getElementById('detailCustName').textContent = order.customer_name;
                    document.getElementById('detailCustContact').textContent = `${order.customer_email} • ${order.customer_phone}`;
                    document.getElementById('detailShippingAddr').textContent = order.shipping_addr || '—';
                    document.getElementById('detailPaymentStatus').textContent = order.payment_status || 'Pending';
                    const paySel = document.getElementById('detailPaymentStatusSelect');
                    if (paySel) paySel.value = order.payment_status || 'Pending';
                    document.getElementById('detailOrderTotal').textContent = 'Rs. ' + Math.round(parseFloat(order.total || 0)).toLocaleString('en-US');
                    document.getElementById('detailOrderStatusSelect').value = order.order_status || 'Pending';

                    const itemsBody = document.getElementById('detailOrderItemsBody');
                    itemsBody.innerHTML = (order.items || []).map((it) => {
                        const rawImg = it.image || 'assets/icons/logo.png?v=4';
                        const imgSrc = rawImg.startsWith('../') || rawImg.startsWith('http') ? rawImg : '../' + rawImg;
                        return `
                            <tr>
                                <td>
                                    <div class="table-product-cell">
                                        <img src="${this.escapeHtml(imgSrc)}" alt="${this.escapeHtml(it.name)}" class="table-thumb">
                                        <span class="table-primary-text">${this.escapeHtml(it.name)}</span>
                                    </div>
                                </td>
                                <td>&times;${it.qty}</td>
                                <td>Rs. ${Math.round(parseFloat(it.price || 0)).toLocaleString('en-US')}</td>
                            </tr>
                        `;
                    }).join('');

                    this.openModal('orderDetailModal');
                }

                if (deleteBtn) {
                    const row = deleteBtn.closest('tr');
                    const oid = row.getAttribute('data-id');
                    const csrfEl = document.getElementById('adminOrdersCsrfToken');
                    this.confirmDelete({
                        title: 'Remove Order Record',
                        message: `Are you sure you want to remove order ${oid} from the database?`,
                        onConfirm: async () => {
                            try {
                                const fd = new FormData();
                                fd.append('action', 'delete');
                                fd.append('order_id', oid);
                                if (csrfEl) fd.append('_token', csrfEl.value);
                                const res = await fetch('order-save.php', { method: 'POST', body: fd });
                                const payload = await res.json();
                                if (!res.ok || !payload.success) throw new Error(payload.message || 'Delete failed.');
                                row.remove();
                                this.toast(payload.message || `Order ${oid} removed.`);
                                filterOrders(false);
                            } catch (err) {
                                this.toast(err.message || 'Unable to delete order.', 'error');
                            }
                        },
                    });
                }
            });

            // Save Updated Order Status & Payment Status to Database (with Stock Restoration)
            const saveStatusBtn = document.getElementById('saveOrderStatusBtn');
            if (saveStatusBtn) {
                saveStatusBtn.addEventListener('click', async () => {
                    if (!activeOrderRow) return;
                    const newStatus = document.getElementById('detailOrderStatusSelect').value;
                    const paySel = document.getElementById('detailPaymentStatusSelect');
                    const newPayStatus = paySel ? paySel.value : '';
                    const order = JSON.parse(activeOrderRow.getAttribute('data-order') || '{}');
                    const csrfEl = document.getElementById('adminOrdersCsrfToken');

                    saveStatusBtn.disabled = true;
                    try {
                        const fd = new FormData();
                        fd.append('action', 'update_status');
                        fd.append('order_id', order.id);
                        fd.append('order_status', newStatus);
                        if (newPayStatus) fd.append('payment_status', newPayStatus);
                        if (csrfEl) fd.append('_token', csrfEl.value);

                        const res = await fetch('order-save.php', { method: 'POST', body: fd });
                        const payload = await res.json();
                        if (!res.ok || !payload.success) throw new Error(payload.message || 'Failed to update order status.');

                        order.order_status = payload.order_status || newStatus;
                        order.payment_status = payload.payment_status || newPayStatus || order.payment_status;
                        activeOrderRow.setAttribute('data-order', JSON.stringify(order));
                        activeOrderRow.setAttribute('data-status', order.order_status);

                        const badgeCell = activeOrderRow.querySelector('.order-status-cell');
                        if (badgeCell) {
                            badgeCell.innerHTML = `<span class="badge ${statusBadgeClass(order.order_status)}">${this.escapeHtml(order.order_status)}</span>`;
                        }
                        const payCell = activeOrderRow.querySelector('.payment-status-cell');
                        if (payCell) {
                            const payCls = order.payment_status === 'Paid' ? 'badge-success' : (order.payment_status === 'Failed' ? 'badge-danger' : (order.payment_status === 'Refunded' ? 'badge-neutral' : 'badge-warning'));
                            payCell.innerHTML = `<span class="badge ${payCls}">${this.escapeHtml(order.payment_status)}</span>`;
                        }
                        this.closeModal('orderDetailModal');
                        this.toast(payload.message || `Order ${order.id} updated.`);
                        filterOrders(false);
                    } catch (err) {
                        this.toast(err.message || 'Unable to update order.', 'error');
                    } finally {
                        saveStatusBtn.disabled = false;
                    }
                });
            }
        },

        /* ------------------------------------------------------------------
           Customers Management Page
           ------------------------------------------------------------------ */
        initCustomersPage: function () {
            const tableBody = document.getElementById('customersTableBody');
            if (!tableBody) return;

            const searchInput = document.getElementById('customerSearch');
            const resetBtn = document.getElementById('resetCustomerSearchBtn');

            const paginator = this.createTablePaginator({
                tableBody,
                emptyStateId: 'customersEmptyState',
                defaultPerPage: 10,
                matchesRow: (row) => {
                    const q = (searchInput?.value || '').trim().toLowerCase();
                    const txt = (row.getAttribute('data-search') || '').toLowerCase();
                    return !q || txt.includes(q);
                },
            });

            const filterCustomers = () => paginator.refresh(true);

            if (searchInput) searchInput.addEventListener('input', filterCustomers);
            if (resetBtn) {
                resetBtn.addEventListener('click', () => {
                    if (searchInput) searchInput.value = '';
                    filterCustomers();
                });
            }

            tableBody.addEventListener('click', (e) => {
                const btn = e.target.closest('.btn-view-customer');
                if (!btn) return;
                const row = btn.closest('tr');
                const c = JSON.parse(row.getAttribute('data-customer') || '{}');

                document.getElementById('custDetailName').textContent = c.name;
                document.getElementById('custDetailEmail').textContent = c.email;
                document.getElementById('custDetailPhone').textContent = c.phone;
                document.getElementById('custDetailAddress').textContent = c.address;
                document.getElementById('custDetailSpent').textContent = '$' + parseFloat(c.total_spent).toFixed(2);
                document.getElementById('custDetailOrdersCount').textContent = `${c.orders_count} order(s)`;

                const historyBody = document.getElementById('custOrderHistoryBody');
                historyBody.innerHTML = (c.history || []).map((h) => `
                    <tr>
                        <td><strong>${this.escapeHtml(h.id)}</strong></td>
                        <td>${this.escapeHtml(h.date)}</td>
                        <td>${this.escapeHtml(h.items)}</td>
                        <td>$${parseFloat(h.total).toFixed(2)}</td>
                        <td><span class="badge ${h.status === 'Delivered' ? 'badge-success' : (h.status === 'Cancelled' ? 'badge-danger' : 'badge-warning')}">${this.escapeHtml(h.status)}</span></td>
                    </tr>
                `).join('');

                this.openModal('customerDetailModal');
            });
        },

        /* ------------------------------------------------------------------
           Inventory Management Page
           ------------------------------------------------------------------ */
        initInventoryPage: function () {
            const tableBody = document.getElementById('inventoryTableBody');
            if (!tableBody) return;

            const searchInput = document.getElementById('inventorySearch');
            const filterPills = document.querySelectorAll('#inventoryFilters .filter-pill');
            const invCsrfEl = document.getElementById('adminInvCsrfToken');
            const movBody = document.getElementById('movementsTableBody');
            const movSearch = document.getElementById('movementSearch');
            let activeFilter = 'all';

            const paginator = this.createTablePaginator({
                tableBody,
                emptyStateId: 'inventoryEmptyState',
                defaultPerPage: 10,
                matchesRow: (row) => {
                    const q = (searchInput?.value || '').trim().toLowerCase();
                    const name = (row.getAttribute('data-name') || '').toLowerCase();
                    const sku = (row.getAttribute('data-sku') || '').toLowerCase();
                    const code = row.getAttribute('data-status-code') || '';
                    const matchQ = !q || name.includes(q) || sku.includes(q);
                    const matchF = activeFilter === 'all' || code === activeFilter;
                    return matchQ && matchF;
                },
            });

            let movPaginator = null;
            if (movBody) {
                movPaginator = this.createTablePaginator({
                    tableBody: movBody,
                    emptyStateId: 'movementsEmptyState',
                    defaultPerPage: 10,
                    matchesRow: (row) => {
                        const q = (movSearch?.value || '').trim().toLowerCase();
                        const txt = (row.getAttribute('data-search') || '').toLowerCase();
                        return !q || txt.includes(q);
                    },
                });
                if (movSearch) movSearch.addEventListener('input', () => movPaginator.refresh(true));
            }

            const filterStock = (resetPage = true) => paginator.refresh(resetPage);

            if (searchInput) searchInput.addEventListener('input', () => filterStock(true));
            filterPills.forEach((pill) => {
                pill.addEventListener('click', () => {
                    filterPills.forEach((p) => p.classList.remove('active'));
                    pill.classList.add('active');
                    activeFilter = pill.getAttribute('data-filter') || 'all';
                    filterStock();
                });
            });

            const updateSummaryKpis = (summary) => {
                if (!summary) return;
                const map = {
                    invKpiTotal: summary.total_skus,
                    invKpiInStock: summary.in_stock,
                    invKpiLow: summary.low_stock,
                    invKpiOut: summary.out_of_stock,
                    invKpiUnavailable: summary.unavailable,
                };
                Object.keys(map).forEach((elId) => {
                    const el = document.getElementById(elId);
                    if (el && map[elId] !== undefined) el.textContent = String(map[elId]);
                });
            };

            const prependMovementRow = (mov) => {
                if (!movBody || !mov) return;
                const chg = parseInt(mov.quantity_changed || 0, 10);
                const cls = chg > 0 ? 'badge-success' : (chg < 0 ? 'badge-danger' : 'badge-neutral');
                const txt = chg > 0 ? '+' + chg : String(chg);
                const tr = document.createElement('tr');
                tr.setAttribute('data-search', `${mov.product_name} ${mov.sku} ${mov.reason} ${mov.actor_name}`);
                tr.innerHTML = `
                    <td>
                        <span class="table-primary-text">${this.escapeHtml(mov.product_name)}</span>
                        <span class="table-sub-text">SKU: ${this.escapeHtml(mov.sku || '')}</span>
                    </td>
                    <td>${parseInt(mov.previous_stock || 0, 10)}</td>
                    <td><strong>${parseInt(mov.new_stock || 0, 10)}</strong></td>
                    <td><span class="badge ${cls}">${this.escapeHtml(txt)}</span></td>
                    <td>${this.escapeHtml(mov.reason)}</td>
                    <td>${this.escapeHtml(mov.actor_name)}</td>
                    <td><span class="table-sub-text">${this.escapeHtml(mov.created_at || 'Just now')}</span></td>
                `;
                movBody.prepend(tr);
                if (movPaginator) movPaginator.refresh(true);
            };

            const applyRowFromServer = (row, prod) => {
                if (!row || !prod) return;
                const meta = prod.status_meta || {};
                row.setAttribute('data-stock', String(prod.stock));
                row.setAttribute('data-threshold', String(prod.low_stock_threshold));
                row.setAttribute('data-available', prod.is_available ? '1' : '0');
                row.setAttribute('data-sku', String(prod.sku || ''));
                row.setAttribute('data-status-code', String(meta.code || 'in_stock'));

                const input = row.querySelector('.stock-qty-input');
                if (input) input.value = String(prod.stock);

                const skuLbl = row.querySelector('.inv-sku-label');
                if (skuLbl) skuLbl.textContent = prod.sku || '';

                const thrLbl = row.querySelector('.inv-threshold-label');
                if (thrLbl) thrLbl.textContent = '≤ ' + String(prod.low_stock_threshold);

                const badgeCell = row.querySelector('.stock-status-cell');
                if (badgeCell) {
                    badgeCell.innerHTML = `<span class="badge ${this.escapeHtml(meta.badge_class || 'badge-success')}">${this.escapeHtml(meta.admin_label || 'In Stock')}</span>`;
                }

                const availBtn = row.querySelector('.btn-toggle-availability');
                if (availBtn) {
                    availBtn.textContent = prod.is_available ? 'Available' : 'Unavailable';
                    availBtn.className = 'badge badge-toggle-btn btn-toggle-availability ' + (prod.is_available ? 'badge-success' : 'badge-neutral');
                    availBtn.title = prod.is_available ? 'Click to mark Unavailable' : 'Click to Reactivate';
                }
            };

            const postInventory = async (params) => {
                const fd = new FormData();
                if (invCsrfEl) fd.append('_token', invCsrfEl.value);
                Object.keys(params).forEach((k) => {
                    if (params[k] !== null && params[k] !== undefined) fd.append(k, String(params[k]));
                });
                const res = await fetch('inventory-save.php', { method: 'POST', body: fd });
                const payload = await res.json();
                if (!res.ok || !payload.success) throw new Error(payload.message || 'Inventory update failed.');
                return payload;
            };

            tableBody.addEventListener('click', async (e) => {
                const minusBtn = e.target.closest('.qty-minus');
                const plusBtn = e.target.closest('.qty-plus');
                const saveBtn = e.target.closest('.btn-save-stock');
                const availBtn = e.target.closest('.btn-toggle-availability');
                const adjBtn = e.target.closest('.btn-open-adjust-modal');
                const row = e.target.closest('tr');
                if (!row) return;

                const input = row.querySelector('.stock-qty-input');
                const prodId = row.getAttribute('data-id');
                const pName = row.getAttribute('data-name') || 'Item';

                if (minusBtn && input) {
                    input.value = Math.max(0, parseInt(input.value || '0', 10) - 1);
                    return;
                }
                if (plusBtn && input) {
                    input.value = parseInt(input.value || '0', 10) + 1;
                    return;
                }

                if (saveBtn && input) {
                    const qty = Math.max(0, parseInt(input.value || '0', 10));
                    saveBtn.disabled = true;
                    try {
                        const res = await postInventory({ action: 'adjust', id: prodId, mode: 'set', amount: qty, reason: 'Quick stock update in Inventory table' });
                        applyRowFromServer(row, res.product);
                        updateSummaryKpis(res.summary);
                        prependMovementRow(res.movement);
                        this.toast(`Updated stock for "${pName}" to ${qty} units.`);
                        filterStock(false);
                    } catch (err) {
                        this.toast(err.message, 'error');
                    } finally {
                        saveBtn.disabled = false;
                    }
                    return;
                }

                if (availBtn) {
                    availBtn.disabled = true;
                    try {
                        const res = await postInventory({ action: 'toggle_availability', id: prodId });
                        applyRowFromServer(row, res.product);
                        updateSummaryKpis(res.summary);
                        prependMovementRow(res.movement);
                        this.toast(`"${pName}" is now ${res.product.is_available ? 'Available' : 'Unavailable'}.`);
                        filterStock(false);
                    } catch (err) {
                        this.toast(err.message, 'error');
                    } finally {
                        availBtn.disabled = false;
                    }
                    return;
                }

                if (adjBtn) {
                    document.getElementById('adjProductId').value = prodId;
                    document.getElementById('invAdjustTitle').textContent = 'Adjust Stock: ' + pName;
                    document.getElementById('invAdjustSubtitle').textContent = 'Current Stock: ' + row.getAttribute('data-stock') + ' units';
                    document.getElementById('adjMode').value = 'set';
                    document.getElementById('adjAmount').value = row.getAttribute('data-stock') || '0';
                    document.getElementById('adjSku').value = row.getAttribute('data-sku') || '';
                    document.getElementById('adjThreshold').value = row.getAttribute('data-threshold') || '5';
                    document.getElementById('adjAvailability').value = row.getAttribute('data-available') || '1';
                    document.getElementById('adjReason').value = '';
                    document.getElementById('adjAmountGroup').style.display = '';
                    this.openModal('invAdjustModal');
                }
            });

            const adjModeSel = document.getElementById('adjMode');
            if (adjModeSel) {
                adjModeSel.addEventListener('change', () => {
                    const grp = document.getElementById('adjAmountGroup');
                    if (grp) grp.style.display = (adjModeSel.value === 'settings') ? 'none' : '';
                });
            }

            const adjForm = document.getElementById('invAdjustForm');
            if (adjForm) {
                adjForm.addEventListener('submit', async (e) => {
                    e.preventDefault();
                    const prodId = document.getElementById('adjProductId').value;
                    const mode = document.getElementById('adjMode').value;
                    const amount = Math.max(0, parseInt(document.getElementById('adjAmount').value || '0', 10));
                    const sku = document.getElementById('adjSku').value.trim();
                    const thr = Math.max(0, parseInt(document.getElementById('adjThreshold').value || '5', 10));
                    const avail = document.getElementById('adjAvailability').value;
                    const reason = document.getElementById('adjReason').value.trim();

                    if (!reason) {
                        this.toast('Please enter a reason for this inventory adjustment.', 'error');
                        return;
                    }

                    const subBtn = adjForm.querySelector('button[type="submit"]');
                    if (subBtn) subBtn.disabled = true;
                    try {
                        const res = await postInventory({
                            action: 'adjust',
                            id: prodId,
                            mode,
                            amount,
                            sku,
                            low_stock_threshold: thr,
                            is_available: avail,
                            reason,
                        });
                        const row = tableBody.querySelector(`tr[data-id="${prodId}"]`);
                        applyRowFromServer(row, res.product);
                        updateSummaryKpis(res.summary);
                        prependMovementRow(res.movement);
                        this.closeModal('invAdjustModal');
                        this.toast(res.message || 'Inventory adjustment saved.');
                        filterStock(false);
                    } catch (err) {
                        this.showAlert('inventoryAlertBox', err.message, 'error');
                        this.toast(err.message, 'error');
                    } finally {
                        if (subBtn) subBtn.disabled = false;
                    }
                });
            }
        },

        /* ------------------------------------------------------------------
           Messages / Contact Inquiries Page
           ------------------------------------------------------------------ */
        initMessagesPage: function () {
            const tableBody = document.getElementById('messagesTableBody');
            if (!tableBody) return;

            const filterPills = document.querySelectorAll('#messageFilters .filter-pill');
            const searchInput = document.getElementById('messageSearch');
            let currentFilter = 'all';
            let activeMsgRow = null;

            const paginator = this.createTablePaginator({
                tableBody,
                emptyStateId: 'messagesEmptyState',
                defaultPerPage: 10,
                matchesRow: (row) => {
                    const q = (searchInput?.value || '').trim().toLowerCase();
                    const txt = (row.getAttribute('data-search') || '').toLowerCase();
                    const status = row.getAttribute('data-status') || '';
                    return (!q || txt.includes(q)) && (currentFilter === 'all' || status === currentFilter);
                },
            });

            const filterMsgs = (resetPage = true) => paginator.refresh(resetPage);

            if (searchInput) searchInput.addEventListener('input', () => filterMsgs(true));
            filterPills.forEach((p) => {
                p.addEventListener('click', () => {
                    filterPills.forEach((b) => b.classList.remove('active'));
                    p.classList.add('active');
                    currentFilter = p.getAttribute('data-status') || 'all';
                    filterMsgs();
                });
            });

            tableBody.addEventListener('click', (e) => {
                const viewBtn = e.target.closest('.btn-view-message');
                const deleteBtn = e.target.closest('.btn-delete-message');

                if (viewBtn) {
                    activeMsgRow = viewBtn.closest('tr');
                    const msg = JSON.parse(activeMsgRow.getAttribute('data-message') || '{}');
                    document.getElementById('msgDetailSender').textContent = msg.name;
                    document.getElementById('msgDetailContact').textContent = `${msg.email} • ${msg.phone}`;
                    document.getElementById('msgDetailSubject').textContent = msg.subject;
                    document.getElementById('msgDetailDate').textContent = msg.date;
                    document.getElementById('msgDetailBody').textContent = msg.message;
                    document.getElementById('msgReplyInput').value = '';

                    if (msg.status === 'Unread') {
                        msg.status = 'Read';
                        activeMsgRow.setAttribute('data-status', 'Read');
                        activeMsgRow.setAttribute('data-message', JSON.stringify(msg));
                        activeMsgRow.querySelector('.msg-status-cell').innerHTML = '<span class="badge badge-info">Read</span>';
                    }

                    this.openModal('messageModal');
                }

                if (deleteBtn) {
                    const row = deleteBtn.closest('tr');
                    const sender = row.getAttribute('data-sender') || 'this message';
                    this.confirmDelete({
                        title: 'Delete Inquiry',
                        message: `Remove customer inquiry from "${sender}"?`,
                        onConfirm: () => {
                            row.remove();
                            this.toast('Inquiry deleted.');
                            this.updateEmptyState('#messagesTableBody tr', 'messagesEmptyState');
                        },
                    });
                }
            });

            const sendReplyBtn = document.getElementById('sendReplyBtn');
            if (sendReplyBtn) {
                sendReplyBtn.addEventListener('click', () => {
                    const replyText = document.getElementById('msgReplyInput').value.trim();
                    if (!replyText) {
                        this.toast('Please write a short reply message first.', 'error');
                        return;
                    }
                    if (activeMsgRow) {
                        const msg = JSON.parse(activeMsgRow.getAttribute('data-message') || '{}');
                        msg.status = 'Replied';
                        activeMsgRow.setAttribute('data-status', 'Replied');
                        activeMsgRow.setAttribute('data-message', JSON.stringify(msg));
                        activeMsgRow.querySelector('.msg-status-cell').innerHTML = '<span class="badge badge-success">Replied</span>';
                    }
                    this.closeModal('messageModal');
                    this.toast('Reply prepared & marked as Replied.');
                });
            }
        },

        /* ------------------------------------------------------------------
           Settings Page
           ------------------------------------------------------------------ */
        initSettingsPage: function () {
            const form = document.getElementById('settingsForm');
            if (!form) return;

            form.addEventListener('submit', (e) => {
                e.preventDefault();
                this.showAlert('settingsAlertBox', 'Store and studio settings saved successfully (Design Preview).', 'success');
                this.toast('Settings updated successfully.');
            });
        },
    };

    window.AdminUI = AdminUI;
    document.addEventListener('DOMContentLoaded', () => AdminUI.init());
})();

