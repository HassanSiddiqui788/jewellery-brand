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
 * Load centralized temporary demo product image mapping (never touches MySQL).
 *
 * @return array<string, mixed>
 */
if (!function_exists('get_demo_image_config')) {
    function get_demo_image_config(): array {
        static $cached = null;
        if (is_array($cached)) {
            return $cached;
        }
        $configFile = __DIR__ . '/../config/demo_product_images.php';
        if (is_file($configFile)) {
            $loaded = require $configFile;
            if (is_array($loaded)) {
                $cached = $loaded;
                return $cached;
            }
        }
        $cached = [
            'base_dir' => 'assets/images/demo-products/',
            'by_id' => [],
            'by_slug' => [],
            'gallery_by_slug' => [],
            'by_category' => [],
            'default' => 'western-layered-necklace.jpg',
        ];
        return $cached;
    }
}

/**
 * Resolve consistent demo product image path relative to site root.
 * Uses Product ID -> Product Slug -> Category Slug -> Default fallback.
 *
 * @param int|object|array|null $product Product model, row array, integer ID, or null
 * @param string|null $categorySlug Optional category slug override
 */
if (!function_exists('get_product_demo_image')) {
    function get_product_demo_image(int|object|array|null $product = null, ?string $categorySlug = null): string {
        $cfg = get_demo_image_config();
        $baseDir = rtrim((string) ($cfg['base_dir'] ?? 'assets/images/demo-products/'), '/') . '/';
        $byId = (array) ($cfg['by_id'] ?? []);
        $bySlug = (array) ($cfg['by_slug'] ?? []);
        $byCategory = (array) ($cfg['by_category'] ?? []);
        $defaultFile = (string) ($cfg['default'] ?? 'western-layered-necklace.jpg');

        $id = null;
        $slug = null;
        $cat = $categorySlug;
        $dbMainImage = null;

        if (is_int($product)) {
            $id = $product;
        } elseif (is_object($product)) {
            $id = isset($product->id) ? (int) $product->id : null;
            $slug = isset($product->slug) ? (string) $product->slug : null;
            $cat = $cat ?? (isset($product->categorySlug) ? (string) $product->categorySlug : (isset($product->categoryName) ? strtolower((string) $product->categoryName) : null));
            $dbMainImage = isset($product->mainImage) ? (string) $product->mainImage : null;
        } elseif (is_array($product)) {
            $id = isset($product['id']) ? (int) $product['id'] : null;
            $slug = isset($product['slug']) ? (string) $product['slug'] : (isset($product['product_slug']) ? (string) $product['product_slug'] : null);
            $cat = $cat ?? (isset($product['category_slug']) ? (string) $product['category_slug'] : null);
            $dbMainImage = isset($product['main_image']) ? (string) $product['main_image'] : null;
        }

        // Prefer actual uploaded/stored database image paths over demo fallbacks
        if ($dbMainImage !== null && $dbMainImage !== '') {
            $cleanDbPath = ltrim($dbMainImage, '/');
            if (strpos($cleanDbPath, 'assets/images/2020/') !== 0 && is_file(dirname(__DIR__) . '/' . $cleanDbPath)) {
                return $cleanDbPath;
            }
        }

        $filename = null;
        if ($id !== null && isset($byId[$id])) {
            $filename = (string) $byId[$id];
        } elseif ($slug !== null && $slug !== '' && isset($bySlug[strtolower($slug)])) {
            $filename = (string) $bySlug[strtolower($slug)];
        } elseif ($cat !== null && $cat !== '' && isset($byCategory[strtolower($cat)])) {
            $filename = (string) $byCategory[strtolower($cat)];
        }

        if ($filename !== null && $filename !== '') {
            $candidate = $baseDir . ltrim($filename, '/');
            if (is_file(dirname(__DIR__) . '/' . $candidate)) {
                return $candidate;
            }
        }

        $defaultCandidate = $baseDir . ltrim($defaultFile, '/');
        if (is_file(dirname(__DIR__) . '/' . $defaultCandidate)) {
            return $defaultCandidate;
        }

        return $dbMainImage ?: $defaultCandidate;
    }
}

/**
 * Resolve ordered demo/product gallery image paths for a product detail page.
 *
 * @return list<string>
 */
if (!function_exists('get_product_demo_gallery')) {
    function get_product_demo_gallery(string $slug, ?int $productId = null, ?string $categorySlug = null, int|object|array|null $product = null): array {
        $cfg = get_demo_image_config();
        $baseDir = rtrim((string) ($cfg['base_dir'] ?? 'assets/images/demo-products/'), '/') . '/';
        $galleries = (array) ($cfg['gallery_by_slug'] ?? []);
        $key = strtolower(trim($slug));

        $target = $product ?? ($productId ?? ['slug' => $slug, 'category_slug' => $categorySlug]);
        $primary = get_product_demo_image($target, $categorySlug);
        $resolved = [$primary];

        // 1. Load additional database-stored images from `product_images` if available
        $pid = $productId ?? (is_object($product) ? ($product->id ?? null) : null);
        if ($pid !== null && (int) $pid > 0) {
            try {
                $app = \Core\Application::getInstance();
                if ($app) {
                    $pdo = $app->make(\Core\Database\Connection::class)->pdo();
                    $stmt = $pdo->prepare('SELECT image_path FROM product_images WHERE product_id = :pid ORDER BY is_main DESC, sort_order ASC, id ASC');
                    $stmt->execute([':pid' => (int) $pid]);
                    $dbImages = $stmt->fetchAll(\PDO::FETCH_COLUMN);
                    foreach ($dbImages as $imgPath) {
                        $clean = ltrim((string) $imgPath, '/');
                        if ($clean !== '' && !in_array($clean, $resolved, true) && is_file(dirname(__DIR__) . '/' . $clean)) {
                            $resolved[] = $clean;
                        }
                    }
                }
            } catch (\Throwable $e) {
                // Fall back to config gallery cleanly
            }
        }

        // 2. Merge static demo gallery entries if configured
        if (isset($galleries[$key]) && is_array($galleries[$key])) {
            foreach ($galleries[$key] as $file) {
                $cleanFile = ltrim((string) $file, '/');
                $directPath = $cleanFile;
                $demoPath = $baseDir . $cleanFile;
                $chosen = is_file(dirname(__DIR__) . '/' . $directPath) ? $directPath : $demoPath;

                if (!in_array($chosen, $resolved, true) && is_file(dirname(__DIR__) . '/' . $chosen)) {
                    $resolved[] = $chosen;
                }
            }
        }

        return $resolved;
    }
}
