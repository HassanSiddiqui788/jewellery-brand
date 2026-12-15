<?php
/**
 * Dynamic Category Route – JARWAYA JEWELS
 * Renders any catalog category by ?slug=... dynamically from MySQL.
 */
require_once __DIR__ . '/../../includes/config.php';
$base_path = '../../';
$req_slug = isset($_GET['slug']) ? strtolower(trim((string) $_GET['slug'])) : '';
$all_categories = get_catalog_categories();
$matched_cat = null;
foreach ($all_categories as $cat) {
    if (strtolower($cat->slug) === $req_slug) {
        $matched_cat = $cat;
        break;
    }
}

if (!$matched_cat) {
    header('Location: ' . $base_path . 'shop/index.php');
    exit;
}

$page_title = $matched_cat->name . ' – JARWAYA JEWELS';
$current_page = 'collections';
require_once __DIR__ . '/../../includes/header.php';

$products = get_catalog_products($matched_cat->slug, 100);
?>

<main id="main-content" class="site-main">
    <header class="about-page-header">
        <h1 class="about-page-title"><?= e($matched_cat->name) ?></h1>
        <p class="about-page-subtitle"><?= e($matched_cat->description ?: ('Explore our curated ' . strtolower($matched_cat->name) . ' collection.')) ?></p>
        <div class="site-category-pills">
            <a href="<?= $base_path ?>shop/index.php">All Pieces</a>
            <?php foreach ($all_categories as $c):
                $cHref = is_file(__DIR__ . '/' . $c->slug . '/index.php')
                    ? ($base_path . 'shop/categories/' . e($c->slug) . '/index.php')
                    : ($base_path . 'shop/categories/view.php?slug=' . urlencode($c->slug));
            ?>
                <a href="<?= $cHref ?>" class="<?= strtolower($c->slug) === $req_slug ? 'active' : '' ?>"><?= e($c->name) ?></a>
            <?php endforeach; ?>
        </div>
    </header>

    <div class="about-container" style="max-width: var(--site-max-width);">
        <?php if (!empty($products)): ?>
        <div class="home-products-grid" style="grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));">
            <?php foreach ($products as $prod): ?>
                <a href="<?= $base_path ?>shop/product/<?= esc_attr($prod->slug) ?>/index.php" class="home-product-card">
                    <div class="home-product-thumb">
                        <img src="<?= $base_path ?><?= esc_attr(get_product_demo_image($prod)) ?>" alt="<?= esc_attr($prod->name) ?>" loading="lazy">
                    </div>
                    <div class="home-product-info">
                        <h3 class="home-product-title"><?= e($prod->name) ?></h3>
                        <div class="home-product-price"><?= format_price($prod->effectivePrice()) ?></div>
                        <?= render_product_stars_html($prod->ratingAvg, $prod->reviewCount) ?>
                        <div class="home-product-meta"><?= e($prod->categoryName ?? $matched_cat->name) ?> &bull; handcrafted</div>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div style="text-align:center; padding: 60px 20px;">
            <p style="font-size:15px; color:#69727D;">No active pieces in this category yet. Check back soon or explore <a href="<?= $base_path ?>shop/index.php" style="color:#051F34;">all jewellery</a>.</p>
        </div>
        <?php endif; ?>
    </div>
</main>

<?php
require_once __DIR__ . '/../../includes/footer.php';
