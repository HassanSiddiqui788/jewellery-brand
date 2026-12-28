<?php
/**
 * Page: Curated Collections – JARWAYA JEWELS
 * Handcrafted Fine Jewellery & Modern Heirlooms (100% Database-Driven)
 */
require_once __DIR__ . '/../../includes/config.php';
$base_path = '../../';
$page_title = 'Curated Collections – JARWAYA JEWELS';
$current_page = 'collections';

require_once __DIR__ . '/../../includes/header.php';

// Dynamically fetch all active categories from database
$categories = get_catalog_categories();
?>

<main id="main-content" class="site-main">
    <header class="about-page-header">
        <h1 class="about-page-title">Curated Collections</h1>
        <p class="about-page-subtitle">Distinctive fine jewellery shaped with sculptural harmony, artisanal mastery, and radiant poise</p>
        <div class="site-category-pills">
            <a href="<?= $base_path ?>shop/index.php">All Pieces</a>
            <?php foreach ($categories as $cat): ?>
                <a href="#<?= e($cat->slug) ?>"><?= e($cat->name) ?></a>
            <?php endforeach; ?>
        </div>
    </header>

    <div class="about-container" style="max-width: var(--site-max-width);">
        <?php if (!empty($categories)): ?>
            <?php foreach ($categories as $cat):
                $catProducts = get_catalog_products($cat->slug, 100);
            ?>
            <section id="<?= e($cat->slug) ?>" class="home-featured-section" style="padding: 30px 0 70px;" aria-label="<?= e($cat->name) ?> Collection">
                <div class="home-section-header">
                    <h2 class="home-section-heading"><?= e($cat->name) ?></h2>
                    <a href="<?= e(category_url($cat->slug)) ?>" class="home-section-link">View Category &rarr;</a>
                </div>
                <div class="home-products-grid" style="grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));">
                    <?php if (!empty($catProducts)): ?>
                        <?php foreach ($catProducts as $prod): ?>
                            <a href="<?= e(product_url($prod->slug)) ?>" class="home-product-card">
                                <div class="home-product-thumb">
                                    <img src="<?= $base_path ?><?= esc_attr(get_product_main_image($prod)) ?>" alt="<?= esc_attr($prod->name) ?>" loading="lazy">
                                </div>
                                <div class="home-product-info">
                                    <h3 class="home-product-title"><?= e($prod->name) ?></h3>
                                    <div class="home-product-price"><?= format_price($prod->effectivePrice()) ?></div>
                                    <?= render_stock_badge_html($prod, true) ?>
                                    <?= render_product_stars_html($prod->ratingAvg, $prod->reviewCount) ?>
                                    <?php if (strtolower((string) $cat->slug) === 'bracelets' && !empty($prod->description)): ?>
                                        <p style="font-size: 11.5px; line-height: 1.5; color: #69727D; margin: 6px 0 8px;"><?= nl2br(e($prod->description)) ?></p>
                                    <?php endif; ?>
                                    <div class="home-product-meta"><?= e($prod->categoryName ?? $cat->name) ?> &bull; handcrafted</div>
                                </div>
                            </a>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p style="grid-column: 1 / -1; text-align: center; padding: 36px 20px; color: #69727D; font-size: 14px;">No active pieces in <?= e($cat->name) ?> yet.</p>
                    <?php endif; ?>
                </div>
            </section>
            <?php endforeach; ?>
        <?php else: ?>
            <div style="text-align: center; padding: 70px 20px;">
                <p style="font-size: 15px; color: #69727D;">No active collections are currently available.</p>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php
require_once __DIR__ . '/../../includes/footer.php';
?>
