<?php
/**
 * Category: Necklaces – JARWAYA JEWELS
 */
require_once __DIR__ . '/../../../includes/config.php';
$base_path = '../../../';
$page_title = 'Necklaces – JARWAYA JEWELS';
$current_page = 'collections';

require_once __DIR__ . '/../../../includes/header.php';

// Fetch active necklaces dynamically from MySQL database
$all_categories = get_catalog_categories();
$products = get_catalog_products('necklaces');
?>

<main id="main-content" class="site-main">
    <header class="about-page-header">
        <h1 class="about-page-title">Necklaces</h1>
        <p class="about-page-subtitle">Sculptural pendants, layered chains, and handcrafted statement necklaces.</p>
        <div class="site-category-pills">
            <a href="<?= $base_path ?>shop/index.php">All Pieces</a>
            <?php foreach ($all_categories as $cat): ?>
                <a href="<?= e(category_url($cat->slug)) ?>" class="<?= strtolower($cat->slug) === 'necklaces' ? 'active' : '' ?>"><?= e($cat->name) ?></a>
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
                            <div class="home-product-meta"><?= e($prod->categoryName ?? 'Necklaces') ?> &bull; handcrafted</div>
                        </div>
                    </a>
                <?php endforeach; ?>
            <?php else: ?>
                <p style="grid-column: 1 / -1; text-align: center; padding: 50px 20px; color: #69727D; font-size: 14px;">No active necklaces are currently available.</p>
            <?php endif; ?>
        </div>
    </div>
</main>

<?php
require_once __DIR__ . '/../../../includes/footer.php';
?>
