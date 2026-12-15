<?php
/**
 * Category: Bracelets – JARWAYA JEWELS
 */
require_once __DIR__ . '/../../../includes/config.php';
$base_path = '../../../';
$page_title = 'Bracelets – JARWAYA JEWELS';
$current_page = 'collections';

require_once __DIR__ . '/../../../includes/header.php';

// Fetch active bracelets dynamically from MySQL database
$all_categories = get_catalog_categories();
$products = get_catalog_products('bracelets');
?>

<main id="main-content" class="site-main">
    <header class="about-page-header">
        <h1 class="about-page-title">Bracelets</h1>
        <p class="about-page-subtitle">Artisanal cuffs, sculpted bangles, and delicate wrist adornments.</p>
        <div class="site-category-pills">
            <a href="<?= $base_path ?>shop/index.php">All Pieces</a>
            <?php foreach ($all_categories as $cat): ?>
                <a href="<?= e(category_url($cat->slug)) ?>" class="<?= strtolower($cat->slug) === 'bracelets' ? 'active' : '' ?>"><?= e($cat->name) ?></a>
            <?php endforeach; ?>
        </div>
    </header>

    <div class="about-container" style="max-width: var(--site-max-width);">
        <div class="home-products-grid" style="grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));">
            <?php if (!empty($products)): ?>
                <?php foreach ($products as $prod): ?>
                    <a href="<?= e(product_url($prod->slug)) ?>" class="home-product-card">
                        <div class="home-product-thumb">
                            <img src="<?= $base_path ?><?= esc_attr(get_product_main_image($prod)) ?>" alt="<?= esc_attr($prod->name) ?>" loading="lazy">
                        </div>
                        <div class="home-product-info">
                            <h3 class="home-product-title"><?= e($prod->name) ?></h3>
                            <div class="home-product-price"><?= format_price($prod->effectivePrice()) ?></div>
                            <?= render_stock_badge_html($prod, true) ?>
                            <?= render_product_stars_html($prod->ratingAvg, $prod->reviewCount) ?>
                            <?php if (!empty($prod->description)): ?>
                                <p style="font-size: 11.5px; line-height: 1.5; color: #69727D; margin: 6px 0 8px;"><?= nl2br(e($prod->description)) ?></p>
                            <?php endif; ?>
                            <div class="home-product-meta"><?= e($prod->categoryName ?? 'Bracelets') ?> &bull; handcrafted</div>
                        </div>
                    </a>
                <?php endforeach; ?>
            <?php else: ?>
                <p style="grid-column: 1 / -1; text-align: center; padding: 50px 20px; color: #69727D; font-size: 14px;">No active bracelets are currently available.</p>
            <?php endif; ?>
        </div>
    </div>
</main>

<?php
require_once __DIR__ . '/../../../includes/footer.php';
?>
