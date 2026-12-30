<?php
/**
 * Site Configuration & Global Helpers
 * Lorem Ipsum Store (Backward-Compatible Bridge to bootstrap/app.php)
 */

if (!defined('LOREM_APP')) {
    define('LOREM_APP', true);
}
if (!defined('BIJOUX_APP')) {
    define('BIJOUX_APP', true);
}
if (!defined('JARWAYA_APP')) {
    define('JARWAYA_APP', true);
}

// Initialize Core Application Container, Environment, Logging, and Session Infrastructure
require_once __DIR__ . '/../bootstrap/app.php';
$__legacyApp = app_bootstrap(PHP_SAPI !== 'cli');
if (PHP_SAPI !== 'cli' && !headers_sent()) {
    $__legacyApp->session()->start();
}

// Site Details (backed by .env / config/app.php with legacy defaults)
if (!defined('SITE_NAME')) {
    define('SITE_NAME', (string) $__legacyApp->config()->get('app.name', 'JARWAYA JEWELS'));
}
if (!defined('SITE_TAGLINE')) {
    define('SITE_TAGLINE', (string) $__legacyApp->config()->get('app.tagline', 'Exquisite Fine Jewellery & Modern Heirlooms'));
}
if (!defined('SITE_LOGO_PATH')) {
    define('SITE_LOGO_PATH', 'assets/icons/logo-luxury.png?v=5');
}
if (!defined('SITE_ANNOUNCEMENT')) {
    define('SITE_ANNOUNCEMENT', 'Complimentary Insured Delivery Across Pakistan &bull; Western &amp; Heritage Fine Jewellery');
}
if (!defined('SITE_PHONE')) {
    define('SITE_PHONE', '+92 318 0258106');
}
if (!defined('SITE_PHONE_HREF')) {
    define('SITE_PHONE_HREF', '+923180258106');
}
if (!defined('SITE_EMAIL')) {
    define('SITE_EMAIL', 'concierge@jarwayajewels.com');
}
if (!defined('SITE_ADDRESS')) {
    define('SITE_ADDRESS', 'Bismillah Tower, Gulistan-e-Jauhar, Block 10, Karachi, Pakistan.');
}
if (!defined('SITE_HOURS')) {
    define('SITE_HOURS', 'Mon&ndash;Fri: 10:00 AM &ndash; 7:00 PM<br>Saturday: 11:00 AM &ndash; 5:00 PM (PKT)');
}

/**
 * Dynamically resolve relative base_path to project root for any nested script.
 */
if (!function_exists('resolve_base_path')) {
    function resolve_base_path(?string $currentBase = null): string {
        if ($currentBase !== null && $currentBase !== '') {
            return $currentBase;
        }
        $scriptDir = dirname((string) ($_SERVER['SCRIPT_FILENAME'] ?? ''));
        $rootDir = realpath(dirname(__DIR__)) ?: dirname(__DIR__);
        $realScript = $scriptDir !== '' ? (realpath($scriptDir) ?: $scriptDir) : $rootDir;
        $rel = trim(str_replace($rootDir, '', $realScript), DIRECTORY_SEPARATOR);
        if ($rel === '' || $rel === $realScript) {
            return './';
        }
        $depth = count(explode(DIRECTORY_SEPARATOR, $rel));
        return str_repeat('../', $depth);
    }
}

/**
 * Returns a sanitized URL relative to current page base_path
 *
 * @param string $path
 * @param string|null $base
 * @return string
 */
function site_url($path = '', $base = null) {
    global $base_path;
    $b = $base !== null ? $base : ($base_path ?? './');
    $clean_path = ltrim($path, '/');
    return $b . $clean_path;
}

/**
 * Returns an asset path relative to current page base_path
 *
 * @param string $asset_path
 * @param string|null $base
 * @return string
 */
function asset_url($asset_path, $base = null) {
    return site_url('assets/' . ltrim($asset_path, '/'), $base);
}

/**
 * Returns clean escaped HTML
 *
 * @param string $string
 * @return string
 */
if (!function_exists('e')) {
    function e($string) {
        return htmlspecialchars((string) $string, ENT_QUOTES, 'UTF-8');
    }
}

// Global Database Connection (MySQLi backward-compatibility bridge)
if (file_exists(__DIR__ . '/../config/db.php')) {
    require_once __DIR__ . '/../config/db.php';
}

/**
 * Format currency amount for Pakistan (PKR)
 */
if (!function_exists('format_price')) {
    function format_price(float|int|string $amount, bool $showCents = false): string {
        $symbol = (string) (function_exists('config') ? config('app.currency_symbol', 'Rs.') : 'Rs.');
        $formatted = $showCents ? number_format((float) $amount, 2) : number_format((float) $amount);
        return trim($symbol) . ' ' . $formatted;
    }
}

/**
 * Fetch active products dynamically from MySQL database via CatalogService
 *
 * @param string|null $categorySlug
 * @param int $limit
 * @return list<\App\Models\Product>
 */
if (!function_exists('get_catalog_products')) {
    function get_catalog_products(?string $categorySlug = null, int $limit = 100, ?string $search = null, bool $featuredFirst = false): array {
        try {
            $app = \Core\Application::getInstance();
            if ($app) {
                /** @var \App\Services\CatalogService $service */
                $service = $app->make(\App\Services\CatalogService::class);
                $filters = ['limit' => $limit];
                if ($featuredFirst) {
                    $filters['sort'] = 'featured';
                }
                if ($categorySlug !== null && $categorySlug !== '') {
                    $filters['category'] = $categorySlug;
                }
                if ($search !== null && $search !== '') {
                    $filters['q'] = $search;
                }
                $result = $service->browseProducts($filters);
                return $result['products'] ?? [];
            }
        } catch (\Throwable $e) {
            if (function_exists('app_logger')) {
                app_logger()->warning('CatalogService product fetch failed', ['error' => $e->getMessage()]);
            }
        }
        return [];
    }
}

/**
 * Fetch Featured Creations (prioritizes Admin-marked Featured products, falls back to newest active pieces)
 *
 * @return list<\App\Models\Product>
 */
if (!function_exists('get_featured_products')) {
    function get_featured_products(int $limit = 4): array {
        return get_catalog_products(null, $limit, null, true);
    }
}

/**
 * Fetch approved customer reviews for a product
 *
 * @return list<array<string, mixed>>
 */
if (!function_exists('get_product_reviews')) {
    function get_product_reviews(int $productId, int $limit = 50): array {
        if ($productId <= 0) {
            return [];
        }
        try {
            $app = \Core\Application::getInstance();
            if ($app) {
                $pdo = $app->make(\Core\Database\Connection::class)->pdo();
                $stmt = $pdo->prepare(
                    "SELECT id, product_id, reviewer_name, rating, review_title, review_text, created_at
                     FROM product_reviews
                     WHERE product_id = :pid AND status = 'approved'
                     ORDER BY id DESC
                     LIMIT :lim"
                );
                $stmt->bindValue(':pid', $productId, \PDO::PARAM_INT);
                $stmt->bindValue(':lim', max(1, min(100, $limit)), \PDO::PARAM_INT);
                $stmt->execute();
                $rows = $stmt->fetchAll(\PDO::FETCH_ASSOC);
                return is_array($rows) ? $rows : [];
            }
        } catch (\Throwable $e) {
            // Gracefully return empty if table unavailable
        }
        return [];
    }
}

/**
 * Render subtle luxury stock availability pill for storefront cards and detail pages.
 */
if (!function_exists('render_stock_badge_html')) {
    function render_stock_badge_html(\App\Models\Product $product, bool $compact = false): string {
        $meta = $product->stockStatus();
        $cls = 'stock-status-pill ' . $meta['storefront_class'] . ($compact ? ' is-compact' : '');
        return '<div class="' . e($cls) . '" data-stock-code="' . e($meta['code']) . '">'
            . '<span class="stock-dot" aria-hidden="true"></span>'
            . '<span>' . e($meta['storefront_label']) . '</span>'
            . '</div>';
    }
}

/**
 * Render compact star rating HTML only when genuine approved reviews exist (or optionally show empty state on PDP)
 */
if (!function_exists('render_product_stars_html')) {
    function render_product_stars_html(float $avg, int $count, bool $showEmptyText = false): string {
        if ($count <= 0) {
            return $showEmptyText
                ? '<div class="product-rating-summary is-empty"><span class="rating-count-text">No customer reviews yet</span></div>'
                : '';
        }
        $rounded = (int) round(max(0.0, min(5.0, $avg)));
        $stars = '';
        for ($i = 1; $i <= 5; $i++) {
            $cls = ($i <= $rounded) ? 'fas fa-star' : 'far fa-star';
            $stars .= '<i class="' . $cls . '" aria-hidden="true"></i>';
        }
        $avgFmt = number_format($avg, 1);
        $lbl = $count === 1 ? '1 review' : $count . ' reviews';
        return '<div class="product-rating-summary" aria-label="Rated ' . e($avgFmt) . ' out of 5 based on ' . e($lbl) . '">'
            . '<span class="rating-stars">' . $stars . '</span>'
            . '<span class="rating-avg-num">' . e($avgFmt) . '</span>'
            . '<span class="rating-count-text">(' . e($lbl) . ')</span>'
            . '</div>';
    }
}

/**
 * Fetch active categories dynamically from MySQL database via CatalogService
 *
 * @return list<\App\Models\Category>
 */
if (!function_exists('get_catalog_categories')) {
    function get_catalog_categories(): array {
        try {
            $app = \Core\Application::getInstance();
            if ($app) {
                /** @var \App\Services\CatalogService $service */
                $service = $app->make(\App\Services\CatalogService::class);
                return $service->listCategories();
            }
        } catch (\Throwable $e) {
            if (function_exists('app_logger')) {
                app_logger()->warning('CatalogService category fetch failed', ['error' => $e->getMessage()]);
            }
        }
        return [];
    }
}

/**
 * Fetch a single product by slug from MySQL database
 */
if (!function_exists('get_catalog_product_by_slug')) {
    function get_catalog_product_by_slug(string $slug): ?\App\Models\Product {
        try {
            $app = \Core\Application::getInstance();
            if ($app) {
                /** @var \App\Services\CatalogService $service */
                $service = $app->make(\App\Services\CatalogService::class);
                return $service->getProductBySlug($slug);
            }
        } catch (\Throwable $e) {
            // Not found or error
        }
        return null;
    }
}

/**
 * Returns canonical URL for a product detail page (database-driven dynamic route)
 */
if (!function_exists('product_url')) {
    function product_url(string $slug, ?string $base = null): string {
        return site_url('shop/product/view.php?slug=' . rawurlencode(trim($slug)), $base);
    }
}

/**
 * Returns canonical URL for a category page
 */
if (!function_exists('category_url')) {
    function category_url(string $slug, ?string $base = null): string {
        $clean = trim($slug);
        if ($clean !== '' && is_file(dirname(__DIR__) . '/shop/categories/' . $clean . '/index.php')) {
            return site_url('shop/categories/' . rawurlencode($clean) . '/index.php', $base);
        }
        return site_url('shop/categories/view.php?slug=' . rawurlencode($clean), $base);
    }
}

/**
 * Resolve product main image path strictly from database record (`products.main_image`).
 *
 * @param object|array|null $product Product model or associative row
 */
if (!function_exists('get_product_main_image')) {
    function get_product_main_image(object|array|null $product = null): string {
        $dbMainImage = '';
        if (is_object($product)) {
            $dbMainImage = isset($product->mainImage) ? (string) $product->mainImage : '';
        } elseif (is_array($product)) {
            $dbMainImage = isset($product['main_image']) ? (string) $product['main_image'] : '';
        }

        $cleanDbPath = ltrim(trim($dbMainImage), '/');
        if (strpos($cleanDbPath, 'images/') === 0) {
            $cleanDbPath = 'assets/' . $cleanDbPath;
        }
        if ($cleanDbPath !== '' && is_file(dirname(__DIR__) . '/' . $cleanDbPath)) {
            return $cleanDbPath;
        }

        return 'assets/icons/logo.png?v=7';
    }
}

/**
 * Resolve ordered product gallery image paths strictly from MySQL (`product_images` + `products.main_image`).
 *
 * @return list<string>
 */
if (!function_exists('get_product_gallery')) {
    function get_product_gallery(?int $productId = null, object|array|null $product = null): array {
        $resolved = [];

        $pid = $productId ?? (is_object($product) ? (isset($product->id) ? (int) $product->id : null) : (is_array($product) && isset($product['id']) ? (int) $product['id'] : null));
        if ($pid !== null && $pid > 0) {
            try {
                $app = \Core\Application::getInstance();
                if ($app) {
                    $pdo = $app->make(\Core\Database\Connection::class)->pdo();
                    $stmt = $pdo->prepare('SELECT image_path FROM product_images WHERE product_id = :pid ORDER BY is_main DESC, sort_order ASC, id ASC');
                    $stmt->execute([':pid' => $pid]);
                    $dbImages = $stmt->fetchAll(\PDO::FETCH_COLUMN);
                    foreach ($dbImages as $imgPath) {
                        $clean = ltrim(trim((string) $imgPath), '/');
                        if (strpos($clean, 'images/') === 0) {
                            $clean = 'assets/' . $clean;
                        }
                        if ($clean !== '' && !in_array($clean, $resolved, true) && is_file(dirname(__DIR__) . '/' . $clean)) {
                            $resolved[] = $clean;
                        }
                    }
                }
            } catch (\Throwable $e) {
                if (function_exists('app_logger')) {
                    app_logger()->warning('Failed loading product_images', ['product_id' => $pid, 'error' => $e->getMessage()]);
                }
            }
        }

        $primary = get_product_main_image($product);
        if ($primary !== 'assets/icons/logo.png?v=7' && !in_array($primary, $resolved, true)) {
            array_unshift($resolved, $primary);
        }

        if (empty($resolved)) {
            $resolved[] = $primary;
        }

        return $resolved;
    }
}
