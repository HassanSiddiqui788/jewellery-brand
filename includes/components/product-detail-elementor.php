<?php
/**
 * JARWAYA JEWELS — Redesigned Luxury Product Detail View
 * Preserves all existing MySQL Product model data, dynamic gallery/reviews/stock,
 * nav-toggle.js Add-to-Cart & Buy-Now contracts, and checkout flow.
 */

$product_slug = $db_product ? $db_product->slug : ($fallback_slug ?? '');
$product_name = $db_product ? $db_product->name : ($fallback_name ?? 'Fine Jewellery');
$product_name_attr = e($product_name);
$product_id = $db_product ? (int) $db_product->id : 0;
$cat_name = ($db_product && $db_product->categoryName) ? $db_product->categoryName : ($fallback_category_name ?? 'Jewellery');
$cat_slug = ($db_product && $db_product->categorySlug) ? $db_product->categorySlug : ($fallback_category_slug ?? 'collections');
$effective_price = $db_product ? $db_product->effectivePrice() : (float) ($fallback_price ?? 0);
$regular_price = $db_product ? $db_product->price : $effective_price;
$has_discount = ($db_product && $db_product->discountPrice !== null && $db_product->discountPrice > 0 && $db_product->discountPrice < $regular_price);
$discount_pct = $has_discount && $regular_price > 0
    ? (int) round((($regular_price - $effective_price) / $regular_price) * 100)
    : 0;
$description_text = ($db_product && $db_product->description) ? trim((string) $db_product->description) : trim((string) ($fallback_description ?? ''));
$stock_qty = $db_product ? (int) $db_product->stockQuantity : 0;
$sku_code = ($db_product && $db_product->sku) ? $db_product->sku : ($product_id > 0 ? 'JW-' . $product_id : '');
$can_purchase = $db_product ? $db_product->isPurchasable() : false;
$stock_meta = $db_product ? $db_product->stockStatus() : [
    'code' => 'unavailable',
    'storefront_label' => 'Currently Unavailable',
    'storefront_class' => 'stock-badge-unavailable',
    'can_purchase' => false,
];
$qty_input_id = 'quantity_' . substr(md5($product_slug), 0, 10);

$rating_avg = $db_product ? (float) $db_product->ratingAvg : 0.0;
$review_count = $db_product ? (int) $db_product->reviewCount : 0;
$approved_reviews = $product_id > 0 ? get_product_reviews($product_id, 50) : [];

$demo_gallery = get_product_gallery($product_id, $db_product ?? null);
$main_gallery_url = $base_path . e($demo_gallery[0] ?? 'assets/icons/logo.png?v=4');

$review_csrf = '';
try {
    $appInst = \Core\Application::getInstance();
    if ($appInst) {
        $review_csrf = $appInst->session()->csrfToken();
    }
} catch (\Throwable $e) {}

// Related products dynamically matched from active catalog (preferring same category)
$related_products = array_filter(get_catalog_products(), static function ($p) use ($product_id): bool {
    return (int) ($p->id ?? 0) !== $product_id;
});
usort($related_products, static function ($a, $b) use ($cat_slug): int {
    $aSame = strtolower((string) ($a->categorySlug ?? '')) === strtolower((string) $cat_slug) ? 0 : 1;
    $bSame = strtolower((string) ($b->categorySlug ?? '')) === strtolower((string) $cat_slug) ? 0 : 1;
    return $aSame <=> $bSame;
});
$related_products = array_slice($related_products, 0, 4);
?>
<link rel="stylesheet" href="<?= $base_path ?>assets/css/pdp-luxury.css?v=6" media="all" />

<div id="main" role="main" class="vamtam-main layout-full pdp-luxury-root">
    <!-- Subtle Breadcrumb -->
    <div class="pdp-breadcrumb-bar">
        <div class="pdp-wrap">
            <nav class="pdp-breadcrumb" aria-label="Breadcrumb">
                <a href="<?= $base_path ?>index.php">Home</a>
                <span class="sep">/</span>
                <a href="<?= $base_path ?>shop/index.php">Jewellery</a>
                <span class="sep">/</span>
                <a href="<?= e(category_url($cat_slug)) ?>"><?= e($cat_name) ?></a>
                <span class="sep">/</span>
                <span aria-current="page"><?= $product_name_attr ?></span>
            </nav>
        </div>
    </div>

    <!-- Primary Asymmetrical Product Split (`.product` class required for nav-toggle.js cart extractor) -->
    <section class="pdp-hero-section">
        <div class="pdp-wrap">
            <div class="pdp-split-grid product" data-product-id="<?= $product_id ?>">

                <!-- LEFT: Gallery Stage -->
                <div class="pdp-gallery-stage <?= count($demo_gallery) <= 1 ? 'is-single' : '' ?>">
                    <?php if (count($demo_gallery) > 1): ?>
                    <div class="pdp-thumbs-rail" role="list" aria-label="Product gallery thumbnails">
                        <?php foreach ($demo_gallery as $g_idx => $g_rel_path):
                            $g_url = $base_path . e($g_rel_path);
                            $g_alt = $g_idx === 0 ? $product_name_attr : $product_name_attr . ' - View ' . ($g_idx + 1);
                        ?>
                        <button type="button"
                                class="pdp-thumb-btn pdp-gallery-thumb <?= $g_idx === 0 ? 'is-active' : '' ?>"
                                data-gallery-src="<?= $g_url ?>"
                                data-gallery-alt="<?= $g_alt ?>"
                                data-gallery-index="<?= $g_idx ?>"
                                aria-label="View <?= $g_alt ?>">
                            <img src="<?= $g_url ?>" alt="<?= $g_alt ?>" loading="lazy" />
                        </button>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>

                    <div id="pdpMainViewer" class="pdp-main-viewer woocommerce-product-gallery__image" aria-label="Product image viewer">
                        <img id="pdp-main-image"
                             fetchpriority="high"
                             width="900"
                             height="960"
                             src="<?= $main_gallery_url ?>"
                             class="wp-post-image pdp-main-img"
                             alt="<?= $product_name_attr ?>"
                             decoding="async" />

                        <div class="pdp-gallery-tools">
                            <button type="button" id="pdpZoomToggleBtn" class="pdp-tool-btn" aria-label="Toggle zoom" title="Zoom image">
                                <i class="fas fa-search-plus" aria-hidden="true"></i>
                            </button>
                            <button type="button" id="pdpLightboxOpenBtn" class="pdp-tool-btn" aria-label="View fullscreen" title="Expand fullscreen">
                                <i class="fas fa-expand" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- RIGHT: Sticky Atelier Product Information & Purchase Panel -->
                <div class="pdp-info-panel">
                    <div class="pdp-meta-top">
                        <a href="<?= e(category_url($cat_slug)) ?>" class="pdp-category-tag"><?= e($cat_name) ?></a>
                        <?php if ($sku_code !== ''): ?>
                            <span class="pdp-sku-tag">SKU: <?= e($sku_code) ?></span>
                        <?php endif; ?>
                    </div>

                    <h1 class="product_title entry-title"><?= $product_name_attr ?></h1>

                    <div id="pdpRatingBadgeWrap" class="pdp-rating-row" style="<?= $review_count <= 0 ? 'display:none;' : '' ?>">
                        <a href="#product-reviews">
                            <?= render_product_stars_html($rating_avg, $review_count, false) ?>
                        </a>
                    </div>

                    <div class="pdp-price-row">
                        <p class="price">
                            <span class="woocommerce-Price-amount amount"><?= format_price($effective_price) ?></span>
                        </p>
                        <?php if ($has_discount): ?>
                            <span class="pdp-compare-price"><?= format_price($regular_price) ?></span>
                            <?php if ($discount_pct > 0): ?>
                                <span class="pdp-discount-badge">Save <?= $discount_pct ?>%</span>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>

                    <div class="pdp-stock-wrap">
                        <div class="stock-status-pill <?= e($stock_meta['storefront_class']) ?>" data-stock-code="<?= e($stock_meta['code']) ?>">
                            <span class="stock-dot" aria-hidden="true"></span>
                            <span><?= e($stock_meta['storefront_label']) ?></span>
                        </div>
                    </div>

                    <?php if ($description_text !== ''): ?>
                        <p class="pdp-short-desc"><?= nl2br(e($description_text)) ?></p>
                    <?php endif; ?>

                    <!-- Purchase Box (preserves .elementor-add-to-cart, input.qty, .single_add_to_cart_button & .pdp-buy-now-btn) -->
                    <div id="pdpPurchaseBox" class="pdp-purchase-box">
                        <div class="elementor-add-to-cart elementor-product-simple"
                             data-product-id="<?= $product_id ?>"
                             data-product-slug="<?= e($product_slug) ?>"
                             data-product-sku="<?= e($sku_code) ?>"
                             data-max-stock="<?= max(0, $stock_qty) ?>"
                             data-can-purchase="<?= $can_purchase ? '1' : '0' ?>">
                            <form class="cart" action="#" method="post" onsubmit="return false;">
                                <div class="pdp-controls-grid">
                                    <div class="pdp-qty-stepper" aria-label="Select quantity">
                                        <button type="button" id="pdpQtyDec" class="pdp-qty-btn" aria-label="Decrease quantity" <?= !$can_purchase ? 'disabled' : '' ?>>&minus;</button>
                                        <label class="screen-reader-text" for="<?= e($qty_input_id) ?>"><?= $product_name_attr ?> quantity</label>
                                        <input type="number"
                                               id="<?= e($qty_input_id) ?>"
                                               class="input-text qty text"
                                               name="quantity"
                                               value="<?= $can_purchase ? 1 : 0 ?>"
                                               min="<?= $can_purchase ? 1 : 0 ?>"
                                               max="<?= max(1, $stock_qty) ?>"
                                               step="1"
                                               inputmode="numeric"
                                               autocomplete="off"
                                               <?= !$can_purchase ? 'disabled' : '' ?> />
                                        <button type="button" id="pdpQtyInc" class="pdp-qty-btn" aria-label="Increase quantity" <?= !$can_purchase ? 'disabled' : '' ?>>+</button>
                                    </div>

                                    <button type="submit"
                                            id="pdpMainAddBtn"
                                            name="add-to-cart"
                                            value="<?= $product_id ?>"
                                            data-product-slug="<?= e($product_slug) ?>"
                                            data-product-url="<?= esc_attr(product_url($product_slug)) ?>"
                                            data-max-stock="<?= max(0, $stock_qty) ?>"
                                            data-can-purchase="<?= $can_purchase ? '1' : '0' ?>"
                                            class="single_add_to_cart_button button alt"
                                            <?= !$can_purchase ? 'disabled aria-disabled="true"' : '' ?>>
                                        <i class="fas fa-shopping-bag" aria-hidden="true" style="font-size: 12px;"></i>
                                        <span><?= $can_purchase ? 'Add to Cart' : e($stock_meta['storefront_label']) ?></span>
                                    </button>
                                </div>

                                <button type="button"
                                        value="<?= $product_id ?>"
                                        data-product-slug="<?= e($product_slug) ?>"
                                        data-product-url="<?= esc_attr(product_url($product_slug)) ?>"
                                        data-max-stock="<?= max(0, $stock_qty) ?>"
                                        data-can-purchase="<?= $can_purchase ? '1' : '0' ?>"
                                        class="pdp-buy-now-btn"
                                        <?= !$can_purchase ? 'disabled aria-disabled="true"' : '' ?>>
                                    Buy Now
                                </button>
                            </form>
                        </div>

                        <div id="pdpCartFeedback" class="pdp-cart-feedback" role="status" aria-live="polite">
                            <span id="pdpCartFeedbackMsg">Added to your shopping bag.</span>
                            <a href="<?= $base_path ?>shop/cart.php">View Bag &rarr;</a>
                        </div>
                    </div>

                    <!-- Delivery & Policy Assurances (uses existing supported checkout & policy features) -->
                    <div class="pdp-service-notes" aria-label="Order Assurance">
                        <div class="pdp-service-row">
                            <i class="fas fa-money-bill-wave" aria-hidden="true"></i>
                            <span>Cash on Delivery (COD) &amp; Bank Transfer accepted across Pakistan</span>
                        </div>
                        <div class="pdp-service-row">
                            <i class="fas fa-truck" aria-hidden="true"></i>
                            <span><a href="<?= $base_path ?>pages/shipping.php">View Nationwide Delivery Information</a></span>
                        </div>
                        <div class="pdp-service-row">
                            <i class="fas fa-undo-alt" aria-hidden="true"></i>
                            <span><a href="<?= $base_path ?>pages/returns.php">Read Returns &amp; Exchange Policy</a></span>
                        </div>
                    </div>

                    <!-- Editorial Specification Accordions (Database-Backed Only) -->
                    <div class="pdp-accordions">
                        <?php if ($description_text !== ''): ?>
                        <details class="pdp-acc-item" open>
                            <summary class="pdp-acc-summary">
                                <span>Description</span>
                                <i class="fas fa-chevron-down pdp-acc-icon" aria-hidden="true"></i>
                            </summary>
                            <div class="pdp-acc-body">
                                <?= nl2br(e($description_text)) ?>
                            </div>
                        </details>
                        <?php endif; ?>

                        <details class="pdp-acc-item" <?= $description_text === '' ? 'open' : '' ?>>
                            <summary class="pdp-acc-summary">
                                <span>Product Details</span>
                                <i class="fas fa-chevron-down pdp-acc-icon" aria-hidden="true"></i>
                            </summary>
                            <div class="pdp-acc-body">
                                <ul class="pdp-spec-list">
                                    <?php if ($sku_code !== ''): ?>
                                        <li><span>Product Reference (SKU)</span><strong><?= e($sku_code) ?></strong></li>
                                    <?php endif; ?>
                                    <li><span>Category</span><strong><?= e($cat_name) ?></strong></li>
                                    <li><span>Stock Availability</span><strong><?= e($stock_meta['storefront_label']) ?></strong></li>
                                    <li><span>Pricing Currency</span><strong>PKR (Rs.)</strong></li>
                                </ul>
                            </div>
                        </details>

                        <details class="pdp-acc-item">
                            <summary class="pdp-acc-summary">
                                <span>Jewellery Care</span>
                                <i class="fas fa-chevron-down pdp-acc-icon" aria-hidden="true"></i>
                            </summary>
                            <div class="pdp-acc-body">
                                Avoid direct contact with perfumes, moisture, and harsh chemicals. Gently buff with a soft dry cloth after wear and store individually in a clean pouch.
                            </div>
                        </details>

                        <details class="pdp-acc-item">
                            <summary class="pdp-acc-summary">
                                <span>Delivery &amp; Exchanges</span>
                                <i class="fas fa-chevron-down pdp-acc-icon" aria-hidden="true"></i>
                            </summary>
                            <div class="pdp-acc-body">
                                Supports Cash on Delivery and Bank Transfer across Pakistan. For complete courier coverage and exchange eligibility, please review <a href="<?= $base_path ?>pages/shipping.php" style="color: var(--pdp-espresso-900); text-decoration: underline;">Delivery &amp; Shipping</a> and <a href="<?= $base_path ?>pages/returns.php" style="color: var(--pdp-espresso-900); text-decoration: underline;">Returns &amp; Cancellations</a>.
                            </div>
                        </details>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Genuine Customer Reviews Section -->
    <?php if ($product_id > 0): ?>
    <section id="product-reviews" class="pdp-reviews-section" aria-labelledby="pdpReviewsHeading">
        <div class="pdp-wrap">
            <div class="pdp-reviews-header">
                <div>
                    <h2 id="pdpReviewsHeading" class="pdp-reviews-heading">Customer Reviews</h2>
                    <div id="pdpReviewsSummaryLive">
                        <?= render_product_stars_html($rating_avg, $review_count, true) ?>
                    </div>
                </div>
            </div>

            <div class="pdp-reviews-layout">
                <div class="pdp-review-form-card">
                    <h3 class="pdp-review-form-title">Share Your Review</h3>
                    <div id="pdpReviewAlert" class="pdp-review-alert" style="display:none;" role="status"></div>
                    <form id="pdpReviewForm" novalidate>
                        <input type="hidden" name="_token" value="<?= e($review_csrf) ?>" />
                        <input type="hidden" name="product_id" value="<?= $product_id ?>" />
                        <input type="hidden" name="rating" id="pdpReviewRatingInput" value="5" />

                        <div class="pdp-rf-group">
                            <label class="pdp-rf-label">Your Rating <span aria-hidden="true">*</span></label>
                            <div class="star-picker" id="pdpStarPicker" role="radiogroup" aria-label="Select rating from 1 to 5 stars">
                                <?php for ($s = 1; $s <= 5; $s++): ?>
                                <button type="button" class="star-pick-btn is-selected" data-rating="<?= $s ?>" aria-label="<?= $s ?> star<?= $s > 1 ? 's' : '' ?>">
                                    <i class="fas fa-star" aria-hidden="true"></i>
                                </button>
                                <?php endfor; ?>
                            </div>
                        </div>

                        <div class="pdp-rf-group">
                            <label class="pdp-rf-label" for="pdpReviewerName">Your Name <span aria-hidden="true">*</span></label>
                            <input type="text" id="pdpReviewerName" name="reviewer_name" class="pdp-rf-input" placeholder="e.g., Ayesha Khan" required maxlength="100" />
                        </div>

                        <div class="pdp-rf-group">
                            <label class="pdp-rf-label" for="pdpReviewerEmail">Email (Optional, kept private)</label>
                            <input type="email" id="pdpReviewerEmail" name="reviewer_email" class="pdp-rf-input" placeholder="you@example.com" maxlength="180" />
                        </div>

                        <div class="pdp-rf-group">
                            <label class="pdp-rf-label" for="pdpReviewTitle">Review Title (Optional)</label>
                            <input type="text" id="pdpReviewTitle" name="review_title" class="pdp-rf-input" placeholder="e.g., Stunning everyday finish" maxlength="160" />
                        </div>

                        <div class="pdp-rf-group">
                            <label class="pdp-rf-label" for="pdpReviewText">Your Comment <span aria-hidden="true">*</span></label>
                            <textarea id="pdpReviewText" name="review_text" class="pdp-rf-textarea" rows="4" placeholder="Tell others about the craftsmanship, finish, or comfort..." required maxlength="1500"></textarea>
                        </div>

                        <button type="submit" id="pdpReviewSubmitBtn" class="pdp-rf-submit">Submit Review</button>
                    </form>
                </div>

                <div class="pdp-reviews-list-wrap">
                    <div id="pdpReviewsList" class="pdp-reviews-list">
                        <?php if (empty($approved_reviews)): ?>
                            <div class="pdp-reviews-empty" id="pdpReviewsEmptyState">
                                No customer reviews yet. Be the first to review <strong><?= $product_name_attr ?></strong>.
                            </div>
                        <?php else: ?>
                            <?php foreach ($approved_reviews as $rev): ?>
                                <article class="pdp-review-card">
                                    <div class="pdp-review-top">
                                        <div>
                                            <strong class="pdp-reviewer-name"><?= e((string) $rev['reviewer_name']) ?></strong>
                                            <span class="pdp-review-date"><?= e(date('M j, Y', strtotime((string) $rev['created_at']))) ?></span>
                                        </div>
                                        <span class="rating-stars" aria-label="<?= (int) $rev['rating'] ?> out of 5 stars">
                                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                                <i class="<?= $i <= (int) $rev['rating'] ? 'fas' : 'far' ?> fa-star" aria-hidden="true"></i>
                                            <?php endfor; ?>
                                        </span>
                                    </div>
                                    <?php if (!empty($rev['review_title'])): ?>
                                        <h4 class="pdp-review-card-title"><?= e((string) $rev['review_title']) ?></h4>
                                    <?php endif; ?>
                                    <p class="pdp-review-card-body"><?= nl2br(e((string) $rev['review_text'])) ?></p>
                                </article>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Related Products (Deep Midnight Navy Band) -->
    <?php if (!empty($related_products)): ?>
    <section class="pdp-related-band" aria-label="Related Products">
        <div class="pdp-wrap">
            <div class="pdp-band-head">
                <div>
                    <span class="pdp-band-kicker">Curated Pairing</span>
                    <h2 class="pdp-band-title">Complementary Pieces</h2>
                </div>
                <a href="<?= e(category_url($cat_slug)) ?>" class="pdp-band-link">View All <?= e($cat_name) ?> &rarr;</a>
            </div>

            <div class="pdp-cards-grid">
                <?php foreach ($related_products as $rp): ?>
                <a href="<?= e(product_url($rp->slug)) ?>" class="pdp-rel-card">
                    <div class="pdp-rel-thumb">
                        <img src="<?= $base_path ?><?= esc_attr(get_product_main_image($rp)) ?>" alt="<?= esc_attr($rp->name) ?>" loading="lazy" />
                    </div>
                    <div class="pdp-rel-cat"><?= e($rp->categoryName ?? 'Jewellery') ?></div>
                    <h3 class="pdp-rel-title"><?= e($rp->name) ?></h3>
                    <div class="pdp-rel-price"><?= format_price($rp->effectivePrice()) ?></div>
                    <?= render_stock_badge_html($rp, true) ?>
                </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Lightweight Client-Side Recently Viewed Band (Espresso, hidden when empty) -->
    <section id="pdpRecentSection" class="pdp-recent-band" style="display:none;" aria-label="Recently Viewed Jewellery">
        <div class="pdp-wrap">
            <div class="pdp-band-head">
                <div>
                    <span class="pdp-band-kicker">Your Viewing History</span>
                    <h2 class="pdp-band-title">Recently Viewed</h2>
                </div>
                <a href="<?= $base_path ?>shop/index.php" class="pdp-band-link">Explore Gallery &rarr;</a>
            </div>
            <div id="pdpRecentGrid" class="pdp-cards-grid"></div>
        </div>
    </section>

    <!-- Lightbox Fullscreen Viewer Modal -->
    <div id="pdpLightboxModal" class="pdp-lightbox" role="dialog" aria-modal="true" aria-label="Fullscreen Product Image" aria-hidden="true">
        <button type="button" id="pdpLightboxClose" class="pdp-lightbox-close" aria-label="Close fullscreen">&times;</button>
        <?php if (count($demo_gallery) > 1): ?>
            <button type="button" id="pdpLightboxPrev" class="pdp-lightbox-nav pdp-lightbox-prev" aria-label="Previous image">&lsaquo;</button>
            <button type="button" id="pdpLightboxNext" class="pdp-lightbox-nav pdp-lightbox-next" aria-label="Next image">&rsaquo;</button>
        <?php endif; ?>
        <img id="pdpLightboxImg" src="<?= $main_gallery_url ?>" alt="<?= $product_name_attr ?>" class="pdp-lightbox-img" />
    </div>

    <!-- Mobile Sticky Purchase Bar -->
    <div id="pdpMobileSticky" class="pdp-mobile-sticky" aria-hidden="true">
        <div class="pdp-ms-meta">
            <div class="pdp-ms-name"><?= $product_name_attr ?></div>
            <div class="pdp-ms-price"><?= format_price($effective_price) ?></div>
        </div>
        <button type="button" id="pdpMobileAddBtn" class="pdp-ms-btn" <?= !$can_purchase ? 'disabled' : '' ?>>
            <?= $can_purchase ? 'Add to Cart' : e($stock_meta['storefront_label']) ?>
        </button>
    </div>
</div>

<script>
(function () {
    'use strict';

    var gallerySources = <?= json_encode(array_map(static fn($p) => $base_path . $p, $demo_gallery), JSON_UNESCAPED_SLASHES) ?>;
    var currentImgIndex = 0;

    var mainViewer = document.getElementById('pdpMainViewer');
    var mainImg = document.getElementById('pdp-main-image');
    var thumbs = document.querySelectorAll('.pdp-gallery-thumb');

    function setGalleryImage(idx) {
        if (!mainImg || !gallerySources.length) return;
        currentImgIndex = (idx + gallerySources.length) % gallerySources.length;
        var nextSrc = gallerySources[currentImgIndex];
        if (mainViewer) mainViewer.classList.add('is-switching');
        setTimeout(function () {
            mainImg.src = nextSrc;
            if (mainViewer) mainViewer.classList.remove('is-switching');
        }, 120);
        thumbs.forEach(function (b, i) {
            b.classList.toggle('is-active', i === currentImgIndex);
        });
    }

    thumbs.forEach(function (btn, idx) {
        btn.addEventListener('click', function () {
            setGalleryImage(idx);
        });
    });

    // Hover & Click Zoom
    var zoomBtn = document.getElementById('pdpZoomToggleBtn');
    function toggleZoom(forceOff) {
        if (!mainViewer || !mainImg) return;
        var next = forceOff === true ? false : !mainViewer.classList.contains('is-zoomed');
        mainViewer.classList.toggle('is-zoomed', next);
        if (!next) mainImg.style.transformOrigin = 'center center';
    }
    if (mainViewer && mainImg) {
        mainViewer.addEventListener('click', function (e) {
            if (e.target.closest('.pdp-gallery-tools')) return;
            toggleZoom();
        });
        mainViewer.addEventListener('mousemove', function (e) {
            if (!mainViewer.classList.contains('is-zoomed')) return;
            var rect = mainViewer.getBoundingClientRect();
            var xPct = ((e.clientX - rect.left) / rect.width) * 100;
            var yPct = ((e.clientY - rect.top) / rect.height) * 100;
            mainImg.style.transformOrigin = xPct.toFixed(1) + '% ' + yPct.toFixed(1) + '%';
        });
        mainViewer.addEventListener('mouseleave', function () {
            toggleZoom(true);
        });
    }
    if (zoomBtn) {
        zoomBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            toggleZoom();
        });
    }

    // Lightbox Viewer
    var lbModal = document.getElementById('pdpLightboxModal');
    var lbImg = document.getElementById('pdpLightboxImg');
    var lbOpen = document.getElementById('pdpLightboxOpenBtn');
    var lbClose = document.getElementById('pdpLightboxClose');
    var lbPrev = document.getElementById('pdpLightboxPrev');
    var lbNext = document.getElementById('pdpLightboxNext');

    function openLightbox() {
        if (!lbModal || !lbImg) return;
        lbImg.src = gallerySources[currentImgIndex] || (mainImg ? mainImg.src : '');
        lbModal.classList.add('is-open');
        lbModal.setAttribute('aria-hidden', 'false');
    }
    function closeLightbox() {
        if (!lbModal) return;
        lbModal.classList.remove('is-open');
        lbModal.setAttribute('aria-hidden', 'true');
    }
    if (lbOpen) lbOpen.addEventListener('click', function (e) { e.stopPropagation(); openLightbox(); });
    if (lbClose) lbClose.addEventListener('click', closeLightbox);
    if (lbModal) lbModal.addEventListener('click', function (e) { if (e.target === lbModal) closeLightbox(); });
    if (lbPrev) lbPrev.addEventListener('click', function () { setGalleryImage(currentImgIndex - 1); lbImg.src = gallerySources[currentImgIndex]; });
    if (lbNext) lbNext.addEventListener('click', function () { setGalleryImage(currentImgIndex + 1); lbImg.src = gallerySources[currentImgIndex]; });
    document.addEventListener('keydown', function (e) {
        if (!lbModal || !lbModal.classList.contains('is-open')) return;
        if (e.key === 'Escape') {
            closeLightbox();
        } else if (e.key === 'ArrowLeft') {
            setGalleryImage(currentImgIndex - 1);
            if (lbImg) lbImg.src = gallerySources[currentImgIndex] || lbImg.src;
        } else if (e.key === 'ArrowRight') {
            setGalleryImage(currentImgIndex + 1);
            if (lbImg) lbImg.src = gallerySources[currentImgIndex] || lbImg.src;
        }
    });

    // Architectural Quantity Stepper
    var qtyInput = document.getElementById('<?= e($qty_input_id) ?>');
    var qtyDec = document.getElementById('pdpQtyDec');
    var qtyInc = document.getElementById('pdpQtyInc');
    var maxQty = <?= max(0, $stock_qty) ?>;

    function clampQty(nextVal) {
        if (!qtyInput || maxQty <= 0) return;
        var v = Math.max(1, Math.min(maxQty, parseInt(nextVal, 10) || 1));
        qtyInput.value = String(v);
        if (qtyDec) qtyDec.disabled = v <= 1;
        if (qtyInc) qtyInc.disabled = v >= maxQty;
    }
    if (qtyDec) qtyDec.addEventListener('click', function () { clampQty((parseInt(qtyInput.value, 10) || 1) - 1); });
    if (qtyInc) qtyInc.addEventListener('click', function () { clampQty((parseInt(qtyInput.value, 10) || 1) + 1); });
    if (qtyInput) qtyInput.addEventListener('change', function () { clampQty(qtyInput.value); });

    // Cart Action Inline Feedback + Mobile Sticky Sync
    var mainAddBtn = document.getElementById('pdpMainAddBtn');
    var mobileAddBtn = document.getElementById('pdpMobileAddBtn');
    var cartFeedback = document.getElementById('pdpCartFeedback');
    var cartFeedbackMsg = document.getElementById('pdpCartFeedbackMsg');
    if (mainAddBtn) {
        mainAddBtn.addEventListener('click', function () {
            if (mainAddBtn.disabled) return;
            if (cartFeedback && cartFeedbackMsg) {
                var q = qtyInput ? (parseInt(qtyInput.value, 10) || 1) : 1;
                cartFeedbackMsg.textContent = q + ' × <?= addslashes($product_name) ?> added to your shopping bag.';
                cartFeedback.classList.remove('is-error');
                cartFeedback.classList.add('is-show');
            }
        });
    }
    if (mobileAddBtn && mainAddBtn) {
        mobileAddBtn.addEventListener('click', function () {
            mainAddBtn.click();
        });
    }

    var purchaseBox = document.getElementById('pdpPurchaseBox');
    var mobileSticky = document.getElementById('pdpMobileSticky');
    if (purchaseBox && mobileSticky && 'IntersectionObserver' in window) {
        var obs = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                var show = !entry.isIntersecting && entry.boundingClientRect.top < 0;
                mobileSticky.classList.toggle('is-visible', show);
                mobileSticky.setAttribute('aria-hidden', show ? 'false' : 'true');
            });
        }, { threshold: 0.05 });
        obs.observe(purchaseBox);
    }

    // Lightweight Client-Side Recently Viewed Products
    var RECENT_KEY = 'jarwaya_recently_viewed_v1';
    var currentItem = <?= json_encode([
        'id' => $product_id,
        'slug' => $product_slug,
        'name' => $product_name,
        'category' => $cat_name,
        'price' => format_price($effective_price),
        'image' => $demo_gallery[0] ?? 'assets/icons/logo.png?v=4',
        'url' => product_url($product_slug),
    ], JSON_UNESCAPED_SLASHES) ?>;

    function esc(s) {
        return String(s || '').replace(/[&<>"']/g, function (m) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' }[m];
        });
    }

    try {
        var rawRecent = localStorage.getItem(RECENT_KEY);
        var items = rawRecent ? JSON.parse(rawRecent) : [];
        if (!Array.isArray(items)) items = [];
        var others = items.filter(function (it) { return it && it.slug && it.slug !== currentItem.slug; }).slice(0, 4);

        var recentSection = document.getElementById('pdpRecentSection');
        var recentGrid = document.getElementById('pdpRecentGrid');
        if (recentSection && recentGrid && others.length > 0) {
            recentGrid.innerHTML = others.map(function (it) {
                return '<a href="' + esc('<?= $base_path ?>shop/product/view.php?slug=' + encodeURIComponent(it.slug)) + '" class="pdp-rel-card">' +
                    '<div class="pdp-rel-thumb"><img src="' + esc('<?= $base_path ?>' + String(it.image || '').replace(/^\/+/, '')) + '" alt="' + esc(it.name) + '" loading="lazy"></div>' +
                    '<div class="pdp-rel-cat">' + esc(it.category || 'Jewellery') + '</div>' +
                    '<h3 class="pdp-rel-title">' + esc(it.name) + '</h3>' +
                    '<div class="pdp-rel-price">' + esc(it.price) + '</div>' +
                '</a>';
            }).join('');
            recentSection.style.display = 'block';
        }

        if (currentItem.id > 0 && currentItem.slug) {
            var nextHistory = [currentItem].concat(items.filter(function (it) { return it && it.slug !== currentItem.slug; })).slice(0, 6);
            localStorage.setItem(RECENT_KEY, JSON.stringify(nextHistory));
        }
    } catch (e) {}

    // Star Rating Picker & Review Submission (Preserved Backend API)
    var starPicker = document.getElementById('pdpStarPicker');
    var ratingInput = document.getElementById('pdpReviewRatingInput');
    if (starPicker && ratingInput) {
        var starBtns = starPicker.querySelectorAll('.star-pick-btn');
        var paintStars = function (val) {
            starBtns.forEach(function (b) {
                var r = parseInt(b.getAttribute('data-rating') || '0', 10);
                b.classList.toggle('is-selected', r <= val);
            });
        };
        starBtns.forEach(function (b) {
            b.addEventListener('click', function () {
                var val = parseInt(b.getAttribute('data-rating') || '5', 10);
                ratingInput.value = String(val);
                paintStars(val);
            });
        });
    }

    var reviewForm = document.getElementById('pdpReviewForm');
    if (reviewForm) {
        var alertBox = document.getElementById('pdpReviewAlert');
        var submitBtn = document.getElementById('pdpReviewSubmitBtn');
        var reviewsList = document.getElementById('pdpReviewsList');
        var emptyState = document.getElementById('pdpReviewsEmptyState');
        var badgeWrap = document.getElementById('pdpRatingBadgeWrap');
        var summaryWrap = document.getElementById('pdpReviewsSummaryLive');

        var buildStars = function (avg, count) {
            var rounded = Math.round(avg);
            var h = '<div class="product-rating-summary"><span class="rating-stars">';
            for (var i = 1; i <= 5; i++) {
                h += '<i class="' + (i <= rounded ? 'fas' : 'far') + ' fa-star" aria-hidden="true"></i>';
            }
            var lbl = count === 1 ? '1 review' : count + ' reviews';
            h += '</span><span class="rating-avg-num">' + Number(avg).toFixed(1) + '</span>';
            h += '<span class="rating-count-text">(' + lbl + ')</span></div>';
            return h;
        };

        reviewForm.addEventListener('submit', async function (e) {
            e.preventDefault();
            if (alertBox) alertBox.style.display = 'none';
            var fd = new FormData(reviewForm);
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.textContent = 'Submitting...';
            }
            try {
                var res = await fetch('<?= $base_path ?>api/reviews.php', {
                    method: 'POST',
                    body: fd,
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                });
                var payload = await res.json();
                if (!res.ok || !payload.success) {
                    throw new Error(payload.message || 'Could not submit review.');
                }
                if (emptyState) emptyState.remove();
                if (reviewsList && payload.review) {
                    var rev = payload.review;
                    var stars = '';
                    for (var i = 1; i <= 5; i++) {
                        stars += '<i class="' + (i <= rev.rating ? 'fas' : 'far') + ' fa-star" aria-hidden="true"></i>';
                    }
                    var card = document.createElement('article');
                    card.className = 'pdp-review-card';
                    card.innerHTML =
                        '<div class="pdp-review-top"><div><strong class="pdp-reviewer-name">' + esc(rev.reviewer_name) + '</strong><span class="pdp-review-date">Just now</span></div>' +
                        '<span class="rating-stars">' + stars + '</span></div>' +
                        (rev.review_title ? '<h4 class="pdp-review-card-title">' + esc(rev.review_title) + '</h4>' : '') +
                        '<p class="pdp-review-card-body">' + esc(rev.review_text).replace(/\n/g, '<br>') + '</p>';
                    reviewsList.prepend(card);
                }
                if (payload.summary) {
                    var sumHtml = buildStars(payload.summary.avg, payload.summary.count);
                    if (summaryWrap) summaryWrap.innerHTML = sumHtml;
                    if (badgeWrap) {
                        badgeWrap.style.display = 'block';
                        badgeWrap.innerHTML = '<a href="#product-reviews">' + sumHtml + '</a>';
                    }
                }
                if (alertBox) {
                    alertBox.className = 'pdp-review-alert is-success';
                    alertBox.textContent = payload.message || 'Thank you! Your review has been published.';
                    alertBox.style.display = 'block';
                }
                reviewForm.reset();
                if (ratingInput) ratingInput.value = '5';
                if (starPicker) {
                    starPicker.querySelectorAll('.star-pick-btn').forEach(function (b) { b.classList.add('is-selected'); });
                }
            } catch (err) {
                if (alertBox) {
                    alertBox.className = 'pdp-review-alert is-error';
                    alertBox.textContent = err.message || 'Unable to submit review.';
                    alertBox.style.display = 'block';
                }
            } finally {
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.textContent = 'Submit Review';
                }
            }
        });
    }
})();
</script>
