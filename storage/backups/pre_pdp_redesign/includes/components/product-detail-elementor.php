<?php
/**
 * Shared Elementor / WooCommerce Product Detail View
 * Preserves the exact storefront product detail layout, multi-image gallery,
 * add-to-cart, genuine customer ratings & reviews, and Related Products
 * loaded dynamically from MySQL.
 */

$product_slug = $db_product ? $db_product->slug : ($fallback_slug ?? '');
$product_name = $db_product ? $db_product->name : ($fallback_name ?? 'Fine Jewellery');
$product_name_attr = e($product_name);
$product_id = $db_product ? (int) $db_product->id : 0;
$cat_name = ($db_product && $db_product->categoryName) ? $db_product->categoryName : ($fallback_category_name ?? 'Earrings');
$cat_slug = ($db_product && $db_product->categorySlug) ? $db_product->categorySlug : ($fallback_category_slug ?? 'earrings');
$effective_price = $db_product ? $db_product->effectivePrice() : (float) ($fallback_price ?? 1500);
$regular_price = $db_product ? $db_product->price : $effective_price;
$description_text = ($db_product && $db_product->description) ? $db_product->description : ($fallback_description ?? '');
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
?>
<div id="main" role="main" class="vamtam-main layout-full">
    <div class="woocommerce-notices-wrapper"></div>
    <div data-elementor-type="product" data-elementor-id="5024" class="elementor elementor-5024 elementor-location-single post-<?= $product_id ?> product type-product status-publish has-post-thumbnail product_cat-<?= e($cat_slug) ?> first instock shipping-taxable purchasable product-type-simple product" data-elementor-post-type="elementor_library">
        <section class="elementor-section elementor-top-section elementor-element elementor-element-4b162256 elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="4b162256" data-element_type="section" data-e-type="section">
            <div class="elementor-container elementor-column-gap-no">
                <div class="elementor-column elementor-col-50 elementor-top-column elementor-element elementor-element-131f71" data-id="131f71" data-element_type="column" data-e-type="column">
                    <div class="elementor-widget-wrap elementor-element-populated">
                        <div class="elementor-element elementor-element-5f360727 vamtam-has-full-sized-gallery vamtam-mbrowser-no-fsg elementor-widget elementor-widget-woocommerce-product-images" data-id="5f360727" data-element_type="widget" data-e-type="widget" data-widget_type="woocommerce-product-images.default">
                            <div class="elementor-widget-container">
                                <div class="pdp-gallery-showcase">
                                    <div class="woocommerce-product-gallery__image pdp-main-image-box">
                                        <a id="pdp-main-gallery-link" href="<?= $main_gallery_url ?>" target="_blank" rel="noopener" style="display:block; background:#FAF8F5; aspect-ratio:3/4; overflow:hidden; border-radius:4px;">
                                            <img id="pdp-main-image" fetchpriority="high" width="840" height="1120" src="<?= $main_gallery_url ?>" class="wp-post-image pdp-main-img" alt="<?= $product_name_attr ?>" decoding="async" style="width:100%; height:100%; object-fit:cover; display:block;" />
                                        </a>
                                    </div>
                                    <?php if (count($demo_gallery) > 1): ?>
                                    <div class="pdp-gallery-thumbs" role="list" aria-label="Product gallery thumbnails">
                                        <?php foreach ($demo_gallery as $g_idx => $g_rel_path):
                                            $g_url = $base_path . e($g_rel_path);
                                            $g_alt = $g_idx === 0 ? $product_name_attr : $product_name_attr . ' - View ' . ($g_idx + 1);
                                        ?>
                                        <button type="button"
                                                class="pdp-gallery-thumb <?= $g_idx === 0 ? 'is-active' : '' ?>"
                                                data-gallery-src="<?= $g_url ?>"
                                                data-gallery-alt="<?= $g_alt ?>"
                                                aria-label="View <?= $g_alt ?>">
                                            <img src="<?= $g_url ?>" alt="<?= $g_alt ?>" loading="lazy" />
                                        </button>
                                        <?php endforeach; ?>
                                    </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="elementor-column elementor-col-50 elementor-top-column elementor-element elementor-element-2e20e115" data-id="2e20e115" data-element_type="column" data-e-type="column">
                    <div class="elementor-widget-wrap elementor-element-populated">
                        <section class="elementor-section elementor-inner-section elementor-element elementor-element-38824ef elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="38824ef" data-element_type="section" data-e-type="section">
                            <div class="elementor-container elementor-column-gap-default">
                                <div class="elementor-column elementor-col-100 elementor-inner-column elementor-element elementor-element-d62274e" data-id="d62274e" data-element_type="column" data-e-type="column">
                                    <div class="elementor-widget-wrap elementor-element-populated">
                                        <div class="elementor-element elementor-element-39f506ae elementor-woo-meta--view-stacked elementor-widget elementor-widget-woocommerce-product-meta" data-id="39f506ae" data-element_type="widget" data-e-type="widget" data-widget_type="woocommerce-product-meta.default">
                                            <div class="elementor-widget-container">
                                                <div class="product_meta">
                                                    <span class="posted_in detail-container">
                                                        <span class="detail-content"><a href="<?= e(category_url($cat_slug)) ?>" rel="tag"><?= e($cat_name) ?></a></span>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="elementor-element elementor-element-10e58f43 elementor-widget elementor-widget-woocommerce-product-title elementor-page-title elementor-widget-heading" data-id="10e58f43" data-element_type="widget" data-e-type="widget" data-widget_type="woocommerce-product-title.default">
                                            <div class="elementor-widget-container">
                                                <h1 class="product_title entry-title elementor-heading-title elementor-size-default"><?= $product_name_attr ?></h1>
                                            </div>
                                        </div>
                                        <div id="pdpRatingBadgeWrap" style="margin: 6px 0 12px;">
                                            <a href="#product-reviews" style="text-decoration:none; color:inherit;">
                                                <?= render_product_stars_html($rating_avg, $review_count, true) ?>
                                            </a>
                                        </div>
                                        <div class="elementor-element elementor-element-59c40b4b elementor-widget elementor-widget-woocommerce-product-price" data-id="59c40b4b" data-element_type="widget" data-e-type="widget" data-widget_type="woocommerce-product-price.default">
                                            <div class="elementor-widget-container">
                                                <p class="price">
                                                    <span class="woocommerce-Price-amount amount"><?= format_price($effective_price) ?></span>
                                                    <?php if ($regular_price > $effective_price): ?>
                                                        <del style="font-size:0.75em; color:#8E8E93; margin-left:10px;"><?= format_price($regular_price) ?></del>
                                                    <?php endif; ?>
                                                </p>
                                                <div class="pdp-stock-row">
                                                    <div class="stock-status-pill <?= e($stock_meta['storefront_class']) ?>" data-stock-code="<?= e($stock_meta['code']) ?>">
                                                        <span class="stock-dot" aria-hidden="true"></span>
                                                        <span><?= e($stock_meta['storefront_label']) ?></span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="elementor-element elementor-element-1befffac vamtam-has-bijoux-alt elementor-add-to-cart-mobile--align-left e-add-to-cart--show-quantity-yes elementor-invisible elementor-widget elementor-widget-woocommerce-product-add-to-cart" data-id="1befffac" data-element_type="widget" data-e-type="widget" data-settings="{&quot;_animation&quot;:&quot;fadeIn&quot;,&quot;_animation_delay&quot;:350}" data-widget_type="woocommerce-product-add-to-cart.default">
                                            <div class="elementor-widget-container">
                                                <div class="elementor-add-to-cart elementor-product-simple"
                                                     data-product-id="<?= $product_id ?>"
                                                     data-product-slug="<?= e($product_slug) ?>"
                                                     data-product-sku="<?= e($sku_code) ?>"
                                                     data-max-stock="<?= max(0, $stock_qty) ?>"
                                                     data-can-purchase="<?= $can_purchase ? '1' : '0' ?>">
                                                    <form class="cart" action="#" method="post">
                                                        <div class="quantity">
                                                            <label class="screen-reader-text" for="<?= e($qty_input_id) ?>"><?= $product_name_attr ?> quantity</label>
                                                            <input
                                                                type="number"
                                                                id="<?= e($qty_input_id) ?>"
                                                                class="input-text qty text"
                                                                name="quantity"
                                                                value="<?= $can_purchase ? 1 : 0 ?>"
                                                                aria-label="Product quantity"
                                                                min="<?= $can_purchase ? 1 : 0 ?>"
                                                                max="<?= max(1, $stock_qty) ?>"
                                                                step="1"
                                                                placeholder=""
                                                                inputmode="numeric"
                                                                autocomplete="off"
                                                                <?= !$can_purchase ? 'disabled' : '' ?>
                                                            />
                                                        </div>
                                                        <div class="pdp-action-row">
                                                            <button type="submit" name="add-to-cart" value="<?= $product_id ?>"
                                                                    data-product-slug="<?= e($product_slug) ?>"
                                                                    data-max-stock="<?= max(0, $stock_qty) ?>"
                                                                    data-can-purchase="<?= $can_purchase ? '1' : '0' ?>"
                                                                    class="single_add_to_cart_button button alt"
                                                                    <?= !$can_purchase ? 'disabled aria-disabled="true"' : '' ?>>
                                                                <?= $can_purchase ? 'Add to cart' : e($stock_meta['storefront_label']) ?>
                                                            </button>
                                                            <button type="button"
                                                                    value="<?= $product_id ?>"
                                                                    data-product-slug="<?= e($product_slug) ?>"
                                                                    data-max-stock="<?= max(0, $stock_qty) ?>"
                                                                    data-can-purchase="<?= $can_purchase ? '1' : '0' ?>"
                                                                    class="pdp-buy-now-btn"
                                                                    <?= !$can_purchase ? 'disabled aria-disabled="true"' : '' ?>>
                                                                Buy Now
                                                            </button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="elementor-element elementor-element-32b47a0 elementor-widget elementor-widget-heading" data-id="32b47a0" data-element_type="widget" data-e-type="widget" data-widget_type="heading.default">
                                            <div class="elementor-widget-container">
                                                <h5 class="elementor-heading-title elementor-size-default">Description</h5>
                                            </div>
                                        </div>
                                        <div class="elementor-element elementor-element-437b28b elementor-widget elementor-widget-text-editor" data-id="437b28b" data-element_type="widget" data-e-type="widget" data-widget_type="text-editor.default">
                                            <div class="elementor-widget-container">
                                                <?= nl2br(e($description_text)) ?>
                                            </div>
                                        </div>
                                        <div class="elementor-element elementor-element-e8c4a0c elementor-widget elementor-widget-heading" data-id="e8c4a0c" data-element_type="widget" data-e-type="widget" data-widget_type="heading.default">
                                            <div class="elementor-widget-container">
                                                <h5 class="elementor-heading-title elementor-size-default">Details</h5>
                                            </div>
                                        </div>
                                        <div class="elementor-element elementor-element-32e60ed elementor-widget elementor-widget-woocommerce-product-content" data-id="32e60ed" data-element_type="widget" data-e-type="widget" data-widget_type="woocommerce-product-content.default">
                                            <div class="elementor-widget-container">
                                                <div class="vgblk-rw-wrapper limit-wrapper"><?= $product_details_html ?? ('SKU: ' . e($sku_code) . '<br />Category: ' . e($cat_name) . '<br />Availability: ' . e($stock_meta['storefront_label'])) ?></div>
                                            </div>
                                        </div>
                                        <div class="elementor-element elementor-element-a311a57 elementor-widget elementor-widget-heading" data-id="a311a57" data-element_type="widget" data-e-type="widget" data-widget_type="heading.default">
                                            <div class="elementor-widget-container">
                                                <h5 class="elementor-heading-title elementor-size-default">Delivery</h5>
                                            </div>
                                        </div>
                                        <div class="elementor-element elementor-element-06fe635 elementor-widget elementor-widget-text-editor" data-id="06fe635" data-element_type="widget" data-e-type="widget" data-widget_type="text-editor.default">
                                            <div class="elementor-widget-container">
                                                <p><a href="<?= $base_path ?>pages/shipping.php">Check Delivery Options</a></p>
                                            </div>
                                        </div>
                                        <div class="elementor-element elementor-element-94d6b72 elementor-widget elementor-widget-heading" data-id="94d6b72" data-element_type="widget" data-e-type="widget" data-widget_type="heading.default">
                                            <div class="elementor-widget-container">
                                                <h5 class="elementor-heading-title elementor-size-default">Return &amp; Cancellation</h5>
                                            </div>
                                        </div>
                                        <div class="elementor-element elementor-element-e6939ef elementor-widget elementor-widget-text-editor" data-id="e6939ef" data-element_type="widget" data-e-type="widget" data-widget_type="text-editor.default">
                                            <div class="elementor-widget-container">
                                                <a href="<?= $base_path ?>pages/returns.php">Read More</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                    </div>
                </div>
            </div>
        </section>

        <!-- Genuine Customer Reviews & Rating Submission Section -->
        <?php if ($product_id > 0): ?>
        <section id="product-reviews" class="pdp-reviews-section" aria-labelledby="pdpReviewsHeading">
            <div class="pdp-reviews-container">
                <div class="pdp-reviews-header">
                    <div>
                        <h3 id="pdpReviewsHeading" class="pdp-reviews-heading">Customer Reviews</h3>
                        <div id="pdpReviewsSummaryLive">
                            <?= render_product_stars_html($rating_avg, $review_count, true) ?>
                        </div>
                    </div>
                </div>

                <div class="pdp-reviews-layout">
                    <!-- Review Submission Form -->
                    <div class="pdp-review-form-card">
                        <h4 class="pdp-review-form-title">Share Your Review</h4>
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

                    <!-- Real Customer Reviews List -->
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
                                            <h5 class="pdp-review-card-title"><?= e((string) $rev['review_title']) ?></h5>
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

        <section class="elementor-section elementor-top-section elementor-element elementor-element-193548ee elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="193548ee" data-element_type="section" data-e-type="section" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
            <div class="elementor-container elementor-column-gap-no">
                <div class="elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-67380f10" data-id="67380f10" data-element_type="column" data-e-type="column">
                    <div class="elementor-widget-wrap elementor-element-populated">
                        <div class="elementor-element elementor-element-7e8de854 elementor-widget elementor-widget-heading" data-id="7e8de854" data-element_type="widget" data-e-type="widget" data-widget_type="heading.default">
                            <div class="elementor-widget-container">
                                <h3 class="elementor-heading-title elementor-size-default">RELATED PRODUCTS</h3>
                            </div>
                        </div>
                        <div class="elementor-element elementor-element-23754ab0 elementor-grid-tablet-2 elementor-grid-mobile-1 elementor-grid-4 elementor-products-grid elementor-wc-products elementor-widget elementor-widget-woocommerce-product-related" data-id="23754ab0" data-element_type="widget" data-e-type="widget" data-widget_type="woocommerce-product-related.default">
                            <div class="elementor-widget-container">
                                <?php
                                $related_products = array_filter(get_catalog_products(), static function ($p) use ($db_product): bool {
                                    return ($p->id ?? 0) != ($db_product->id ?? 0);
                                });
                                usort($related_products, static function ($a, $b) use ($cat_slug): int {
                                    $aSame = strtolower((string) ($a->categorySlug ?? '')) === strtolower($cat_slug) ? 0 : 1;
                                    $bSame = strtolower((string) ($b->categorySlug ?? '')) === strtolower($cat_slug) ? 0 : 1;
                                    return $aSame <=> $bSame;
                                });
                                $related_products = array_slice($related_products, 0, 3);
                                ?>
                                <section class="related products">
                                    <h2>Complementary Pieces</h2>
                                    <ul class="products elementor-grid vamtam-wc columns-3" style="display:flex; flex-wrap:wrap; gap:24px; list-style:none; padding:0; margin:24px 0 0 0;">
                                        <?php foreach ($related_products as $rp): ?>
                                        <li class="product type-product" style="flex:1; min-width:240px; max-width:340px; margin-bottom:20px;">
                                            <a href="<?= e(product_url($rp->slug)) ?>" class="woocommerce-LoopProduct-link woocommerce-loop-product__link" style="display:block; text-decoration:none;">
                                                <div style="background:#FAF8F5; border-radius:8px; overflow:hidden; aspect-ratio:420/583;">
                                                    <img width="840" height="1120" src="<?= $base_path ?><?= e(get_product_main_image($rp)) ?>" class="attachment-woocommerce_thumbnail size-woocommerce_thumbnail" alt="<?= e($rp->name) ?>" style="width:100%; height:100%; object-fit:cover; display:block;" />
                                                </div>
                                            </a>
                                            <div class="vamtam-product-content" style="padding-top:14px; text-align:left;">
                                                <a href="<?= e(product_url($rp->slug)) ?>" class="woocommerce-LoopProduct-link woocommerce-loop-product__link" style="text-decoration:none; color:inherit;">
                                                    <h2 class="woocommerce-loop-product__title" style="font-family:'Sorts Mill Goudy', serif; font-size:18px; margin:0 0 6px 0; color:#051F34;"><?= e($rp->name) ?></h2>
                                                    <span class="price" style="font-family:'Montserrat', sans-serif; font-size:15px; font-weight:600; color:#051F34;">
                                                        <span class="woocommerce-Price-amount amount"><?= format_price($rp->effectivePrice()) ?></span>
                                                    </span>
                                                </a>
                                                <?= render_stock_badge_html($rp, true) ?>
                                                <?= render_product_stars_html($rp->ratingAvg, $rp->reviewCount) ?>
                                                <div class="vamtam-product-tags" style="font-size:11px; text-transform:uppercase; letter-spacing:1px; color:#A89060; margin-top:4px;">
                                                    <span><?= e($rp->categoryName ?? 'Jewellery') ?></span>
                                                </div>
                                            </div>
                                        </li>
                                        <?php endforeach; ?>
                                    </ul>
                                </section>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div><!-- #main -->

<script>
(function() {
    'use strict';
    var mainImg = document.getElementById('pdp-main-image');
    var mainLink = document.getElementById('pdp-main-gallery-link');
    var thumbs = document.querySelectorAll('.pdp-gallery-thumb');
    thumbs.forEach(function(btn) {
        btn.addEventListener('click', function() {
            var src = btn.getAttribute('data-gallery-src');
            var alt = btn.getAttribute('data-gallery-alt') || '';
            if (mainImg && src) {
                mainImg.src = src;
                if (alt) mainImg.alt = alt;
            }
            if (mainLink && src) {
                mainLink.href = src;
            }
            thumbs.forEach(function(b) { b.classList.remove('is-active'); });
            btn.classList.add('is-active');
        });
    });

    // Interactive 1-5 star selector & customer review submission
    var starPicker = document.getElementById('pdpStarPicker');
    var ratingInput = document.getElementById('pdpReviewRatingInput');
    if (starPicker && ratingInput) {
        var starBtns = starPicker.querySelectorAll('.star-pick-btn');
        var paintStars = function(val) {
            starBtns.forEach(function(b) {
                var r = parseInt(b.getAttribute('data-rating') || '0', 10);
                b.classList.toggle('is-selected', r <= val);
            });
        };
        starBtns.forEach(function(b) {
            b.addEventListener('click', function() {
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

        var esc = function(s) {
            return String(s || '').replace(/[&<>"']/g, function(m) {
                return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' }[m];
            });
        };
        var buildStars = function(avg, count) {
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

        reviewForm.addEventListener('submit', async function(e) {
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
                        (rev.review_title ? '<h5 class="pdp-review-card-title">' + esc(rev.review_title) + '</h5>' : '') +
                        '<p class="pdp-review-card-body">' + esc(rev.review_text).replace(/\n/g, '<br>') + '</p>';
                    reviewsList.prepend(card);
                }
                if (payload.summary) {
                    var sumHtml = buildStars(payload.summary.avg, payload.summary.count);
                    if (summaryWrap) summaryWrap.innerHTML = sumHtml;
                    if (badgeWrap) badgeWrap.innerHTML = '<a href="#product-reviews" style="text-decoration:none; color:inherit;">' + sumHtml + '</a>';
                }
                if (alertBox) {
                    alertBox.className = 'pdp-review-alert is-success';
                    alertBox.textContent = payload.message || 'Thank you! Your review has been published.';
                    alertBox.style.display = 'block';
                }
                reviewForm.reset();
                if (ratingInput) { ratingInput.value = '5'; }
                if (starPicker) {
                    starPicker.querySelectorAll('.star-pick-btn').forEach(function(b) { b.classList.add('is-selected'); });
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
