<?php
/**
 * Page: Shop All Fine Jewellery – JARWAYA JEWELS
 * Handcrafted Fine Jewellery & Modern Heirlooms
 */
require_once __DIR__ . '/../includes/config.php';
$base_path = '../';
$page_title = 'Shop All Fine Jewellery – JARWAYA JEWELS';
$body_class = 'archive post-type-archive post-type-archive-product page-shop';
$current_page = 'collections';

require_once __DIR__ . '/../includes/header.php';

// Fetch active products dynamically from MySQL database (with search support)
$search_query = isset($_GET['q']) ? trim((string)$_GET['q']) : (isset($_GET['s']) ? trim((string)$_GET['s']) : '');
$products = get_catalog_products(null, 100, $search_query !== '' ? $search_query : null);
$all_categories = get_catalog_categories();
?>

<main id="main-content" class="site-main">
    <!-- Luxury Page Header -->
    <header class="about-page-header">
        <?php if ($search_query !== ''): ?>
            <h1 class="about-page-title">Search Results</h1>
            <p class="about-page-subtitle">Showing <?= count($products) ?> <?= count($products) === 1 ? 'creation' : 'creations' ?> matching &ldquo;<?= e($search_query) ?>&rdquo;</p>
        <?php else: ?>
            <h1 class="about-page-title">Fine Jewellery Gallery</h1>
            <p class="about-page-subtitle">Discover our complete collection of handcrafted necklaces, bracelets, and earrings designed for timeless elegance.</p>
        <?php endif; ?>
        
        <!-- Category Filter Pills -->
        <div class="site-category-pills">
            <a href="<?= $base_path ?>shop/index.php" class="<?= empty($search_query) ? 'active' : '' ?>">All Pieces</a>
            <?php foreach ($all_categories as $cat): ?>
                <a href="<?= e(category_url($cat->slug)) ?>"><?= e($cat->name) ?></a>
            <?php endforeach; ?>
        </div>
    </header>

    <!-- Products Grid Container -->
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
                            <div class="home-product-meta"><?= e($prod->categoryName ?? 'Fine Jewellery') ?> &bull; handcrafted</div>
                        </div>
                    </a>
                <?php endforeach; ?>
            <?php elseif ($search_query !== ''): ?>
                <div style="grid-column: 1 / -1; text-align: center; padding: 70px 20px;">
                    <div style="font-size: 32px; color: #CB9274; margin-bottom: 16px;">
                        <i class="fas fa-search" aria-hidden="true"></i>
                    </div>
                    <h3 style="font-family: 'Sorts Mill Goudy', serif; font-size: 22px; color: #051F34; margin-bottom: 8px;">No matching jewellery pieces found</h3>
                    <p style="font-size: 14px; color: #8E8E93; max-width: 480px; margin: 0 auto 24px;">We could not find any items matching &ldquo;<?= e($search_query) ?>&rdquo;. Try searching by product name, style (necklace, bracelet, earrings), or gold finish.</p>
                    <a href="<?= $base_path ?>shop/index.php" style="display: inline-block; padding: 12px 28px; background: #051F34; color: #FFFFFF; text-decoration: none; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 1.5px; border-radius: 2px;">View All Creations</a>
                </div>
            <?php else: ?>
                <div style="grid-column: 1 / -1; text-align: center; padding: 70px 20px;">
                    <h3 style="font-family: 'Sorts Mill Goudy', serif; font-size: 22px; color: #051F34; margin-bottom: 8px;">No active jewellery pieces yet</h3>
                    <p style="font-size: 14px; color: #8E8E93; max-width: 480px; margin: 0 auto;">Our boutique catalogue is updated dynamically as pieces are added.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</main>

<?php
require_once __DIR__ . '/../includes/footer.php';
?>
