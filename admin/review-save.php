<?php
/**
 * Admin Endpoint: Customer Product Review Moderation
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

$action = strtolower(trim((string) ($_POST['action'] ?? '')));
$id = isset($_POST['id']) ? (int) $_POST['id'] : 0;

if ($id <= 0) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'Invalid review ID.']);
    exit;
}

if ($action === 'delete') {
    $del = $pdo->prepare('DELETE FROM product_reviews WHERE id = :id LIMIT 1');
    $del->execute([':id' => $id]);
    echo json_encode(['success' => true, 'id' => $id, 'message' => 'Review permanently deleted.']);
    exit;
}

if (in_array($action, ['approved', 'pending', 'rejected'], true)) {
    $upd = $pdo->prepare('UPDATE product_reviews SET status = :s WHERE id = :id LIMIT 1');
    $upd->execute([':s' => $action, ':id' => $id]);
    echo json_encode(['success' => true, 'id' => $id, 'status' => $action, 'message' => 'Review status updated to ' . ucfirst($action) . '.']);
    exit;
}

http_response_code(422);
echo json_encode(['success' => false, 'message' => 'Invalid moderation action.']);
