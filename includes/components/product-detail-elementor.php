<?php
/**
 * Shared Elementor / WooCommerce Product Detail View
 * Preserves the exact storefront product detail layout, gallery, add-to-cart,
 * specifications, and Related Products while reading dynamically from MySQL.
 *
 * Expects:
 * - $base_path (string)
 * - $db_product (\App\Models\Product|null)
 * - $fallback_name (string)
 * - $fallback_slug (string)
 * - $fallback_price (float)
 * - $fallback_description (string)
 * - $product_details_html (string)
 */

$product_slug = $db_product ? $db_product->slug : ($fallback_slug ?? '');
$product_name = $db_product ? $db_product->name : ($fallback_name ?? 'Fine Jewellery');
$product_name_attr = e($product_name);
$cat_name = ($db_product && $db_product->categoryName) ? $db_product->categoryName : ($fallback_category_name ?? 'Earrings');
$cat_slug = ($db_product && $db_product->categorySlug) ? $db_product->categorySlug : ($fallback_category_slug ?? 'earrings');
$effective_price = $db_product ? $db_product->effectivePrice() : (float) ($fallback_price ?? 1500);
$description_text = ($db_product && $db_product->description) ? $db_product->description : ($fallback_description ?? '');
$qty_input_id = 'quantity_' . substr(md5($product_slug), 0, 10);

$demo_gallery = get_product_demo_gallery(
    $product_slug,
    $db_product->id ?? null,
    $cat_slug,
    $db_product ?? null
);
?>
<div id="main" role="main" class="vamtam-main layout-full">
    <div class="woocommerce-notices-wrapper"></div>
    <div data-elementor-type="product" data-elementor-id="5024" class="elementor elementor-5024 elementor-location-single post-<?= (int) ($db_product->id ?? 0) ?> product type-product status-publish has-post-thumbnail product_cat-<?= e($cat_slug) ?> first instock shipping-taxable purchasable product-type-simple product" data-elementor-post-type="elementor_library">
        <section class="elementor-section elementor-top-section elementor-element elementor-element-4b162256 elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="4b162256" data-element_type="section" data-e-type="section">
            <div class="elementor-container elementor-column-gap-no">
                <div class="elementor-column elementor-col-50 elementor-top-column elementor-element elementor-element-131f71" data-id="131f71" data-element_type="column" data-e-type="column">
                    <div class="elementor-widget-wrap elementor-element-populated">
                        <div class="elementor-element elementor-element-5f360727 vamtam-has-full-sized-gallery vamtam-mbrowser-no-fsg elementor-widget elementor-widget-woocommerce-product-images" data-id="5f360727" data-element_type="widget" data-e-type="widget" data-widget_type="woocommerce-product-images.default">
                            <div class="elementor-widget-container">
                                <div class="woocommerce-product-gallery woocommerce-product-gallery--with-images woocommerce-product-gallery--columns-1 images" data-columns="1" style="opacity: 1; transition: opacity .25s ease-in-out;">
                                    <div class="woocommerce-product-gallery__wrapper">
                                        <?php foreach ($demo_gallery as $g_idx => $g_rel_path):
                                            $g_url = $base_path . e($g_rel_path);
                                            $g_alt = $g_idx === 0 ? $product_name_attr : $product_name_attr . ' - View ' . ($g_idx + 1);
                                        ?>
                                        <div data-thumb="<?= $g_url ?>" data-thumb-alt="<?= $g_alt ?>" class="woocommerce-product-gallery__image">
                                            <a href="<?= $g_url ?>" style="display:block; background:#FAF8F5; aspect-ratio:3/4; overflow:hidden;">
                                                <img<?= $g_idx === 0 ? ' fetchpriority="high"' : '' ?> width="840" height="1120" src="<?= $g_url ?>" class="<?= $g_idx === 0 ? 'wp-post-image' : '' ?>" alt="<?= $g_alt ?>" data-caption="" data-src="<?= $g_url ?>" data-large_image="<?= $g_url ?>" data-large_image_width="840" data-large_image_height="1120" decoding="async" style="width:100%; height:100%; object-fit:cover; display:block;" />
                                            </a>
                                        </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                                <script>
                                jQuery(document).ready(function () {
                                    const $fsGalls = jQuery('.vamtam-has-full-sized-gallery');
                                    jQuery.each($fsGalls, function (i, widget) {
                                        const $galEl = jQuery(widget).find('div.woocommerce-product-gallery'),
                                            mBrNoFsg = jQuery(widget).hasClass('vamtam-mbrowser-no-fsg');
                                        if (window.VAMTAM && window.VAMTAM.isMobileBrowser && mBrNoFsg) {
                                            jQuery(widget).addClass('vamtam-mobile-gallery');
                                            return;
                                        } else {
                                            $galEl.removeClass('woocommerce-product-gallery').addClass('woocommerce-product-gallery--vamtam');
                                        }
                                    });
                                });
                                </script>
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
                                                        <span class="detail-content"><a href="<?= $base_path ?>shop/categories/<?= e($cat_slug) ?>/index.php" rel="tag"><?= e($cat_name) ?></a></span>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="elementor-element elementor-element-10e58f43 elementor-widget elementor-widget-woocommerce-product-title elementor-page-title elementor-widget-heading" data-id="10e58f43" data-element_type="widget" data-e-type="widget" data-widget_type="woocommerce-product-title.default">
                                            <div class="elementor-widget-container">
                                                <h1 class="product_title entry-title elementor-heading-title elementor-size-default"><?= $product_name_attr ?></h1>
                                            </div>
                                        </div>
                                        <div class="elementor-element elementor-element-59c40b4b elementor-widget elementor-widget-woocommerce-product-price" data-id="59c40b4b" data-element_type="widget" data-e-type="widget" data-widget_type="woocommerce-product-price.default">
                                            <div class="elementor-widget-container">
                                                <p class="price"><span class="woocommerce-Price-amount amount"><?= format_price($effective_price) ?></span></p>
                                            </div>
                                        </div>
                                        <div class="elementor-element elementor-element-1befffac vamtam-has-bijoux-alt elementor-add-to-cart-mobile--align-left e-add-to-cart--show-quantity-yes elementor-invisible elementor-widget elementor-widget-woocommerce-product-add-to-cart" data-id="1befffac" data-element_type="widget" data-e-type="widget" data-settings="{&quot;_animation&quot;:&quot;fadeIn&quot;,&quot;_animation_delay&quot;:350}" data-widget_type="woocommerce-product-add-to-cart.default">
                                            <div class="elementor-widget-container">
                                                <div class="elementor-add-to-cart elementor-product-simple">
                                                    <form class="cart" action="#" method="post">
                                                        <div class="quantity">
                                                            <label class="screen-reader-text" for="<?= e($qty_input_id) ?>"><?= $product_name_attr ?> quantity</label>
                                                            <input
                                                                type="number"
                                                                id="<?= e($qty_input_id) ?>"
                                                                class="input-text qty text"
                                                                name="quantity"
                                                                value="1"
                                                                aria-label="Product quantity"
                                                                min="1"
                                                                step="1"
                                                                placeholder=""
                                                                inputmode="numeric"
                                                                autocomplete="off"
                                                            />
                                                        </div>
                                                        <button type="submit" name="add-to-cart" value="<?= (int) ($db_product->id ?? 0) ?>" class="single_add_to_cart_button button alt">Add to cart</button>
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
                                                <div class="vgblk-rw-wrapper limit-wrapper"><?= $product_details_html ?? '' ?></div>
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
                                $related_products = array_slice($related_products, 0, 3);
                                ?>
                                <section class="related products">
                                    <h2>Complementary Pieces</h2>
                                    <ul class="products elementor-grid vamtam-wc columns-3" style="display:flex; flex-wrap:wrap; gap:24px; list-style:none; padding:0; margin:24px 0 0 0;">
                                        <?php foreach ($related_products as $rp): ?>
                                        <li class="product type-product" style="flex:1; min-width:240px; max-width:340px; margin-bottom:20px;">
                                            <a href="<?= $base_path ?>shop/product/<?= e($rp->slug) ?>/index.php" class="woocommerce-LoopProduct-link woocommerce-loop-product__link" style="display:block; text-decoration:none;">
                                                <div style="background:#FAF8F5; border-radius:8px; overflow:hidden; aspect-ratio:420/583;">
                                                    <img width="840" height="1120" src="<?= $base_path ?><?= e(get_product_demo_image($rp)) ?>" class="attachment-woocommerce_thumbnail size-woocommerce_thumbnail" alt="<?= e($rp->name) ?>" style="width:100%; height:100%; object-fit:cover; display:block;" />
                                                </div>
                                            </a>
                                            <div class="vamtam-product-content" style="padding-top:14px; text-align:left;">
                                                <a href="<?= $base_path ?>shop/product/<?= e($rp->slug) ?>/index.php" class="woocommerce-LoopProduct-link woocommerce-loop-product__link" style="text-decoration:none; color:inherit;">
                                                    <h2 class="woocommerce-loop-product__title" style="font-family:'Sorts Mill Goudy', serif; font-size:18px; margin:0 0 6px 0; color:#051F34;"><?= e($rp->name) ?></h2>
                                                    <span class="price" style="font-family:'Montserrat', sans-serif; font-size:15px; font-weight:600; color:#051F34;">
                                                        <span class="woocommerce-Price-amount amount"><?= format_price($rp->effectivePrice()) ?></span>
                                                    </span>
                                                </a>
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
