<?php
/**
 * Admin Endpoint: Full Dynamic Product CRUD + Multi-Image Gallery Manager
 *
 * Protected by AdminAuthMiddleware + AdminAuthService CSRF verification.
 * Supports:
 * - action=save (create or update product + upload multiple images + keep/remove existing + choose Main thumbnail)
 * - action=delete (delete product cleanly; product_images & product_reviews cascade)
 * - action=toggle_featured (toggle is_featured flag on/off)
 * - action=toggle_status (toggle active/inactive visibility)
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/../app/Services/InventoryService.php';

use App\Services\AdminAuthService;
use App\Services\InventoryService;

header('Content-Type: application/json; charset=UTF-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed.']);
    exit;
}

$submittedToken = isset($_POST['_token']) ? (string) $_POST['_token'] : null;
if (!AdminAuthService::verifyCsrfToken($submittedToken)) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Invalid or expired security token. Please refresh the page and try again.']);
    exit;
}

try {
    $pdo = admin_db_pdo();
} catch (\Throwable $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Unable to connect to the database.']);
    exit;
}

$action = strtolower(trim((string) ($_POST['action'] ?? 'save')));

if ($action === 'delete') {
    $id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
    if ($id <= 0) {
        http_response_code(422);
        echo json_encode(['success' => false, 'message' => 'Invalid product ID.']);
        exit;
    }

    try {
        $slugQ = $pdo->prepare('SELECT product_slug FROM products WHERE id = :id LIMIT 1');
        $slugQ->execute([':id' => $id]);
        $delSlug = (string) ($slugQ->fetchColumn() ?: '');

        $stmt = $pdo->prepare('DELETE FROM products WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $id]);
        if ($stmt->rowCount() === 0) {
            http_response_code(404);
            echo json_encode(['success' => false, 'message' => 'Product not found.']);
            exit;
        }
        if ($delSlug !== '' && preg_match('/^[a-z0-9\-]+$/', $delSlug)) {
            $legacyDir = $projectRoot . '/shop/product/' . $delSlug;
            if (is_dir($legacyDir)) {
                @unlink($legacyDir . '/index.php');
                @rmdir($legacyDir);
            }
        }
        echo json_encode(['success' => true, 'id' => $id, 'message' => 'Product deleted successfully.']);
    } catch (\PDOException $e) {
        http_response_code(409);
        echo json_encode(['success' => false, 'message' => 'Cannot delete product because it is referenced by existing order records. Set Status to Inactive instead.']);
    }
    exit;
}

if ($action === 'update_stock') {
    $id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
    $stock = isset($_POST['stock']) ? max(0, (int) $_POST['stock']) : 0;
    $adminObj = $GLOBALS['__current_admin'] ?? AdminAuthService::admin();
    $adminId = ($adminObj && isset($adminObj->id)) ? (int) $adminObj->id : null;
    $actorName = ($adminObj && isset($adminObj->name) && trim((string) $adminObj->name) !== '') ? (string) $adminObj->name : 'Administrator';
    $res = InventoryService::adjustProductInventory($pdo, $id, 'set', $stock, 'Quick stock update', $adminId, $actorName);
    if (empty($res['success'])) {
        http_response_code(422);
    }
    echo json_encode($res);
    exit;
}

if ($action === 'toggle_featured') {
    $id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
    if ($id <= 0) {
        http_response_code(422);
        echo json_encode(['success' => false, 'message' => 'Invalid product ID.']);
        exit;
    }
    $cur = $pdo->prepare('SELECT is_featured FROM products WHERE id = :id LIMIT 1');
    $cur->execute([':id' => $id]);
    $val = $cur->fetchColumn();
    if ($val === false) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Product not found.']);
        exit;
    }
    $next = ((int) $val === 1) ? 0 : 1;
    $upd = $pdo->prepare('UPDATE products SET is_featured = :f WHERE id = :id');
    $upd->execute([':f' => $next, ':id' => $id]);
    echo json_encode(['success' => true, 'id' => $id, 'is_featured' => (bool) $next]);
    exit;
}

if ($action === 'toggle_status') {
    $id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
    if ($id <= 0) {
        http_response_code(422);
        echo json_encode(['success' => false, 'message' => 'Invalid product ID.']);
        exit;
    }
    $cur = $pdo->prepare('SELECT status FROM products WHERE id = :id LIMIT 1');
    $cur->execute([':id' => $id]);
    $val = $cur->fetchColumn();
    if ($val === false) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Product not found.']);
        exit;
    }
    $next = (strtolower((string) $val) === 'active') ? 'inactive' : 'active';
    $upd = $pdo->prepare('UPDATE products SET status = :s WHERE id = :id');
    $upd->execute([':s' => $next, ':id' => $id]);
    echo json_encode(['success' => true, 'id' => $id, 'status' => ucfirst($next)]);
    exit;
}

/**
 * Build a URL-safe product slug.
 */
function jarwaya_admin_slugify(string $text): string
{
    $slug = strtolower(trim($text));
    $slug = preg_replace('/[^a-z0-9]+/', '-', $slug) ?? '';
    $slug = trim($slug, '-');
    return $slug !== '' ? substr($slug, 0, 140) : 'jewellery-piece';
}

/**
 * Validate and store an uploaded jewellery image (JPG, JPEG, PNG, WebP),
 * preserving RGBA alpha transparency for PNG files.
 *
 * @return array{ok:bool, path?:string, error?:string}
 */
function jarwaya_store_uploaded_product_image(array $file, string $slug, string $projectRoot): array
{
    $errCode = (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE);
    if ($errCode !== UPLOAD_ERR_OK) {
        return ['ok' => false, 'error' => 'Image upload failed (error code ' . $errCode . ').'];
    }

    $tmpPath = (string) ($file['tmp_name'] ?? '');
    $size = (int) ($file['size'] ?? 0);
    if ($tmpPath === '' || (!is_uploaded_file($tmpPath) && !is_file($tmpPath))) {
        return ['ok' => false, 'error' => 'Invalid uploaded image file.'];
    }
    if ($size <= 0 || $size > 8 * 1024 * 1024) {
        return ['ok' => false, 'error' => 'Each image must be between 1 byte and 8 MB.'];
    }

    $finfo = function_exists('finfo_open') ? finfo_open(FILEINFO_MIME_TYPE) : false;
    $mime = $finfo ? (string) finfo_file($finfo, $tmpPath) : '';
    if ($finfo) {
        finfo_close($finfo);
    }

    $imgInfo = @getimagesize($tmpPath);
    $imgType = $imgInfo ? (int) ($imgInfo[2] ?? 0) : 0;

    $allowedMap = [
        'image/jpeg' => ['type' => IMAGETYPE_JPEG, 'ext' => 'jpg'],
        'image/jpg'  => ['type' => IMAGETYPE_JPEG, 'ext' => 'jpg'],
        'image/png'  => ['type' => IMAGETYPE_PNG,  'ext' => 'png'],
        'image/webp' => ['type' => IMAGETYPE_WEBP, 'ext' => 'webp'],
    ];

    if (!isset($allowedMap[$mime]) || $imgType !== $allowedMap[$mime]['type']) {
        return ['ok' => false, 'error' => 'Only valid JPG, PNG, or WebP product images are allowed.'];
    }

    $ext = $allowedMap[$mime]['ext'];
    $relDir = 'assets/images/uploads/products';
    $absDir = rtrim($projectRoot, '/') . '/' . $relDir;
    if (!is_dir($absDir) && !@mkdir($absDir, 0755, true)) {
        return ['ok' => false, 'error' => 'Failed to create product upload directory.'];
    }

    try {
        $suffix = bin2hex(random_bytes(5));
    } catch (\Throwable $e) {
        $suffix = uniqid();
    }

    $filename = $slug . '-' . $suffix . '.' . $ext;
    $absDest = $absDir . '/' . $filename;

    // For PNG uploads, preserve RGBA alpha channel cleanly when GD is present
    if ($ext === 'png' && extension_loaded('gd')) {
        $src = @imagecreatefrompng($tmpPath);
        if (!$src) {
            return ['ok' => false, 'error' => 'Uploaded PNG could not be decoded.'];
        }
        if (function_exists('imageistruecolor') && !imageistruecolor($src) && function_exists('imagepalettetotruecolor')) {
            imagepalettetotruecolor($src);
        }
        $w = imagesx($src);
        $h = imagesy($src);
        if ($w > 1600 || $h > 1600) {
            $scale = min(1600 / $w, 1600 / $h);
            $tw = max(1, (int) round($w * $scale));
            $th = max(1, (int) round($h * $scale));
            $dst = imagecreatetruecolor($tw, $th);
            imagealphablending($dst, false);
            imagesavealpha($dst, true);
            $transparent = imagecolorallocatealpha($dst, 0, 0, 0, 127);
            imagefilledrectangle($dst, 0, 0, $tw, $th, $transparent);
            imagecopyresampled($dst, $src, 0, 0, 0, 0, $tw, $th, $w, $h);
            imagedestroy($src);
            $outImg = $dst;
        } else {
            imagealphablending($src, false);
            imagesavealpha($src, true);
            $outImg = $src;
        }
        $ok = imagepng($outImg, $absDest, 6);
        imagedestroy($outImg);
        if (!$ok) {
            return ['ok' => false, 'error' => 'Could not save uploaded PNG image.'];
        }
    } else {
        if (!@move_uploaded_file($tmpPath, $absDest) && !@copy($tmpPath, $absDest)) {
            return ['ok' => false, 'error' => 'Could not store uploaded image file.'];
        }
    }

    return ['ok' => true, 'path' => $relDir . '/' . $filename];
}

/**
 * Ensure a Product Detail Page wrapper exists at shop/product/<slug>/index.php
 */
function jarwaya_ensure_pdp_route(string $slug, string $name, string $catName, string $catSlug, float $price, string $desc, string $projectRoot): void
{
    if (!preg_match('/^[a-z0-9\-]+$/', $slug)) {
        return;
    }
    $dir = rtrim($projectRoot, '/') . '/shop/product/' . $slug;
    $file = $dir . '/index.php';
    if (is_file($file)) {
        return;
    }
    if (!is_dir($dir) && !@mkdir($dir, 0755, true)) {
        return;
    }

    $safeName = str_replace("'", "\\'", $name);
    $safeSlug = str_replace("'", "\\'", $slug);
    $safeCatName = str_replace("'", "\\'", $catName);
    $safeCatSlug = str_replace("'", "\\'", $catSlug);
    $safeDesc = str_replace("'", "\\'", $desc);

    $php = <<<PHP
<?php
/**
 * Page: {$safeName} – JARWAYA JEWELS
 */
require_once __DIR__ . '/../../../includes/config.php';
\$base_path = '../../../';
\$fallback_slug = '{$safeSlug}';
\$fallback_name = '{$safeName}';
\$fallback_category_name = '{$safeCatName}';
\$fallback_category_slug = '{$safeCatSlug}';
\$fallback_price = {$price};
\$fallback_description = '{$safeDesc}';
\$db_product = get_catalog_product_by_slug(\$fallback_slug);
\$page_title = (\$db_product ? \$db_product->name : \$fallback_name) . ' – JARWAYA JEWELS';
\$body_class = 'wp-singular product-template-default single single-product wp-custom-logo wp-embed-responsive wp-theme-bijoux theme-bijoux woocommerce woocommerce-page woocommerce-no-js full header-layout-logo-menu no-page-header no-middle-header responsive-layout has-post-thumbnail single-post-one-column elementor-active elementor-pro-active vamtam-wc-cart-empty wc-product-gallery-zoom-active wc-product-gallery-slider-active layout-full elementor-default elementor-template-full-width elementor-kit-4 elementor-page-5024';
\$current_page = 'collections';
\$page_css = 'post-5024.css';
require_once __DIR__ . '/../../../includes/header.php';
include __DIR__ . '/../../../includes/components/product-detail-elementor.php';
include __DIR__ . '/../../../includes/footer.php';
PHP;

    @file_put_contents($file, $php);
}

$editId = isset($_POST['id']) && $_POST['id'] !== '' ? (int) $_POST['id'] : 0;
$name = trim((string) ($_POST['name'] ?? ''));
$categoryInput = trim((string) ($_POST['category'] ?? ''));
$priceRaw = $_POST['price'] ?? '';
$discountRaw = trim((string) ($_POST['discount_price'] ?? ''));
$stockRaw = $_POST['stock'] ?? '0';
$thresholdRaw = $_POST['low_stock_threshold'] ?? '5';
$skuInput = trim((string) ($_POST['sku'] ?? ''));
$isAvailable = !isset($_POST['is_available']) || in_array(strtolower(trim((string) $_POST['is_available'])), ['1', 'true', 'yes', 'available'], true) ? 1 : 0;
$statusRaw = strtolower(trim((string) ($_POST['status'] ?? 'active')));
$isFeatured = ((string) ($_POST['is_featured'] ?? '0') === '1' || strtolower((string) ($_POST['is_featured'] ?? '')) === 'yes') ? 1 : 0;
$description = trim((string) ($_POST['description'] ?? ''));

if ($name === '' || mb_strlen($name) > 200) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'Please enter a valid Product Name (up to 200 characters).']);
    exit;
}

if (!is_numeric($priceRaw) || (float) $priceRaw <= 0) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'Please enter a valid Price in PKR (greater than 0).']);
    exit;
}
$price = round((float) $priceRaw, 2);

$discountPrice = null;
if ($discountRaw !== '') {
    if (!is_numeric($discountRaw) || (float) $discountRaw <= 0 || (float) $discountRaw >= $price) {
        http_response_code(422);
        echo json_encode(['success' => false, 'message' => 'Discount Price must be greater than 0 and lower than Regular Price.']);
        exit;
    }
    $discountPrice = round((float) $discountRaw, 2);
}

$stock = max(0, (int) $stockRaw);
$lowThreshold = max(0, (int) $thresholdRaw);
$status = ($statusRaw === 'inactive') ? 'inactive' : 'active';

// Resolve Category ID by ID, Name, or Slug
$catStmt = $pdo->prepare(
    'SELECT id, category_name AS name, category_slug AS slug
     FROM categories
     WHERE id = :cid OR LOWER(category_name) = LOWER(:c1) OR LOWER(category_slug) = LOWER(:c2)
     LIMIT 1'
);
$catStmt->execute([
    ':cid' => ctype_digit($categoryInput) ? (int) $categoryInput : 0,
    ':c1'  => $categoryInput,
    ':c2'  => $categoryInput,
]);
$catRow = $catStmt->fetch(\PDO::FETCH_ASSOC);
if (!$catRow) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'Please select a valid category.']);
    exit;
}
$categoryId = (int) $catRow['id'];
$categoryName = (string) $catRow['name'];
$categorySlug = (string) $catRow['slug'];

$existingRow = null;
if ($editId > 0) {
    $curStmt = $pdo->prepare('SELECT id, product_slug, main_image, stock_quantity, sku, is_available FROM products WHERE id = :id LIMIT 1');
    $curStmt->execute([':id' => $editId]);
    $existingRow = $curStmt->fetch(\PDO::FETCH_ASSOC);
    if (!$existingRow) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Product record not found.']);
        exit;
    }
}

$baseSlug = $existingRow ? (string) $existingRow['product_slug'] : jarwaya_admin_slugify($name);
$slug = $baseSlug;
if (!$existingRow) {
    $counter = 2;
    $checkSlug = $pdo->prepare('SELECT COUNT(*) FROM products WHERE product_slug = :s');
    while (true) {
        $checkSlug->execute([':s' => $slug]);
        if ((int) $checkSlug->fetchColumn() === 0) {
            break;
        }
        $slug = $baseSlug . '-' . $counter;
        $counter++;
    }
}

$projectRoot = dirname(__DIR__);

// 1. Collect kept existing images (sanitized relative paths inside assets/)
$keptImages = [];
if (isset($_POST['existing_images']) && is_array($_POST['existing_images'])) {
    foreach ($_POST['existing_images'] as $exPath) {
        $clean = ltrim(str_replace(['../', '..\\'], '', trim((string) $exPath)), '/');
        if ($clean !== '' && strpos($clean, 'assets/') === 0 && is_file($projectRoot . '/' . $clean) && !in_array($clean, $keptImages, true)) {
            $keptImages[] = $clean;
        }
    }
}

// 2. Process newly uploaded image files ($_FILES['images'])
$uploadedImages = [];
if (!empty($_FILES['images']) && is_array($_FILES['images']['name'] ?? null)) {
    foreach ($_FILES['images']['name'] as $idx => $fname) {
        if ($fname === '' || (int) ($_FILES['images']['error'][$idx] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            continue;
        }
        $singleFile = [
            'name'     => $fname,
            'type'     => $_FILES['images']['type'][$idx] ?? '',
            'tmp_name' => $_FILES['images']['tmp_name'][$idx] ?? '',
            'error'    => $_FILES['images']['error'][$idx] ?? UPLOAD_ERR_NO_FILE,
            'size'     => $_FILES['images']['size'][$idx] ?? 0,
        ];
        $res = jarwaya_store_uploaded_product_image($singleFile, $slug, $projectRoot);
        if (!$res['ok']) {
            http_response_code(422);
            echo json_encode(['success' => false, 'message' => $res['error'] ?? 'Invalid image upload.']);
            exit;
        }
        $uploadedImages[] = (string) $res['path'];
    }
}

// Combine all final gallery paths
$allFinalImages = array_values(array_unique(array_merge($keptImages, $uploadedImages)));
if (empty($allFinalImages) && $existingRow && !empty($existingRow['main_image'])) {
    $fallbackMain = ltrim((string) $existingRow['main_image'], '/');
    if (is_file($projectRoot . '/' . $fallbackMain)) {
        $allFinalImages[] = $fallbackMain;
    }
}

if (empty($allFinalImages)) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'Please upload at least one product image (JPG, PNG, or WebP).']);
    exit;
}

// Determine which image is selected as the Main thumbnail
$mainChoice = trim((string) ($_POST['main_choice'] ?? ''));
$mainImage = $allFinalImages[0];
if (strpos($mainChoice, 'existing:') === 0) {
    $chosen = ltrim(str_replace(['../', '..\\'], '', substr($mainChoice, 9)), '/');
    if (in_array($chosen, $allFinalImages, true)) {
        $mainImage = $chosen;
    }
} elseif (strpos($mainChoice, 'new:') === 0) {
    $newIdx = (int) substr($mainChoice, 4);
    if (isset($uploadedImages[$newIdx])) {
        $mainImage = $uploadedImages[$newIdx];
    }
}

// Ensure Main image sits first in ordered gallery list
$orderedGallery = [$mainImage];
foreach ($allFinalImages as $p) {
    if ($p !== $mainImage) {
        $orderedGallery[] = $p;
    }
}

$pdo->beginTransaction();
try {
    $adminObj = $GLOBALS['__current_admin'] ?? AdminAuthService::admin();
    $adminId = ($adminObj && isset($adminObj->id)) ? (int) $adminObj->id : null;
    $actorName = ($adminObj && isset($adminObj->name) && trim((string) $adminObj->name) !== '') ? (string) $adminObj->name : 'Administrator';

    if ($existingRow) {
        $prevStock = max(0, (int) ($existingRow['stock_quantity'] ?? 0));
        $prevAvail = (int) ($existingRow['is_available'] ?? 1);
        $finalSku = $skuInput !== '' ? mb_substr($skuInput, 0, 64) : ((string) ($existingRow['sku'] ?: ('JW-' . $editId)));

        $upd = $pdo->prepare(
            'UPDATE products
             SET category_id = :cat_id,
                 product_name = :name,
                 sku = :sku,
                 description = :description,
                 price = :price,
                 discount_price = :discount_price,
                 main_image = :main_image,
                 stock_quantity = :stock,
                 low_stock_threshold = :threshold,
                 status = :status,
                 is_available = :is_available,
                 is_featured = :is_featured,
                 updated_stock_at = CASE WHEN stock_quantity != :stock_chk OR is_available != :avail_chk THEN NOW() ELSE updated_stock_at END
             WHERE id = :id'
        );
        $upd->execute([
            ':cat_id'         => $categoryId,
            ':name'           => $name,
            ':sku'            => $finalSku,
            ':description'    => $description,
            ':price'          => $price,
            ':discount_price' => $discountPrice,
            ':main_image'     => $mainImage,
            ':stock'          => $stock,
            ':threshold'      => $lowThreshold,
            ':status'         => $status,
            ':is_available'   => $isAvailable,
            ':is_featured'    => $isFeatured,
            ':stock_chk'      => $stock,
            ':avail_chk'      => $isAvailable,
            ':id'             => $editId,
        ]);
        $savedId = $editId;

        if ($prevStock !== $stock || $prevAvail !== $isAvailable) {
            $chg = $stock - $prevStock;
            $movReason = $prevStock !== $stock
                ? 'Stock updated via Product Editor'
                : ($isAvailable === 1 ? 'Reactivated availability via Product Editor' : 'Marked unavailable via Product Editor');
            $insMov = $pdo->prepare(
                'INSERT INTO inventory_movements (product_id, product_name, sku, previous_stock, new_stock, quantity_changed, movement_type, reason, actor_name, admin_id)
                 VALUES (:pid, :pname, :sku, :prev, :newq, :chg, :mtype, :reason, :actor, :aid)'
            );
            $insMov->execute([
                ':pid'    => $savedId,
                ':pname'  => $name,
                ':sku'    => $finalSku,
                ':prev'   => $prevStock,
                ':newq'   => $stock,
                ':chg'    => $chg,
                ':mtype'  => 'manual',
                ':reason' => $movReason,
                ':actor'  => $actorName,
                ':aid'    => $adminId,
            ]);
        }
    } else {
        $ins = $pdo->prepare(
            "INSERT INTO products (category_id, product_name, product_slug, sku, description, price, discount_price, currency_code, main_image, stock_quantity, low_stock_threshold, status, is_available, is_featured, updated_stock_at)
             VALUES (:cat_id, :name, :slug, :sku, :description, :price, :discount_price, 'PKR', :main_image, :stock, :threshold, :status, :is_available, :is_featured, NOW())"
        );
        $ins->execute([
            ':cat_id'         => $categoryId,
            ':name'           => $name,
            ':slug'           => $slug,
            ':sku'            => $skuInput !== '' ? mb_substr($skuInput, 0, 64) : null,
            ':description'    => $description,
            ':price'          => $price,
            ':discount_price' => $discountPrice,
            ':main_image'     => $mainImage,
            ':stock'          => $stock,
            ':threshold'      => $lowThreshold,
            ':status'         => $status,
            ':is_available'   => $isAvailable,
            ':is_featured'    => $isFeatured,
        ]);
        $savedId = (int) $pdo->lastInsertId();
        $finalSku = $skuInput !== '' ? mb_substr($skuInput, 0, 64) : ('JW-' . $savedId);
        if ($skuInput === '') {
            $pdo->prepare('UPDATE products SET sku = :sku WHERE id = :id')->execute([':sku' => $finalSku, ':id' => $savedId]);
        }

        $insMov = $pdo->prepare(
            'INSERT INTO inventory_movements (product_id, product_name, sku, previous_stock, new_stock, quantity_changed, movement_type, reason, actor_name, admin_id)
             VALUES (:pid, :pname, :sku, 0, :newq, :chg, :mtype, :reason, :actor, :aid)'
        );
        $insMov->execute([
            ':pid'    => $savedId,
            ':pname'  => $name,
            ':sku'    => $finalSku,
            ':newq'   => $stock,
            ':chg'    => $stock,
            ':mtype'  => 'initial',
            ':reason' => 'Initial stock on product creation',
            ':actor'  => $actorName,
            ':aid'    => $adminId,
        ]);
    }

    // Sync `product_images` gallery rows cleanly
    $delImgs = $pdo->prepare('DELETE FROM product_images WHERE product_id = :pid');
    $delImgs->execute([':pid' => $savedId]);

    $insImg = $pdo->prepare('INSERT INTO product_images (product_id, image_path, is_main, sort_order) VALUES (:pid, :path, :is_main, :ord)');
    foreach ($orderedGallery as $ord => $imgPath) {
        $insImg->execute([
            ':pid'     => $savedId,
            ':path'    => $imgPath,
            ':is_main' => ($imgPath === $mainImage ? 1 : 0),
            ':ord'     => $ord,
        ]);
    }

    $pdo->commit();
} catch (\Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Failed to save product in database.']);
    exit;
}

// Dynamic storefront route shop/product/view.php?slug=<slug> resolves directly from database without manual folders

// Fetch review summary for table refresh consistency
$revSum = $pdo->prepare("SELECT COALESCE(ROUND(AVG(rating), 1), 0) AS avg_rating, COUNT(*) AS total_count FROM product_reviews WHERE product_id = :pid AND status = 'approved'");
$revSum->execute([':pid' => $savedId]);
$revRow = $revSum->fetch(\PDO::FETCH_ASSOC) ?: ['avg_rating' => 0, 'total_count' => 0];

$stockMeta = InventoryService::resolveStatus($stock, $lowThreshold, $isAvailable === 1);

echo json_encode([
    'success' => true,
    'message' => $existingRow ? "\"{$name}\" updated successfully." : "\"{$name}\" created and published to catalog.",
    'product' => [
        'id'                  => $savedId,
        'sku'                 => $finalSku,
        'slug'                => $slug,
        'name'                => $name,
        'description'         => $description,
        'category'            => $categoryName,
        'category_id'         => $categoryId,
        'price'               => $price,
        'discount_price'      => $discountPrice,
        'stock'               => $stock,
        'low_stock_threshold' => $lowThreshold,
        'is_available'        => $isAvailable === 1,
        'stock_status'        => $stockMeta,
        'status'              => ucfirst($status),
        'is_featured'         => (bool) $isFeatured,
        'rating_avg'          => round((float) $revRow['avg_rating'], 1),
        'review_count'        => (int) $revRow['total_count'],
        'images'              => $orderedGallery,
        'url'                 => '../shop/product/view.php?slug=' . rawurlencode($slug),
    ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
