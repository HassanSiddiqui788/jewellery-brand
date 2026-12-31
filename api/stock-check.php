<?php

declare(strict_types=1);

/**
 * Live Stock Check API Endpoint
 * Returns real-time MySQL stock quantity, availability, status label, and price
 * for items currently in a shopper's Cart or Checkout summary.
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../app/Services/InventoryService.php';

use App\Services\InventoryService;

header('Content-Type: application/json; charset=UTF-8');
header('Cache-Control: no-cache, must-revalidate');

$raw = file_get_contents('php://input');
$payload = is_string($raw) && $raw !== '' ? json_decode($raw, true) : null;
$items = is_array($payload['items'] ?? null) ? $payload['items'] : [];

if (empty($items) && !empty($_GET['ids'])) {
    foreach (explode(',', (string) $_GET['ids']) as $idPart) {
        $idPart = trim($idPart);
        if ($idPart !== '') {
            $items[] = ['id' => $idPart];
        }
    }
}

$results = [];

try {
    $pdo = \Core\Application::getInstance()->make(\Core\Database\Connection::class)->pdo();
    $stmtById = $pdo->prepare(
        'SELECT id, product_name, product_slug, sku, price, discount_price, main_image,
                stock_quantity, low_stock_threshold, status, is_available
         FROM products WHERE id = :id LIMIT 1'
    );
    $stmtBySlug = $pdo->prepare(
        'SELECT id, product_name, product_slug, sku, price, discount_price, main_image,
                stock_quantity, low_stock_threshold, status, is_available
         FROM products WHERE product_slug = :slug LIMIT 1'
    );
    $stmtByName = $pdo->prepare(
        'SELECT id, product_name, product_slug, sku, price, discount_price, main_image,
                stock_quantity, low_stock_threshold, status, is_available
         FROM products WHERE LOWER(product_name) = LOWER(:name) LIMIT 1'
    );

    foreach ($items as $reqItem) {
        if (!is_array($reqItem)) {
            continue;
        }
        $rawId = trim((string) ($reqItem['id'] ?? ''));
        $rawSlug = trim((string) ($reqItem['slug'] ?? ''));
        $rawName = trim((string) ($reqItem['title'] ?? $reqItem['name'] ?? ''));
        if ($rawSlug === '' && !empty($reqItem['url'])) {
            if (preg_match('/[?&]slug=([a-z0-9\-]+)/i', (string) $reqItem['url'], $m)) {
                $rawSlug = strtolower($m[1]);
            } elseif (preg_match('#/shop/product/([a-z0-9\-]+)#i', (string) $reqItem['url'], $m)) {
                $rawSlug = strtolower($m[1]);
            }
        }

        $row = null;
        if ($rawId !== '' && ctype_digit($rawId)) {
            $stmtById->execute([':id' => (int) $rawId]);
            $row = $stmtById->fetch(\PDO::FETCH_ASSOC) ?: null;
        }
        if (!$row && $rawSlug !== '') {
            $stmtBySlug->execute([':slug' => $rawSlug]);
            $row = $stmtBySlug->fetch(\PDO::FETCH_ASSOC) ?: null;
        }
        if (!$row && $rawName !== '') {
            $stmtByName->execute([':name' => $rawName]);
            $row = $stmtByName->fetch(\PDO::FETCH_ASSOC) ?: null;
        }

        if (!$row || strtolower((string) $row['status']) !== 'active') {
            $results[] = [
                'key'          => $rawId !== '' ? $rawId : $rawName,
                'found'        => false,
                'can_purchase' => false,
                'stock'        => 0,
                'stock_code'   => 'unavailable',
                'stock_label'  => 'Currently Unavailable',
                'badge_class'  => 'stock-badge-unavailable',
            ];
            continue;
        }

        $qty = max(0, (int) $row['stock_quantity']);
        $thr = max(0, (int) ($row['low_stock_threshold'] ?? 5));
        $isAvail = (int) ($row['is_available'] ?? 1) === 1;
        $meta = InventoryService::resolveStatus($qty, $thr, $isAvail);
        $effPrice = ($row['discount_price'] !== null && (float) $row['discount_price'] > 0 && (float) $row['discount_price'] < (float) $row['price'])
            ? (float) $row['discount_price']
            : (float) $row['price'];

        $results[] = [
            'key'             => $rawId !== '' ? $rawId : $rawName,
            'found'           => true,
            'id'              => (int) $row['id'],
            'slug'            => (string) $row['product_slug'],
            'sku'             => (string) ($row['sku'] ?: ('JW-' . $row['id'])),
            'name'            => (string) $row['product_name'],
            'image'           => (string) ($row['main_image'] ?? ''),
            'regular_price'   => (float) $row['price'],
            'effective_price' => $effPrice,
            'stock'           => $qty,
            'is_available'    => $isAvail,
            'can_purchase'    => $meta['can_purchase'],
            'stock_code'      => $meta['code'],
            'stock_label'     => $meta['storefront_label'],
            'badge_class'     => $meta['storefront_class'],
        ];
    }
} catch (\Throwable $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'items' => []]);
    exit;
}

echo json_encode(['success' => true, 'items' => $results], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
