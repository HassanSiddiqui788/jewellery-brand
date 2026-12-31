<?php
/**
 * Page: Shopping Cart – Lorem Ipsum
 * Interactive luxury shopping bag with quantity controls, line totals,
 * and direct checkout routing.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../includes/config.php';

$base_path = '../';
$page_title = 'Shopping Bag – JARWAYA JEWELS';
$body_class = 'page page-cart';
$current_page = 'cart';
$page_css = ['checkout.css'];

require_once __DIR__ . '/../includes/header.php';
?>

<main id="main-content" class="checkout-page-container">
    <header class="checkout-hero-banner">
        <nav class="checkout-breadcrumb" aria-label="Breadcrumb">
            <a href="<?= $base_path ?>index.php">Home</a>
            <span class="sep">/</span>
            <span aria-current="page">Shopping Bag</span>
        </nav>
        <h1 class="checkout-title">Your Shopping Bag</h1>
        <p class="checkout-subtitle">Review your selected artisan jewelry pieces before proceeding to checkout.</p>
    </header>

    <div id="full-cart-content-wrapper">
        <!-- Live cart table or empty state rendered via JavaScript -->
        <div class="checkout-empty-state">
            <svg class="checkout-empty-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
                <line x1="3" y1="6" x2="21" y2="6"></line>
                <path d="M16 10a4 4 0 0 1-8 0"></path>
            </svg>
            <h2 class="checkout-empty-title">Your Shopping Bag is Empty</h2>
            <p class="checkout-empty-desc">You do not have any items in your bag yet. Explore our handcrafted collections of necklaces, bracelets, and earrings.</p>
            <a href="<?= $base_path ?>shop/collections/index.php" class="btn-browse-collections">
                <i class="fas fa-gem" aria-hidden="true"></i> Explore Collections
            </a>
        </div>
    </div>
</main>

<script>
(function() {
    'use strict';

    const CART_KEY = 'bijoux_cart_items';
    const container = document.getElementById('full-cart-content-wrapper');

    function getCart() {
        try {
            const raw = localStorage.getItem(CART_KEY);
            return raw ? JSON.parse(raw) : [];
        } catch (e) {
            return [];
        }
    }

    function saveCart(cart) {
        try {
            localStorage.setItem(CART_KEY, JSON.stringify(cart));
            // Trigger storage event for cross-tab or header badge updates
            window.dispatchEvent(new Event('storage'));
            updateHeaderBadges(cart);
        } catch (e) {}
    }

    function updateHeaderBadges(cart) {
        let total = 0;
        cart.forEach(item => {
            total += (parseInt(item.qty, 10) || 1);
        });
        document.querySelectorAll('.elementor-button-icon-qty').forEach(b => {
            b.textContent = total;
            b.setAttribute('data-counter', total);
        });
    }

    function formatPrice(num) {
        var val = parseFloat(num) || 0;
        return 'Rs. ' + Math.round(val).toLocaleString('en-US');
    }

    let liveStockMap = {};

    function itemKey(item) {
        return String(item.id || item.slug || item.title || '');
    }

    async function refreshLiveStock(cart) {
        try {
            const res = await fetch('<?= $base_path ?>api/stock-check.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ items: cart })
            });
            const data = await res.json();
            if (data && data.success && Array.isArray(data.items)) {
                liveStockMap = {};
                let changed = false;
                data.items.forEach((info, i) => {
                    const k = cart[i] ? itemKey(cart[i]) : info.key;
                    liveStockMap[k] = info;
                    if (info && info.found && cart[i]) {
                        const dbPrice = parseFloat(info.effective_price);
                        if (!isNaN(dbPrice) && dbPrice > 0 && Math.abs((parseFloat(cart[i].priceNum) || 0) - dbPrice) > 0.01) {
                            cart[i].priceNum = dbPrice;
                            changed = true;
                        }
                        if (info.id && String(cart[i].id) !== String(info.id)) {
                            cart[i].id = String(info.id);
                            changed = true;
                        }
                        if (info.slug && cart[i].slug !== info.slug) {
                            cart[i].slug = info.slug;
                            changed = true;
                        }
                        if (info.name && cart[i].title !== info.name) {
                            cart[i].title = info.name;
                            changed = true;
                        }
                        if (typeof info.stock === 'number') {
                            cart[i].maxStock = info.stock;
                        }
                    }
                });
                if (changed) {
                    saveCart(cart);
                }
            }
        } catch (e) {}
    }

    function renderFullCart() {
        const cart = getCart();

        if (!cart || cart.length === 0) {
            container.innerHTML = `
                <div class="checkout-empty-state">
                    <svg class="checkout-empty-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
                        <line x1="3" y1="6" x2="21" y2="6"></line>
                        <path d="M16 10a4 4 0 0 1-8 0"></path>
                    </svg>
                    <h2 class="checkout-empty-title">Your Shopping Bag is Empty</h2>
                    <p class="checkout-empty-desc">You do not have any items in your bag yet. Explore our handcrafted collections of necklaces, bracelets, and earrings.</p>
                    <a href="<?= $base_path ?>shop/collections/index.php" class="btn-browse-collections">
                        <i class="fas fa-gem" aria-hidden="true"></i> Explore Collections
                    </a>
                </div>
            `;
            return;
        }

        let subtotal = 0;
        let rowsHtml = '';
        let hasStockBlock = false;
        let stockWarningMsg = '';

        cart.forEach((item, index) => {
            const qty = parseInt(item.qty, 10) || 1;
            const info = liveStockMap[itemKey(item)] || null;
            const price = (info && info.found && info.effective_price !== undefined && info.effective_price !== null) ? parseFloat(info.effective_price) : (parseFloat(item.priceNum) || 0);
            const lineTotal = price * qty;
            subtotal += lineTotal;

            let stockPill = '';
            let disablePlus = false;
            if (info) {
                stockPill = `<div class="stock-status-pill is-compact ${info.badge_class || ''}"><span class="stock-dot" aria-hidden="true"></span><span>${info.stock_label || ''}</span></div>`;
                if (!info.can_purchase) {
                    hasStockBlock = true;
                    stockWarningMsg = `"${item.title}" is currently ${info.stock_label}. Please remove it to proceed.`;
                    disablePlus = true;
                } else if (qty > info.stock) {
                    hasStockBlock = true;
                    stockWarningMsg = `Only ${info.stock} unit(s) available for "${item.title}". Please reduce the quantity.`;
                    disablePlus = true;
                } else if (qty >= info.stock) {
                    disablePlus = true;
                }
            }

            const demoFallbackImg = '<?= $base_path ?>assets/icons/logo.png?v=4';
            let imgSrc = (typeof window.jarwayaNormalizeProductImg === 'function')
                ? window.jarwayaNormalizeProductImg(item.img, item.url, item.title, '<?= $base_path ?>')
                : (item.img || demoFallbackImg);
            if (!imgSrc) imgSrc = demoFallbackImg;

            rowsHtml += `
                <tr>
                    <td>
                        <div class="cart-item-flex">
                            <img src="${imgSrc}" alt="${item.title || 'Product'}" class="cart-item-img">
                            <div>
                                <a href="${item.url || '#'}" class="cart-item-title">${item.title || 'Artisan Jewelry'}</a>
                                ${stockPill}
                            </div>
                        </div>
                    </td>
                    <td>${formatPrice(price)}</td>
                    <td>
                        <div class="qty-stepper">
                            <button type="button" class="qty-btn btn-qty-minus" data-index="${index}" aria-label="Decrease">&minus;</button>
                            <span class="qty-val">${qty}</span>
                            <button type="button" class="qty-btn btn-qty-plus" data-index="${index}" aria-label="Increase" ${disablePlus ? 'disabled style="opacity:0.4;cursor:not-allowed;"' : ''}>&plus;</button>
                        </div>
                    </td>
                    <td style="font-weight: 600; color: var(--color-primary);">${formatPrice(lineTotal)}</td>
                    <td style="text-align: center;">
                        <button type="button" class="btn-remove-cart-item" data-index="${index}" title="Remove item" aria-label="Remove item">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </td>
                </tr>
            `;
        });

        const warningHtml = hasStockBlock
            ? `<div style="margin-bottom:14px;padding:10px 12px;background:rgba(166,38,38,0.08);border:1px solid rgba(166,38,38,0.22);border-radius:4px;color:#A62626;font-size:12px;font-weight:500;">${stockWarningMsg}</div>`
            : '';

        container.innerHTML = `
            <div class="cart-layout-grid">
                <div class="cart-table-card">
                    <table class="cart-items-table" aria-label="Shopping Bag Table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Subtotal</th>
                                <th style="text-align: center;">Remove</th>
                            </tr>
                        </thead>
                        <tbody>
                            ${rowsHtml}
                        </tbody>
                    </table>
                </div>

                <div class="cart-summary-card">
                    <h2 class="summary-heading" style="margin-bottom: 20px;">Cart Totals</h2>
                    ${warningHtml}
                    <div class="summary-totals-table" style="border: none; padding: 0;">
                        <div class="summary-totals-row">
                            <span>Subtotal</span>
                            <strong>${formatPrice(subtotal)}</strong>
                        </div>
                        <div class="summary-totals-row">
                            <span>Delivery</span>
                            <span style="color: #2e7d32; font-weight: 600;">Complimentary</span>
                        </div>
                        <div class="summary-totals-row grand-total">
                            <span>Total</span>
                            <span class="grand-total-amount">${formatPrice(subtotal)}</span>
                        </div>
                    </div>
                    <a href="${hasStockBlock ? '#' : 'checkout.php'}" class="btn-proceed-checkout ${hasStockBlock ? 'is-disabled' : ''}" ${hasStockBlock ? 'aria-disabled="true"' : ''}>
                        Proceed to Checkout <i class="fas fa-arrow-right" style="margin-left: 6px;"></i>
                    </a>
                </div>
            </div>
        `;

        bindCartEvents();
    }

    function bindCartEvents() {
        container.querySelectorAll('.btn-qty-minus').forEach(btn => {
            btn.addEventListener('click', function() {
                const idx = parseInt(this.getAttribute('data-index'), 10);
                const cart = getCart();
                if (cart[idx]) {
                    if (cart[idx].qty > 1) {
                        cart[idx].qty -= 1;
                    } else {
                        cart.splice(idx, 1);
                    }
                    saveCart(cart);
                    renderFullCart();
                }
            });
        });

        container.querySelectorAll('.btn-qty-plus').forEach(btn => {
            btn.addEventListener('click', function() {
                if (this.disabled) return;
                const idx = parseInt(this.getAttribute('data-index'), 10);
                const cart = getCart();
                if (cart[idx]) {
                    const info = liveStockMap[itemKey(cart[idx])] || null;
                    const maxAllowed = (info && info.found) ? info.stock : (cart[idx].maxStock || 999);
                    const nextQty = (parseInt(cart[idx].qty, 10) || 1) + 1;
                    if (nextQty <= maxAllowed) {
                        cart[idx].qty = nextQty;
                        saveCart(cart);
                        renderFullCart();
                    }
                }
            });
        });

        container.querySelectorAll('.btn-remove-cart-item').forEach(btn => {
            btn.addEventListener('click', function() {
                const idx = parseInt(this.getAttribute('data-index'), 10);
                const cart = getCart();
                if (cart[idx]) {
                    cart.splice(idx, 1);
                    saveCart(cart);
                    renderFullCart();
                }
            });
        });
    }

    async function initCartPage() {
        const cart = getCart();
        if (cart && cart.length > 0) {
            await refreshLiveStock(cart);
        }
        renderFullCart();
    }

    document.addEventListener('DOMContentLoaded', initCartPage);
})();
</script>

<?php
include __DIR__ . '/../includes/footer.php';
?>
