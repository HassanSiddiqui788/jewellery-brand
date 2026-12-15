<?php
/**
 * Admin Endpoint: Order Status & Payment Management (with Automatic Stock Restoration)
 * Protected by AdminAuthMiddleware + AdminAuthService CSRF verification.
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/../app/Services/OrderService.php';
require_once __DIR__ . '/../app/Services/InventoryService.php';

use App\Services\AdminAuthService;
use App\Services\OrderService;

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
    echo json_encode(['success' => false, 'message' => 'Database connection unavailable.']);
    exit;
}

$adminObj = $GLOBALS['__current_admin'] ?? AdminAuthService::admin();
$adminId = ($adminObj && isset($adminObj->id)) ? (int) $adminObj->id : null;
$actorName = ($adminObj && isset($adminObj->name) && trim((string) $adminObj->name) !== '')
    ? (string) $adminObj->name
    : 'Administrator';

$action = strtolower(trim((string) ($_POST['action'] ?? 'update_status')));
$orderIdentifier = trim((string) ($_POST['order_id'] ?? $_POST['id'] ?? ''));

if ($orderIdentifier === '') {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'Missing order identifier.']);
    exit;
}

if ($action === 'delete') {
    $stmt = $pdo->prepare('DELETE FROM orders WHERE order_number = :num OR id = :id LIMIT 1');
    $stmt->execute([
        ':num' => $orderIdentifier,
        ':id'  => ctype_digit($orderIdentifier) ? (int) $orderIdentifier : -1,
    ]);
    if ($stmt->rowCount() === 0) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Order not found.']);
        exit;
    }
    echo json_encode(['success' => true, 'message' => "Order {$orderIdentifier} deleted."]);
    exit;
}

$newStatus = trim((string) ($_POST['order_status'] ?? ''));
$newPayStatus = isset($_POST['payment_status']) && $_POST['payment_status'] !== ''
    ? trim((string) $_POST['payment_status'])
    : null;

$res = OrderService::updateOrderStatus($pdo, $orderIdentifier, $newStatus, $newPayStatus, $adminId, $actorName);
if (empty($res['success'])) {
    http_response_code(422);
}

echo json_encode($res, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
