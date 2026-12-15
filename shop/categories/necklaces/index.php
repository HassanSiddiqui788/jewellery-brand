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
$products = get_catalog_products('necklaces');
?>

<main id="main-content" class="site-main">
    <header class="about-page-header">
        <h1 class="about-page-title">Necklaces</h1>
        <p class="about-page-subtitle">Sculptural pendants, layered chains, and handcrafted statement necklaces.</p>
        <div class="site-category-pills">
            <a href="<?= $base_path ?>shop/index.php">All Pieces</a>
            <a href="<?= $base_path ?>shop/categories/necklaces/index.php" class="active">Necklaces</a>
            <a href="<?= $base_path ?>shop/categories/bracelets/index.php">Bracelets</a>
            <a href="<?= $base_path ?>shop/categories/earrings/index.php">Earrings</a>
        </div>
    </header>

    <div class="about-container" style="max-width: var(--site-max-width);">
        <div class="home-products-grid" style="grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));">
            <?php if (!empty($products)): ?>
                <?php foreach ($products as $prod): ?>
                    <a href="<?= $base_path ?>shop/product/<?= esc_attr($prod->slug) ?>/index.php" class="home-product-card">
                        <div class="home-product-thumb">
                            <img src="<?= $base_path ?><?= esc_attr(get_product_demo_image($prod)) ?>" alt="<?= esc_attr($prod->name) ?>" loading="lazy">
                        </div>
                        <div class="home-product-info">
                            <h3 class="home-product-title"><?= e($prod->name) ?></h3>
                            <div class="home-product-price"><?= format_price($prod->effectivePrice()) ?></div>
                            <?= render_product_stars_html($prod->ratingAvg, $prod->reviewCount) ?>
                            <div class="home-product-meta"><?= e($prod->categoryName ?? 'Necklaces') ?> &bull; handcrafted</div>
                        </div>
                    </a>
                <?php endforeach; ?>
            <?php else: ?>
                <a href="<?= $base_path ?>shop/product/splash-golden-necklace/index.php" class="home-product-card">
                    <div class="home-product-thumb">
                        <img src="<?= $base_path ?><?= esc_attr(get_product_demo_image(1, 'necklaces')) ?>" alt="Splash Golden Necklace" loading="lazy">
                    </div>
                    <div class="home-product-info">
                        <h3 class="home-product-title">Splash Golden Necklace</h3>
                        <div class="home-product-price">Rs. 28,500</div>
                        <div class="home-product-meta">necklaces &bull; handcrafted</div>
                    </div>
                </a>
                <a href="<?= $base_path ?>shop/product/exuberant-golden-necklace/index.php" class="home-product-card">
                    <div class="home-product-thumb">
                        <img src="<?= $base_path ?><?= esc_attr(get_product_demo_image(2, 'necklaces')) ?>" alt="Exuberant Golden Necklace" loading="lazy">
                    </div>
                    <div class="home-product-info">
                        <h3 class="home-product-title">Exuberant Golden Necklace</h3>
                        <div class="home-product-price">Rs. 24,900</div>
                        <div class="home-product-meta">necklaces &bull; handcrafted</div>
                    </div>
                </a>
            <?php endif; ?>
        </div>
    </div>
</main>

<?php
require_once __DIR__ . '/../../../includes/footer.php';
?>
