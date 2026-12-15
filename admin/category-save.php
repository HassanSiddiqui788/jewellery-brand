<?php
/**
 * Admin Endpoint: Real Category CRUD & Cover Image Upload
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/config.php';

use App\Services\AdminAuthService;

header('Content-Type: application/json; charset=UTF-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed.']);
    exit;
}

if (!AdminAuthService::verifyCsrfToken($_POST['_token'] ?? null)) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Invalid or expired security token.']);
    exit;
}

try {
    $pdo = admin_db_pdo();
} catch (\Throwable $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Database connection unavailable.']);
    exit;
}

$action = strtolower(trim((string) ($_POST['action'] ?? 'save')));

if ($action === 'delete') {
    $id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
    if ($id <= 0) {
        http_response_code(422);
        echo json_encode(['success' => false, 'message' => 'Invalid category ID.']);
        exit;
    }

    $cntStmt = $pdo->prepare('SELECT COUNT(*) FROM products WHERE category_id = :cid');
    $cntStmt->execute([':cid' => $id]);
    if ((int) $cntStmt->fetchColumn() > 0) {
        http_response_code(409);
        echo json_encode(['success' => false, 'message' => 'Cannot delete a category that still contains products. Move or remove its products first.']);
        exit;
    }

    $del = $pdo->prepare('DELETE FROM categories WHERE id = :id LIMIT 1');
    $del->execute([':id' => $id]);
    echo json_encode(['success' => true, 'id' => $id, 'message' => 'Category deleted successfully.']);
    exit;
}

$editId = isset($_POST['id']) && $_POST['id'] !== '' ? (int) $_POST['id'] : 0;
$name = trim((string) ($_POST['name'] ?? ''));
$desc = trim((string) ($_POST['description'] ?? ''));
$status = strtolower(trim((string) ($_POST['status'] ?? 'active'))) === 'inactive' ? 'inactive' : 'active';

if ($name === '' || mb_strlen($name) > 120) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'Category Name is required (up to 120 characters).']);
    exit;
}

$baseSlug = strtolower(trim($name));
$baseSlug = preg_replace('/[^a-z0-9]+/', '-', $baseSlug) ?? '';
$baseSlug = trim($baseSlug, '-') ?: 'category';

$existing = null;
if ($editId > 0) {
    $cur = $pdo->prepare('SELECT id, category_slug, category_image FROM categories WHERE id = :id LIMIT 1');
    $cur->execute([':id' => $editId]);
    $existing = $cur->fetch(\PDO::FETCH_ASSOC);
    if (!$existing) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Category not found.']);
        exit;
    }
}

$slug = $existing ? (string) $existing['category_slug'] : $baseSlug;
if (!$existing) {
    $c = 2;
    $chk = $pdo->prepare('SELECT COUNT(*) FROM categories WHERE category_slug = :s');
    while (true) {
        $chk->execute([':s' => $slug]);
        if ((int) $chk->fetchColumn() === 0) break;
        $slug = $baseSlug . '-' . $c;
        $c++;
    }
}

$projectRoot = dirname(__DIR__);
$catImage = $existing ? (string) ($existing['category_image'] ?? '') : '';

if (!empty($_FILES['image']) && (int) ($_FILES['image']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) {
    $tmp = (string) $_FILES['image']['tmp_name'];
    $size = (int) $_FILES['image']['size'];
    $finfo = function_exists('finfo_open') ? finfo_open(FILEINFO_MIME_TYPE) : false;
    $mime = $finfo ? (string) finfo_file($finfo, $tmp) : '';
    if ($finfo) finfo_close($finfo);
    $info = @getimagesize($tmp);
    $extMap = ['image/jpeg' => 'jpg', 'image/jpg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    if ($size <= 0 || $size > 8 * 1024 * 1024 || !isset($extMap[$mime]) || !$info) {
        http_response_code(422);
        echo json_encode(['success' => false, 'message' => 'Category cover must be a valid JPG, PNG, or WebP image (max 8 MB).']);
        exit;
    }
    $relDir = 'assets/images/uploads/categories';
    $absDir = $projectRoot . '/' . $relDir;
    if (!is_dir($absDir)) {
        @mkdir($absDir, 0755, true);
    }
    $fn = $slug . '-' . bin2hex(random_bytes(4)) . '.' . $extMap[$mime];
    if (@move_uploaded_file($tmp, $absDir . '/' . $fn) || @copy($tmp, $absDir . '/' . $fn)) {
        $catImage = $relDir . '/' . $fn;
    }
}

if ($catImage === '') {
    $catImage = 'assets/images/demo-products/western-layered-necklace.jpg';
}

if ($existing) {
    $upd = $pdo->prepare('UPDATE categories SET category_name = :n, description = :d, category_image = :img, status = :s WHERE id = :id');
    $upd->execute([':n' => $name, ':d' => $desc, ':img' => $catImage, ':s' => $status, ':id' => $editId]);
    $savedId = $editId;
} else {
    $ins = $pdo->prepare('INSERT INTO categories (category_name, category_slug, category_image, description, status) VALUES (:n, :slug, :img, :d, :s)');
    $ins->execute([':n' => $name, ':slug' => $slug, ':img' => $catImage, ':d' => $desc, ':s' => $status]);
    $savedId = (int) $pdo->lastInsertId();
}

// Ensure storefront category directory wrapper exists for new categories (e.g., Studs)
if (preg_match('/^[a-z0-9\-]+$/', $slug)) {
    $catDir = $projectRoot . '/shop/categories/' . $slug;
    $catFile = $catDir . '/index.php';
    if (!is_file($catFile)) {
        if (!is_dir($catDir)) @mkdir($catDir, 0755, true);
        $safeSlug = str_replace("'", "\\'", $slug);
        @file_put_contents($catFile, "<?php\n\$_GET['slug'] = '{$safeSlug}';\nrequire __DIR__ . '/../view.php';\n");
    }
}

$cnt = $pdo->prepare('SELECT COUNT(*) FROM products WHERE category_id = :cid');
$cnt->execute([':cid' => $savedId]);
$prodCount = (int) $cnt->fetchColumn();

echo json_encode([
    'success' => true,
    'message' => $existing ? "Category \"{$name}\" updated." : "Category \"{$name}\" created.",
    'category' => [
        'id'          => $savedId,
        'name'        => $name,
        'slug'        => $slug,
        'description' => $desc,
        'image'       => $catImage,
        'status'      => ucfirst($status),
        'count'       => $prodCount,
    ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
