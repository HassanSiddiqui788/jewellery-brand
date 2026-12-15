<?php
/**
 * Page: Curated Collections – JARWAYA JEWELS
 * Handcrafted Fine Jewellery & Modern Heirlooms
 */
require_once __DIR__ . '/../../includes/config.php';
$base_path = '../../';
$page_title = 'Curated Collections – JARWAYA JEWELS';
$current_page = 'collections';

require_once __DIR__ . '/../../includes/header.php';

// Dynamically fetch products per category from database
$necklaces = get_catalog_products('necklaces');
$bracelets = get_catalog_products('bracelets');
$earrings  = get_catalog_products('earrings');
?>

<main id="main-content" class="site-main">
    <header class="about-page-header">
        <h1 class="about-page-title">Curated Collections</h1>
        <p class="about-page-subtitle">Distinctive fine jewellery shaped with sculptural harmony, artisanal mastery, and radiant poise</p>
        <div class="site-category-pills">
            <a href="<?= $base_path ?>shop/index.php">All Pieces</a>
            <a href="#necklaces">Necklaces</a>
            <a href="#bracelets">Bracelets</a>
            <a href="#earrings">Earrings</a>
        </div>
    </header>

    <div class="about-container" style="max-width: var(--site-max-width);">
        <!-- 1. Necklaces Collection -->
        <section id="necklaces" class="home-featured-section" style="padding: 30px 0 70px;" aria-label="Necklaces Collection">
            <div class="home-section-header">
                <h2 class="home-section-heading">Necklaces</h2>
                <a href="<?= $base_path ?>shop/categories/necklaces/index.php" class="home-section-link">View Category &rarr;</a>
            </div>
            <div class="home-products-grid" style="grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));">
                <?php if (!empty($necklaces)): ?>
                    <?php foreach ($necklaces as $prod): ?>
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
        </section>

        <!-- 2. Bracelets Collection -->
        <section id="bracelets" class="home-featured-section" style="padding: 30px 0 70px;" aria-label="Bracelets Collection">
            <div class="home-section-header">
                <h2 class="home-section-heading">Bracelets</h2>
                <a href="<?= $base_path ?>shop/categories/bracelets/index.php" class="home-section-link">View Category &rarr;</a>
            </div>
            <div class="home-products-grid" style="grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));">
                <?php if (!empty($bracelets)): ?>
                    <?php foreach ($bracelets as $prod): ?>
                        <a href="<?= $base_path ?>shop/product/<?= esc_attr($prod->slug) ?>/index.php" class="home-product-card">
                            <div class="home-product-thumb">
                                <img src="<?= $base_path ?><?= esc_attr(get_product_demo_image($prod)) ?>" alt="<?= esc_attr($prod->name) ?>" loading="lazy">
                            </div>
                            <div class="home-product-info">
                                <h3 class="home-product-title"><?= e($prod->name) ?></h3>
                                <div class="home-product-price"><?= format_price($prod->effectivePrice()) ?></div>
                                <?= render_product_stars_html($prod->ratingAvg, $prod->reviewCount) ?>
                                <?php if (!empty($prod->description)): ?>
                                    <p style="font-size: 11.5px; line-height: 1.5; color: #69727D; margin: 6px 0 8px;"><?= nl2br(e($prod->description)) ?></p>
                                <?php endif; ?>
                                <div class="home-product-meta"><?= e($prod->categoryName ?? 'Bracelets') ?> &bull; handcrafted</div>
                            </div>
                        </a>
                    <?php endforeach; ?>
                <?php else: ?>
                    <a href="<?= $base_path ?>shop/product/miro-jewelry-golden-bracelet/index.php" class="home-product-card">
                        <div class="home-product-thumb">
                            <img src="<?= $base_path ?><?= esc_attr(get_product_demo_image(3, 'bracelets')) ?>" alt="Miro Jewelry Golden Bracelet" loading="lazy">
                        </div>
                        <div class="home-product-info">
                            <h3 class="home-product-title">Miro Jewelry Golden Bracelet</h3>
                            <div class="home-product-price">Rs. 18,500</div>
                            <div class="home-product-meta">bracelets &bull; handcrafted</div>
                        </div>
                    </a>
                    <a href="<?= $base_path ?>shop/product/blush-golden-bracelet/index.php" class="home-product-card">
                        <div class="home-product-thumb">
                            <img src="<?= $base_path ?><?= esc_attr(get_product_demo_image(4, 'bracelets')) ?>" alt="Blush Golden Bracelet" loading="lazy">
                        </div>
                        <div class="home-product-info">
                            <h3 class="home-product-title">Arquitectura Golden Bracelet</h3>
                            <div class="home-product-price">Rs. 21,000</div>
                            <div class="home-product-meta">bracelets &bull; handcrafted</div>
                        </div>
                    </a>
                <?php endif; ?>
            </div>
        </section>

        <!-- 3. Earrings Collection -->
        <section id="earrings" class="home-featured-section" style="padding: 30px 0 70px;" aria-label="Earrings Collection">
            <div class="home-section-header">
                <h2 class="home-section-heading">Earrings</h2>
                <a href="<?= $base_path ?>shop/categories/earrings/index.php" class="home-section-link">View Category &rarr;</a>
            </div>
            <div class="home-products-grid" style="grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));">
                <?php if (!empty($earrings)): ?>
                    <?php foreach ($earrings as $prod): ?>
                        <a href="<?= $base_path ?>shop/product/<?= esc_attr($prod->slug) ?>/index.php" class="home-product-card">
                            <div class="home-product-thumb">
                                <img src="<?= $base_path ?><?= esc_attr(get_product_demo_image($prod)) ?>" alt="<?= esc_attr($prod->name) ?>" loading="lazy">
                            </div>
                            <div class="home-product-info">
                                <h3 class="home-product-title"><?= e($prod->name) ?></h3>
                                <div class="home-product-price"><?= format_price($prod->effectivePrice()) ?></div>
                                <?= render_product_stars_html($prod->ratingAvg, $prod->reviewCount) ?>
                                <div class="home-product-meta"><?= e($prod->categoryName ?? 'Earrings') ?> &bull; handcrafted</div>
                            </div>
                        </a>
                    <?php endforeach; ?>
                <?php else: ?>
                    <a href="<?= $base_path ?>shop/product/curves-golden-earrings/index.php" class="home-product-card">
                        <div class="home-product-thumb">
                            <img src="<?= $base_path ?><?= esc_attr(get_product_demo_image(6, 'earrings')) ?>" alt="Curves Golden Earrings" loading="lazy">
                        </div>
                        <div class="home-product-info">
                            <h3 class="home-product-title">Curves Golden Earrings</h3>
                            <div class="home-product-price">Rs. 14,500</div>
                            <div class="home-product-meta">earrings &bull; handcrafted</div>
                        </div>
                    </a>
                    <a href="<?= $base_path ?>shop/product/portlligat-golden-earrings/index.php" class="home-product-card">
                        <div class="home-product-thumb">
                            <img src="<?= $base_path ?><?= esc_attr(get_product_demo_image(5, 'earrings')) ?>" alt="Portlligat Golden Earrings" loading="lazy">
                        </div>
                        <div class="home-product-info">
                            <h3 class="home-product-title">Portlligat Golden Earrings</h3>
                            <div class="home-product-price">Rs. 11,500</div>
                            <div class="home-product-meta">earrings &bull; handcrafted</div>
                        </div>
                    </a>
        <?php endif; ?>
            </div>
        </section>

        <!-- Dynamic Extra Categories Created via Admin Panel -->
        <?php
        $extra_categories = array_filter(get_catalog_categories(), static function ($c): bool {
            return !in_array(strtolower((string) $c->slug), ['necklaces', 'bracelets', 'earrings'], true);
        });
        foreach ($extra_categories as $extraCat):
            $extraProducts = get_catalog_products($extraCat->slug, 100);
            if (empty($extraProducts)) {
                continue;
            }
            $extraUrl = is_file(__DIR__ . '/../categories/' . $extraCat->slug . '/index.php')
                ? ($base_path . 'shop/categories/' . e($extraCat->slug) . '/index.php')
                : ($base_path . 'shop/categories/view.php?slug=' . urlencode($extraCat->slug));
        ?>
        <section id="<?= e($extraCat->slug) ?>" class="home-featured-section" style="padding: 30px 0 70px;" aria-label="<?= e($extraCat->name) ?> Collection">
            <div class="home-section-header">
                <h2 class="home-section-heading"><?= e($extraCat->name) ?></h2>
                <a href="<?= $extraUrl ?>" class="home-section-link">View Category &rarr;</a>
            </div>
            <div class="home-products-grid" style="grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));">
                <?php foreach ($extraProducts as $prod): ?>
                    <a href="<?= $base_path ?>shop/product/<?= esc_attr($prod->slug) ?>/index.php" class="home-product-card">
                        <div class="home-product-thumb">
                            <img src="<?= $base_path ?><?= esc_attr(get_product_demo_image($prod)) ?>" alt="<?= esc_attr($prod->name) ?>" loading="lazy">
                        </div>
                        <div class="home-product-info">
                            <h3 class="home-product-title"><?= e($prod->name) ?></h3>
                            <div class="home-product-price"><?= format_price($prod->effectivePrice()) ?></div>
                            <?= render_product_stars_html($prod->ratingAvg, $prod->reviewCount) ?>
                            <div class="home-product-meta"><?= e($prod->categoryName ?? $extraCat->name) ?> &bull; handcrafted</div>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        </section>
        <?php endforeach; ?>
    </div>
</main>

<?php
require_once __DIR__ . '/../../includes/footer.php';
?>
