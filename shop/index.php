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

// Fetch paginated active products dynamically from MySQL (6 per page)
$per_page = 6;
$catalog_service = \Core\Application::getInstance()->make(\App\Services\CatalogService::class);
$catalog = $catalog_service->paginateProducts($_GET, $per_page);

$products = $catalog['products'];
$all_categories = $catalog['categories'];
$active_filters = $catalog['filters'];
$active_category = $active_filters['category'];
$search_query = (string) ($active_filters['search'] ?? '');
$active_sort = $active_filters['sort'];
$current_page_num = $catalog['current_page'];
$total_pages = $catalog['total_pages'];
$total_count = $catalog['total_count'];

$start_item = $total_count > 0 ? (($current_page_num - 1) * $per_page) + 1 : 0;
$end_item = $total_count > 0 ? min($total_count, $start_item + count($products) - 1) : 0;

$extra_query_params = [];
foreach ($_GET as $k => $v) {
    if (!in_array((string) $k, ['category', 'q', 's', 'sort', 'page'], true) && is_scalar($v) && (string) $v !== '') {
        $extra_query_params[(string) $k] = (string) $v;
    }
}

$build_shop_url = static function (array $overrides = []) use ($base_path, $active_category, $search_query, $active_sort, $extra_query_params): string {
    $params = $extra_query_params;
    $categoryVal = array_key_exists('category', $overrides) ? $overrides['category'] : $active_category;
    $searchVal = array_key_exists('q', $overrides) ? $overrides['q'] : $search_query;
    $sortVal = array_key_exists('sort', $overrides) ? $overrides['sort'] : $active_sort;
    $pageVal = $overrides['page'] ?? null;

    if ($categoryVal !== null && $categoryVal !== '') {
        $params['category'] = $categoryVal;
    }
    if ($searchVal !== null && $searchVal !== '') {
        $params['q'] = $searchVal;
    }
    if ($sortVal !== null && $sortVal !== '' && $sortVal !== 'newest') {
        $params['sort'] = $sortVal;
    }
    if ($pageVal !== null && (int) $pageVal > 1) {
        $params['page'] = (int) $pageVal;
    }

    $queryStr = http_build_query($params);
    return $base_path . 'shop/index.php' . ($queryStr !== '' ? '?' . $queryStr : '');
};
?>

<main id="main-content" class="site-main">
    <!-- Luxury Page Header -->
    <header class="about-page-header">
        <?php if ($search_query !== ''): ?>
            <h1 class="about-page-title">Search Results</h1>
            <p class="about-page-subtitle">Showing <?= $total_count ?> <?= $total_count === 1 ? 'creation' : 'creations' ?> matching &ldquo;<?= e($search_query) ?>&rdquo;</p>
        <?php else: ?>
            <h1 class="about-page-title">Fine Jewellery Gallery</h1>
            <p class="about-page-subtitle">Discover our complete collection of handcrafted necklaces, bracelets, and earrings designed for timeless elegance.</p>
        <?php endif; ?>
        
        <!-- Category Filter Pills -->
        <div class="site-category-pills">
            <a href="<?= e($build_shop_url(['category' => null, 'q' => null, 'page' => null])) ?>" class="<?= ($search_query === '' && empty($active_category)) ? 'active' : '' ?>">All Pieces</a>
            <?php foreach ($all_categories as $cat): ?>
                <a href="<?= e(category_url($cat->slug)) ?>" class="<?= $active_category === $cat->slug ? 'active' : '' ?>"><?= e($cat->name) ?></a>
            <?php endforeach; ?>
        </div>
    </header>

    <!-- Products Grid Container -->
    <div class="about-container" style="max-width: var(--site-max-width);">
        <?php if ($total_count > 0): ?>
            <div class="shop-toolbar">
                <div class="shop-results-summary">
                    Showing <strong><?= $start_item ?>&ndash;<?= $end_item ?></strong> of <strong><?= $total_count ?></strong> <?= $total_count === 1 ? 'creation' : 'creations' ?>
                    <?php if ($total_pages > 1): ?>
                        <span class="shop-page-indicator">&bull; Page <?= $current_page_num ?> of <?= $total_pages ?></span>
                    <?php endif; ?>
                </div>
                <form method="get" action="<?= $base_path ?>shop/index.php" class="shop-sort-form">
                    <?php if (!empty($active_category)): ?>
                        <input type="hidden" name="category" value="<?= esc_attr($active_category) ?>">
                    <?php endif; ?>
                    <?php if ($search_query !== ''): ?>
                        <input type="hidden" name="q" value="<?= esc_attr($search_query) ?>">
                    <?php endif; ?>
                    <?php foreach ($extra_query_params as $extraKey => $extraVal): ?>
                        <input type="hidden" name="<?= esc_attr($extraKey) ?>" value="<?= esc_attr($extraVal) ?>">
                    <?php endforeach; ?>
                    <label for="shop-sort-select" class="shop-sort-label">Sort by</label>
                    <select id="shop-sort-select" name="sort" class="shop-sort-select" onchange="this.form.submit()">
                        <option value="newest" <?= $active_sort === 'newest' ? 'selected' : '' ?>>Newest Arrivals</option>
                        <option value="featured" <?= $active_sort === 'featured' ? 'selected' : '' ?>>Featured Pieces</option>
                        <option value="price_asc" <?= $active_sort === 'price_asc' ? 'selected' : '' ?>>Price: Low to High</option>
                        <option value="price_desc" <?= $active_sort === 'price_desc' ? 'selected' : '' ?>>Price: High to Low</option>
                        <option value="name_asc" <?= $active_sort === 'name_asc' ? 'selected' : '' ?>>Name: A to Z</option>
                    </select>
                </form>
            </div>
        <?php endif; ?>

        <div class="home-products-grid shop-paginated-grid">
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

        <?php if ($total_count > 0 && $total_pages > 1): ?>
            <nav class="shop-pagination" aria-label="Product pagination">
                <?php if ($current_page_num > 1): ?>
                    <a href="<?= e($build_shop_url(['page' => $current_page_num - 1])) ?>" class="shop-page-btn shop-page-nav" rel="prev">
                        <span aria-hidden="true">&lsaquo;</span> Previous
                    </a>
                <?php else: ?>
                    <span class="shop-page-btn shop-page-nav is-disabled" aria-disabled="true">
                        <span aria-hidden="true">&lsaquo;</span> Previous
                    </span>
                <?php endif; ?>

                <div class="shop-page-numbers">
                    <?php
                    $pages_to_render = [];
                    if ($total_pages <= 7) {
                        $pages_to_render = range(1, $total_pages);
                    } else {
                        $pages_to_render[] = 1;
                        $window_start = max(2, $current_page_num - 1);
                        $window_end = min($total_pages - 1, $current_page_num + 1);
                        if ($current_page_num <= 3) {
                            $window_end = min($total_pages - 1, 4);
                        }
                        if ($current_page_num >= $total_pages - 2) {
                            $window_start = max(2, $total_pages - 3);
                        }
                        if ($window_start > 2) {
                            $pages_to_render[] = null;
                        }
                        for ($p = $window_start; $p <= $window_end; $p++) {
                            $pages_to_render[] = $p;
                        }
                        if ($window_end < $total_pages - 1) {
                            $pages_to_render[] = null;
                        }
                        $pages_to_render[] = $total_pages;
                    }
                    ?>
                    <?php foreach ($pages_to_render as $page_item): ?>
                        <?php if ($page_item === null): ?>
                            <span class="shop-page-ellipsis" aria-hidden="true">&hellip;</span>
                        <?php elseif ($page_item === $current_page_num): ?>
                            <span class="shop-page-btn is-active" aria-current="page"><?= $page_item ?></span>
                        <?php else: ?>
                            <a href="<?= e($build_shop_url(['page' => $page_item])) ?>" class="shop-page-btn" aria-label="Page <?= $page_item ?>"><?= $page_item ?></a>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>

                <?php if ($current_page_num < $total_pages): ?>
                    <a href="<?= e($build_shop_url(['page' => $current_page_num + 1])) ?>" class="shop-page-btn shop-page-nav" rel="next">
                        Next <span aria-hidden="true">&rsaquo;</span>
                    </a>
                <?php else: ?>
                    <span class="shop-page-btn shop-page-nav is-disabled" aria-disabled="true">
                        Next <span aria-hidden="true">&rsaquo;</span>
                    </span>
                <?php endif; ?>
            </nav>
        <?php endif; ?>
    </div>
</main>

<?php
require_once __DIR__ . '/../includes/footer.php';
?>
