<?php
/**
 * Admin Endpoint: Stock Management, Availability Toggles & Inventory History
 * Protected by AdminAuthMiddleware + AdminAuthService CSRF verification.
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
    echo json_encode(['success' => false, 'message' => 'Invalid or expired security token. Please refresh the page.']);
    exit;
}

try {
    $pdo = admin_db_pdo();
} catch (\Throwable $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Database connection failed.']);
    exit;
}

$adminObj = $GLOBALS['__current_admin'] ?? AdminAuthService::admin();
$adminId = ($adminObj && isset($adminObj->id)) ? (int) $adminObj->id : null;
$actorName = ($adminObj && isset($adminObj->name) && trim((string) $adminObj->name) !== '')
    ? (string) $adminObj->name
    : 'Administrator';

$action = strtolower(trim((string) ($_POST['action'] ?? 'adjust')));
$productId = isset($_POST['id']) ? (int) $_POST['id'] : 0;

if ($productId <= 0) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'Invalid product ID.']);
    exit;
}

if ($action === 'toggle_availability') {
    $stmt = $pdo->prepare('SELECT is_available FROM products WHERE id = :id LIMIT 1');
    $stmt->execute([':id' => $productId]);
    $cur = $stmt->fetchColumn();
    if ($cur === false) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Product not found.']);
        exit;
    }

    $nextAvail = ((int) $cur === 1) ? false : true;
    $reason = trim((string) ($_POST['reason'] ?? ''));
    if ($reason === '') {
        $reason = $nextAvail ? 'Reactivated availability in Admin Inventory' : 'Marked unavailable in Admin Inventory';
    }

    $res = InventoryService::adjustProductInventory(
        $pdo,
        $productId,
        'availability',
        0,
        $reason,
        $adminId,
        $actorName,
        null,
        $nextAvail,
        null
    );
} else {
    $mode = strtolower(trim((string) ($_POST['mode'] ?? 'set')));
    if (!in_array($mode, ['increase', 'decrease', 'set', 'availability', 'settings'], true)) {
        $mode = 'set';
    }

    $amount = isset($_POST['amount']) ? max(0, (int) $_POST['amount']) : 0;
    $reason = trim((string) ($_POST['reason'] ?? ''));
    if ($reason === '') {
        $reason = match ($mode) {
            'increase' => 'Stock replenished (+' . $amount . ')',
            'decrease' => 'Manual stock reduction (-' . $amount . ')',
            'set'      => 'Exact stock count updated',
            default    => 'Inventory settings updated',
        };
    }

    $threshold = isset($_POST['low_stock_threshold']) && $_POST['low_stock_threshold'] !== ''
        ? max(0, (int) $_POST['low_stock_threshold'])
        : null;

    $isAvail = null;
    if (isset($_POST['is_available']) && $_POST['is_available'] !== '') {
        $val = strtolower(trim((string) $_POST['is_available']));
        $isAvail = in_array($val, ['1', 'true', 'yes', 'available'], true);
    }

    $sku = isset($_POST['sku']) && trim((string) $_POST['sku']) !== ''
        ? trim((string) $_POST['sku'])
        : null;

    $res = InventoryService::adjustProductInventory(
        $pdo,
        $productId,
        $mode,
        $amount,
        $reason,
        $adminId,
        $actorName,
        $threshold,
        $isAvail,
        $sku
    );
}

if (empty($res['success'])) {
    http_response_code(422);
    echo json_encode($res);
    exit;
}

// Compute fresh KPI summary counts
$summary = $pdo->query(
    'SELECT
        COUNT(*) AS total_skus,
        SUM(CASE WHEN is_available = 1 AND stock_quantity > low_stock_threshold THEN 1 ELSE 0 END) AS in_stock,
        SUM(CASE WHEN is_available = 1 AND stock_quantity > 0 AND stock_quantity <= low_stock_threshold THEN 1 ELSE 0 END) AS low_stock,
        SUM(CASE WHEN is_available = 1 AND stock_quantity = 0 THEN 1 ELSE 0 END) AS out_of_stock,
        SUM(CASE WHEN is_available = 0 THEN 1 ELSE 0 END) AS unavailable
     FROM products'
)->fetch(\PDO::FETCH_ASSOC) ?: [];

$res['summary'] = [
    'total_skus'   => (int) ($summary['total_skus'] ?? 0),
    'in_stock'     => (int) ($summary['in_stock'] ?? 0),
    'low_stock'    => (int) ($summary['low_stock'] ?? 0),
    'out_of_stock' => (int) ($summary['out_of_stock'] ?? 0),
    'unavailable'  => (int) ($summary['unavailable'] ?? 0),
];

echo json_encode($res, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
