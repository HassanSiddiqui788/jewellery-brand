<?php

declare(strict_types=1);

namespace App\Services;

use mysqli;
use PDO;
use Throwable;

/**
 * Service: Order Processing & Storage Engine
 * Handles checkout validation, atomic database transactions,
 * inventory locking/deduction/restoration, duplicate prevention,
 * order number generation, and retrieval for JARWAYA JEWELS.
 */
final class OrderService
{
    public const SCHEMA_ORDERS_SQL = <<<'SQL'
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_number VARCHAR(50) NOT NULL UNIQUE,
    user_id INT NULL,
    customer_name VARCHAR(150) NOT NULL,
    customer_email VARCHAR(255) NOT NULL,
    customer_phone VARCHAR(50) NOT NULL,
    shipping_address TEXT NOT NULL,
    apartment VARCHAR(100) NULL,
    city VARCHAR(100) NOT NULL,
    state VARCHAR(100) NULL,
    postal_code VARCHAR(30) NULL,
    country VARCHAR(100) NOT NULL DEFAULT 'Pakistan',
    payment_method VARCHAR(50) NOT NULL DEFAULT 'cod',
    payment_status ENUM('Pending', 'Paid', 'Failed', 'Refunded') NOT NULL DEFAULT 'Pending',
    order_status ENUM('Pending', 'Processing', 'Shipped', 'Delivered', 'Cancelled') NOT NULL DEFAULT 'Pending',
    stock_deducted TINYINT(1) NOT NULL DEFAULT 0,
    stock_deducted_at TIMESTAMP NULL DEFAULT NULL,
    stock_restored_at TIMESTAMP NULL DEFAULT NULL,
    subtotal DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    shipping_fee DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    total_amount DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    notes TEXT NULL,
    idempotency_key VARCHAR(64) NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_orders_user_id (user_id),
    INDEX idx_orders_status (order_status),
    INDEX idx_orders_email (customer_email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
SQL;

    public const SCHEMA_ORDER_ITEMS_SQL = <<<'SQL'
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id VARCHAR(100) NULL,
    product_name VARCHAR(255) NOT NULL,
    product_image VARCHAR(255) NULL,
    price DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    quantity INT NOT NULL DEFAULT 1,
    line_total DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_order_items_order (order_id),
    CONSTRAINT fk_order_items_order FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
SQL;

    /**
     * Resolves a PDO database connection instance.
     */
    public static function getConnection(): PDO|mysqli
    {
        if (function_exists('get_pdo_connection')) {
            try {
                $conn = get_pdo_connection();
                $pdo = $conn->pdo();
                if ($pdo instanceof PDO) {
                    return $pdo;
                }
            } catch (Throwable) {
                // Fall back
            }
        }

        if (!defined('DB_HOST')) {
            $dbPath = dirname(__DIR__, 2) . '/config/db.php';
            if (is_file($dbPath)) {
                require_once $dbPath;
            }
        }

        $host = defined('DB_HOST') ? (string) DB_HOST : 'localhost';
        $user = defined('DB_USER') ? (string) DB_USER : 'root';
        $pass = defined('DB_PASS') ? (string) DB_PASS : '';
        $dbname = defined('DB_NAME') ? (string) DB_NAME : 'jewels_db';
        $port = defined('DB_PORT') ? (int) DB_PORT : 3306;

        try {
            if (file_exists('/tmp/mysql.sock')) {
                $dsn = sprintf('mysql:unix_socket=/tmp/mysql.sock;dbname=%s;charset=utf8mb4', $dbname);
            } else {
                $dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4', $host, $port, $dbname);
            }
            return new PDO($dsn, $user, $pass, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (Throwable) {
            if (function_exists('get_db_connection')) {
                $mysqli = get_db_connection();
                if ($mysqli instanceof mysqli) {
                    return $mysqli;
                }
            }
            throw new \RuntimeException('Database connection could not be established for OrderService.');
        }
    }

    public static function ensureTables(PDO|mysqli|null $conn = null): void
    {
        $db = $conn ?? self::getConnection();
        if ($db instanceof PDO) {
            $db->exec(self::SCHEMA_ORDERS_SQL);
            $db->exec(self::SCHEMA_ORDER_ITEMS_SQL);
        } elseif ($db instanceof mysqli) {
            $db->query(self::SCHEMA_ORDERS_SQL);
            $db->query(self::SCHEMA_ORDER_ITEMS_SQL);
        }
    }

    public static function generateOrderNumber(): string
    {
        $year = date('Y');
        $random = strtoupper(bin2hex(random_bytes(2)));
        $num = mt_rand(100, 999);
        return "ORD-{$year}-{$random}-{$num}";
    }

    /**
     * Resolve a line item to an authoritative locked database product row (`FOR UPDATE`).
     *
     * @return array<string, mixed>|null
     */
    private static function lockProductForOrder(PDO $pdo, array $item): ?array
    {
        $rawId = trim((string) ($item['product_id'] ?? $item['id'] ?? ''));
        $rawSlug = trim((string) ($item['slug'] ?? ''));
        $rawName = trim((string) ($item['product_name'] ?? $item['title'] ?? $item['name'] ?? ''));
        if ($rawSlug === '' && !empty($item['url'])) {
            if (preg_match('/[?&]slug=([a-z0-9\-]+)/i', (string) $item['url'], $m)) {
                $rawSlug = strtolower($m[1]);
            } elseif (preg_match('#/shop/product/([a-z0-9\-]+)#i', (string) $item['url'], $m)) {
                $rawSlug = strtolower($m[1]);
            }
        }

        $cols = 'id, product_name, product_slug, sku, price, discount_price, main_image, stock_quantity, low_stock_threshold, status, is_available';

        if ($rawId !== '' && ctype_digit($rawId)) {
            $s = $pdo->prepare("SELECT {$cols} FROM products WHERE id = :id LIMIT 1 FOR UPDATE");
            $s->execute([':id' => (int) $rawId]);
            $r = $s->fetch(PDO::FETCH_ASSOC);
            if ($r) {
                return $r;
            }
        }
        if ($rawSlug !== '') {
            $s = $pdo->prepare("SELECT {$cols} FROM products WHERE product_slug = :slug LIMIT 1 FOR UPDATE");
            $s->execute([':slug' => $rawSlug]);
            $r = $s->fetch(PDO::FETCH_ASSOC);
            if ($r) {
                return $r;
            }
        }
        if ($rawName !== '') {
            $s = $pdo->prepare("SELECT {$cols} FROM products WHERE LOWER(product_name) = LOWER(:name) LIMIT 1 FOR UPDATE");
            $s->execute([':name' => $rawName]);
            $r = $s->fetch(PDO::FETCH_ASSOC);
            if ($r) {
                return $r;
            }
        }

        return null;
    }

    /**
     * Validates input payload, verifies and locks real-time stock inside a transaction,
     * prevents duplicate orders & overselling, deducts stock, and logs inventory movements.
     *
     * @param array<string, mixed> $input
     * @return array<string, mixed>
     */
    public static function createOrder(array $input): array
    {
        $errors = [];

        // 1. Customer & Shipping Validation
        $fullName = trim((string) ($input['full_name'] ?? ''));
        if ($fullName === '' && (!empty($input['first_name']) || !empty($input['last_name']))) {
            $fullName = trim(($input['first_name'] ?? '') . ' ' . ($input['last_name'] ?? ''));
        }
        if (mb_strlen($fullName) < 2 || mb_strlen($fullName) > 150) {
            $errors['full_name'] = 'Please enter your full name (at least 2 characters).';
        }

        $email = trim((string) ($input['email'] ?? ''));
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Please provide a valid email address for your order confirmation.';
        }

        $phone = trim((string) ($input['phone'] ?? ''));
        $cleanPhone = preg_replace('/[^\d+]/', '', $phone);
        if (strlen((string) $cleanPhone) < 7 || strlen((string) $cleanPhone) > 20) {
            $errors['phone'] = 'Please provide a valid phone number (at least 7 digits).';
        }

        $address = trim((string) ($input['address'] ?? ''));
        if (mb_strlen($address) < 5) {
            $errors['address'] = 'Please provide your full delivery street address.';
        }

        $apartment = trim((string) ($input['apartment'] ?? ''));
        $city = trim((string) ($input['city'] ?? ''));
        if ($city === '') {
            $errors['city'] = 'Please specify your city.';
        }

        $state = trim((string) ($input['state'] ?? ''));
        $postalCode = trim((string) ($input['postal_code'] ?? ''));
        $country = trim((string) ($input['country'] ?? 'Pakistan'));
        if ($country === '') {
            $country = 'Pakistan';
        }

        $paymentMethod = trim((string) ($input['payment_method'] ?? 'cod'));
        if (!in_array($paymentMethod, ['cod', 'bank_transfer', 'card'], true)) {
            $paymentMethod = 'cod';
        }

        $notes = trim((string) ($input['notes'] ?? ''));
        $userId = !empty($input['user_id']) ? (int) $input['user_id'] : null;

        $idempotencyRaw = trim((string) ($input['idempotency_key'] ?? ''));
        $idempotencyKey = $idempotencyRaw !== ''
            ? substr(preg_replace('/[^a-zA-Z0-9_-]/', '', $idempotencyRaw), 0, 64)
            : null;
        if ($idempotencyKey === '') {
            $idempotencyKey = null;
        }

        $isPaymentFailed = !empty($input['payment_failed'])
            || (isset($input['payment_status']) && strtolower((string) $input['payment_status']) === 'failed');

        // 2. Parse Cart Items
        $cartItems = $input['cart_items'] ?? [];
        if (is_string($cartItems)) {
            $decoded = json_decode($cartItems, true);
            $cartItems = is_array($decoded) ? $decoded : [];
        }

        if (!is_array($cartItems) || count($cartItems) === 0) {
            $errors['cart'] = 'Your shopping bag is empty. Please add items before placing an order.';
        }

        $rawItems = [];
        if (is_array($cartItems)) {
            foreach ($cartItems as $item) {
                if (!is_array($item)) {
                    continue;
                }
                $qty = isset($item['qty']) ? (int) $item['qty'] : (isset($item['quantity']) ? (int) $item['quantity'] : 1);
                if ($qty < 1) {
                    $errors['cart'] = 'Item quantity must be at least 1.';
                    break;
                }
                $rawItems[] = array_merge($item, ['qty' => $qty]);
            }
        }

        if (count($rawItems) === 0 && empty($errors['cart'])) {
            $errors['cart'] = 'No valid items found in your order.';
        }

        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors];
        }

        $db = self::getConnection();
        if (!$db instanceof PDO) {
            return ['success' => false, 'errors' => ['general' => 'PDO database connection required for transactional inventory control.']];
        }
        self::ensureTables($db);

        try {
            $db->beginTransaction();

            // 3. Duplicate Order Prevention (idempotency key + rapid double-submission guard)
            if ($idempotencyKey !== null) {
                $dupStmt = $db->prepare('SELECT id, order_number, total_amount FROM orders WHERE idempotency_key = :ikey LIMIT 1 FOR UPDATE');
                $dupStmt->execute([':ikey' => $idempotencyKey]);
                $dup = $dupStmt->fetch(PDO::FETCH_ASSOC);
                if ($dup) {
                    $db->rollBack();
                    return [
                        'success'   => false,
                        'duplicate' => true,
                        'errors'    => ['general' => 'This order (' . $dup['order_number'] . ') was already submitted.'],
                    ];
                }
            }

            // 4. Lock & Validate Every Requested Product Row (`SELECT ... FOR UPDATE`)
            $lockedByProductId = [];
            $requestedQtyByProductId = [];
            $resolvedLineItems = [];

            foreach ($rawItems as $rawItem) {
                $prodRow = self::lockProductForOrder($db, $rawItem);
                $label = trim((string) ($rawItem['title'] ?? $rawItem['name'] ?? 'Selected product'));

                if (!$prodRow) {
                    $db->rollBack();
                    return [
                        'success' => false,
                        'errors'  => ['cart' => "Sorry, \"{$label}\" is no longer available in our catalog."],
                    ];
                }

                $pid = (int) $prodRow['id'];
                if (strtolower((string) $prodRow['status']) !== 'active') {
                    $db->rollBack();
                    return [
                        'success' => false,
                        'errors'  => ['cart' => "Sorry, \"{$prodRow['product_name']}\" is currently unavailable."],
                    ];
                }

                if ((int) ($prodRow['is_available'] ?? 1) !== 1) {
                    $db->rollBack();
                    return [
                        'success' => false,
                        'errors'  => ['cart' => "Sorry, \"{$prodRow['product_name']}\" is currently marked unavailable."],
                    ];
                }

                $qty = (int) $rawItem['qty'];
                $requestedQtyByProductId[$pid] = ($requestedQtyByProductId[$pid] ?? 0) + $qty;
                $lockedByProductId[$pid] = $prodRow;

                $availableQty = max(0, (int) $prodRow['stock_quantity']);
                if ($availableQty <= 0) {
                    $db->rollBack();
                    return [
                        'success' => false,
                        'errors'  => ['cart' => "Sorry, \"{$prodRow['product_name']}\" is sold out."],
                    ];
                }

                if ($requestedQtyByProductId[$pid] > $availableQty) {
                    $db->rollBack();
                    return [
                        'success' => false,
                        'errors'  => ['cart' => "Insufficient stock for \"{$prodRow['product_name']}\": only {$availableQty} left in stock."],
                    ];
                }

                $effPrice = ($prodRow['discount_price'] !== null && (float) $prodRow['discount_price'] > 0 && (float) $prodRow['discount_price'] < (float) $prodRow['price'])
                    ? (float) $prodRow['discount_price']
                    : (float) $prodRow['price'];
                $lineTotal = round($effPrice * $qty, 2);

                $resolvedLineItems[] = [
                    'product_id'    => (string) $pid,
                    'int_product_id'=> $pid,
                    'product_name'  => mb_substr((string) $prodRow['product_name'], 0, 255),
                    'product_image' => mb_substr((string) ($prodRow['main_image'] ?? ($rawItem['img'] ?? '')), 0, 255),
                    'price'         => $effPrice,
                    'quantity'      => $qty,
                    'line_total'    => $lineTotal,
                ];
            }

            $calculatedSubtotal = 0.0;
            foreach ($resolvedLineItems as $li) {
                $calculatedSubtotal += $li['line_total'];
            }
            $shippingFee = 0.00;
            $totalAmount = round($calculatedSubtotal + $shippingFee, 2);

            // Rapid 10s duplicate guard even when two tabs lack matching key
            if ($idempotencyKey === null) {
                $recentStmt = $db->prepare(
                    'SELECT id, order_number FROM orders
                     WHERE customer_email = :em AND total_amount = :tot
                       AND created_at >= DATE_SUB(NOW(), INTERVAL 10 SECOND)
                     ORDER BY id DESC LIMIT 1'
                );
                $recentStmt->execute([':em' => $email, ':tot' => $totalAmount]);
                if ($recentRow = $recentStmt->fetch(PDO::FETCH_ASSOC)) {
                    $db->rollBack();
                    return [
                        'success'   => false,
                        'duplicate' => true,
                        'errors'    => ['general' => 'Duplicate order prevented. Your recent order is ' . $recentRow['order_number'] . '.'],
                    ];
                }
            }

            $orderNumber = self::generateOrderNumber();

            // 5. Handle Payment Failure cleanly (do NOT deduct stock!)
            if ($isPaymentFailed && $paymentMethod !== 'cod') {
                $failStmt = $db->prepare(
                    'INSERT INTO orders (
                        order_number, user_id, customer_name, customer_email, customer_phone,
                        shipping_address, apartment, city, state, postal_code, country,
                        payment_method, payment_status, order_status, stock_deducted,
                        subtotal, shipping_fee, total_amount, notes, idempotency_key
                    ) VALUES (
                        :order_number, :user_id, :customer_name, :customer_email, :customer_phone,
                        :shipping_address, :apartment, :city, :state, :postal_code, :country,
                        :payment_method, \'Failed\', \'Cancelled\', 0,
                        :subtotal, :shipping_fee, :total_amount, :notes, :ikey
                    )'
                );
                $failStmt->execute([
                    ':order_number'     => $orderNumber,
                    ':user_id'          => $userId,
                    ':customer_name'    => $fullName,
                    ':customer_email'   => $email,
                    ':customer_phone'   => $phone,
                    ':shipping_address' => $address,
                    ':apartment'        => $apartment,
                    ':city'             => $city,
                    ':state'            => $state,
                    ':postal_code'      => $postalCode,
                    ':country'          => $country,
                    ':payment_method'   => $paymentMethod,
                    ':subtotal'         => $calculatedSubtotal,
                    ':shipping_fee'     => $shippingFee,
                    ':total_amount'     => $totalAmount,
                    ':notes'            => $notes,
                    ':ikey'             => $idempotencyKey,
                ]);
                $failedOrderId = (int) $db->lastInsertId();

                $itemStmt = $db->prepare(
                    'INSERT INTO order_items (order_id, product_id, product_name, product_image, price, quantity, line_total)
                     VALUES (:order_id, :product_id, :product_name, :product_image, :price, :quantity, :line_total)'
                );
                foreach ($resolvedLineItems as $li) {
                    $itemStmt->execute([
                        ':order_id'      => $failedOrderId,
                        ':product_id'    => $li['product_id'],
                        ':product_name'  => $li['product_name'],
                        ':product_image' => $li['product_image'],
                        ':price'         => $li['price'],
                        ':quantity'      => $li['quantity'],
                        ':line_total'    => $li['line_total'],
                    ]);
                }

                $db->commit();
                return [
                    'success'        => false,
                    'payment_failed' => true,
                    'order_id'       => $failedOrderId,
                    'order_number'   => $orderNumber,
                    'errors'         => ['payment_method' => 'Payment failed. Order was not confirmed and no inventory was deducted.'],
                ];
            }

            // 6. Confirm Order (COD / Bank Transfer / Paid Card) & Deduct Inventory Atomically
            $paymentStatus = ($paymentMethod === 'card') ? 'Paid' : 'Pending';
            $orderStatus = 'Pending';

            $insOrder = $db->prepare(
                'INSERT INTO orders (
                    order_number, user_id, customer_name, customer_email, customer_phone,
                    shipping_address, apartment, city, state, postal_code, country,
                    payment_method, payment_status, order_status, stock_deducted, stock_deducted_at,
                    subtotal, shipping_fee, total_amount, notes, idempotency_key
                ) VALUES (
                    :order_number, :user_id, :customer_name, :customer_email, :customer_phone,
                    :shipping_address, :apartment, :city, :state, :postal_code, :country,
                    :payment_method, :payment_status, :order_status, 1, NOW(),
                    :subtotal, :shipping_fee, :total_amount, :notes, :ikey
                )'
            );
            $insOrder->execute([
                ':order_number'     => $orderNumber,
                ':user_id'          => $userId,
                ':customer_name'    => $fullName,
                ':customer_email'   => $email,
                ':customer_phone'   => $phone,
                ':shipping_address' => $address,
                ':apartment'        => $apartment,
                ':city'             => $city,
                ':state'            => $state,
                ':postal_code'      => $postalCode,
                ':country'          => $country,
                ':payment_method'   => $paymentMethod,
                ':payment_status'   => $paymentStatus,
                ':order_status'     => $orderStatus,
                ':subtotal'         => $calculatedSubtotal,
                ':shipping_fee'     => $shippingFee,
                ':total_amount'     => $totalAmount,
                ':notes'            => $notes,
                ':ikey'             => $idempotencyKey,
            ]);
            $orderId = (int) $db->lastInsertId();

            $itemStmt = $db->prepare(
                'INSERT INTO order_items (order_id, product_id, product_name, product_image, price, quantity, line_total)
                 VALUES (:order_id, :product_id, :product_name, :product_image, :price, :quantity, :line_total)'
            );
            foreach ($resolvedLineItems as $li) {
                $itemStmt->execute([
                    ':order_id'      => $orderId,
                    ':product_id'    => $li['product_id'],
                    ':product_name'  => $li['product_name'],
                    ':product_image' => $li['product_image'],
                    ':price'         => $li['price'],
                    ':quantity'      => $li['quantity'],
                    ':line_total'    => $li['line_total'],
                ]);
            }

            // Deduct per unique product ID and insert inventory audit movement
            $deductStmt = $db->prepare(
                'UPDATE products
                 SET stock_quantity = stock_quantity - :qty, updated_stock_at = NOW()
                 WHERE id = :id AND stock_quantity >= :qty_chk AND is_available = 1'
            );
            $movStmt = $db->prepare(
                'INSERT INTO inventory_movements
                    (product_id, product_name, sku, previous_stock, new_stock, quantity_changed, movement_type, reason, actor_name, order_id)
                 VALUES
                    (:pid, :pname, :sku, :prev, :newq, :chg, \'sale\', :reason, :actor, :oid)'
            );

            $payLabel = strtoupper($paymentMethod);
            foreach ($requestedQtyByProductId as $pid => $deductQty) {
                $prodRow = $lockedByProductId[$pid];
                $prevStock = max(0, (int) $prodRow['stock_quantity']);
                $deductStmt->execute([
                    ':qty'     => $deductQty,
                    ':id'      => $pid,
                    ':qty_chk' => $deductQty,
                ]);
                if ($deductStmt->rowCount() !== 1) {
                    throw new \RuntimeException("Concurrent stock conflict on {$prodRow['product_name']}.");
                }
                $newStock = $prevStock - $deductQty;
                $sku = !empty($prodRow['sku']) ? (string) $prodRow['sku'] : ('JW-' . $pid);
                $movStmt->execute([
                    ':pid'    => $pid,
                    ':pname'  => (string) $prodRow['product_name'],
                    ':sku'    => $sku,
                    ':prev'   => $prevStock,
                    ':newq'   => $newStock,
                    ':chg'    => -$deductQty,
                    ':reason' => "Order #{$orderNumber} ({$payLabel})",
                    ':actor'  => mb_substr($fullName, 0, 120),
                    ':oid'    => $orderId,
                ]);
            }

            $db->commit();

            return [
                'success'      => true,
                'order_id'     => $orderId,
                'order_number' => $orderNumber,
                'total'        => $totalAmount,
                'items_count'  => count($resolvedLineItems),
            ];
        } catch (Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            return [
                'success' => false,
                'errors'  => ['general' => 'Unable to process your order: ' . $e->getMessage()],
            ];
        }
    }

    /**
     * Update Order Status / Payment Status atomically, restoring or re-deducting stock cleanly.
     *
     * @return array<string, mixed>
     */
    public static function updateOrderStatus(
        PDO $pdo,
        string $orderIdentifier,
        string $newOrderStatus,
        ?string $newPaymentStatus = null,
        ?int $adminId = null,
        string $actorName = 'Administrator'
    ): array {
        $validOrderStatuses = ['Pending', 'Processing', 'Shipped', 'Delivered', 'Cancelled'];
        $validPayStatuses   = ['Pending', 'Paid', 'Failed', 'Refunded'];

        if (!in_array($newOrderStatus, $validOrderStatuses, true)) {
            return ['success' => false, 'message' => 'Invalid order status.'];
        }
        if ($newPaymentStatus !== null && !in_array($newPaymentStatus, $validPayStatuses, true)) {
            return ['success' => false, 'message' => 'Invalid payment status.'];
        }

        $actor = mb_substr(trim($actorName) !== '' ? trim($actorName) : 'Administrator', 0, 120);

        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare('SELECT * FROM orders WHERE order_number = :num OR id = :id LIMIT 1 FOR UPDATE');
            $stmt->execute([
                ':num' => $orderIdentifier,
                ':id'  => ctype_digit($orderIdentifier) ? (int) $orderIdentifier : -1,
            ]);
            $order = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$order) {
                $pdo->rollBack();
                return ['success' => false, 'message' => 'Order not found.'];
            }

            $orderId = (int) $order['id'];
            $orderNum = (string) $order['order_number'];
            $prevOrderStatus = (string) $order['order_status'];
            $effectivePaymentStatus = $newPaymentStatus ?? (string) $order['payment_status'];
            $wasDeducted = (int) ($order['stock_deducted'] ?? 0) === 1;

            $itemsStmt = $pdo->prepare('SELECT * FROM order_items WHERE order_id = :oid ORDER BY id ASC');
            $itemsStmt->execute([':oid' => $orderId]);
            $items = $itemsStmt->fetchAll(PDO::FETCH_ASSOC);

            $shouldRestore = ($newOrderStatus === 'Cancelled' || $effectivePaymentStatus === 'Failed') && $wasDeducted;
            $shouldRededuct = ($newOrderStatus !== 'Cancelled' && $effectivePaymentStatus !== 'Failed') && !$wasDeducted && $prevOrderStatus === 'Cancelled';

            $nextDeducted = $wasDeducted ? 1 : 0;

            if ($shouldRestore) {
                $lockProd = $pdo->prepare('SELECT id, product_name, sku, stock_quantity FROM products WHERE id = :id LIMIT 1 FOR UPDATE');
                $restStmt = $pdo->prepare('UPDATE products SET stock_quantity = stock_quantity + :qty, updated_stock_at = NOW() WHERE id = :id');
                $movStmt  = $pdo->prepare(
                    'INSERT INTO inventory_movements
                        (product_id, product_name, sku, previous_stock, new_stock, quantity_changed, movement_type, reason, actor_name, admin_id, order_id)
                     VALUES
                        (:pid, :pname, :sku, :prev, :newq, :chg, :mtype, :reason, :actor, :aid, :oid)'
                );

                $mType = ($newOrderStatus === 'Cancelled') ? 'cancel_restore' : 'payment_failed_restore';
                $mReason = ($newOrderStatus === 'Cancelled')
                    ? "Order #{$orderNum} cancelled — stock restored"
                    : "Order #{$orderNum} payment failed — stock restored";

                foreach ($items as $it) {
                    $pidStr = trim((string) ($it['product_id'] ?? ''));
                    if ($pidStr === '' || !ctype_digit($pidStr)) {
                        continue;
                    }
                    $pid = (int) $pidStr;
                    $qty = max(0, (int) $it['quantity']);
                    if ($qty <= 0) {
                        continue;
                    }
                    $lockProd->execute([':id' => $pid]);
                    $pRow = $lockProd->fetch(PDO::FETCH_ASSOC);
                    if (!$pRow) {
                        continue;
                    }
                    $prevQty = max(0, (int) $pRow['stock_quantity']);
                    $restStmt->execute([':qty' => $qty, ':id' => $pid]);
                    $movStmt->execute([
                        ':pid'    => $pid,
                        ':pname'  => (string) $pRow['product_name'],
                        ':sku'    => !empty($pRow['sku']) ? (string) $pRow['sku'] : ('JW-' . $pid),
                        ':prev'   => $prevQty,
                        ':newq'   => $prevQty + $qty,
                        ':chg'    => $qty,
                        ':mtype'  => $mType,
                        ':reason' => $mReason,
                        ':actor'  => $actor,
                        ':aid'    => $adminId,
                        ':oid'    => $orderId,
                    ]);
                }

                $nextDeducted = 0;
                $upd = $pdo->prepare(
                    'UPDATE orders
                     SET order_status = :os, payment_status = :ps, stock_deducted = 0, stock_restored_at = NOW()
                     WHERE id = :id'
                );
                $upd->execute([':os' => $newOrderStatus, ':ps' => $effectivePaymentStatus, ':id' => $orderId]);
            } elseif ($shouldRededuct) {
                $lockProd = $pdo->prepare('SELECT id, product_name, sku, stock_quantity, is_available FROM products WHERE id = :id LIMIT 1 FOR UPDATE');
                $dedStmt  = $pdo->prepare('UPDATE products SET stock_quantity = stock_quantity - :qty, updated_stock_at = NOW() WHERE id = :id AND stock_quantity >= :qty_chk');
                $movStmt  = $pdo->prepare(
                    'INSERT INTO inventory_movements
                        (product_id, product_name, sku, previous_stock, new_stock, quantity_changed, movement_type, reason, actor_name, admin_id, order_id)
                     VALUES
                        (:pid, :pname, :sku, :prev, :newq, :chg, \'sale\', :reason, :actor, :aid, :oid)'
                );

                foreach ($items as $it) {
                    $pidStr = trim((string) ($it['product_id'] ?? ''));
                    if ($pidStr === '' || !ctype_digit($pidStr)) {
                        continue;
                    }
                    $pid = (int) $pidStr;
                    $qty = max(0, (int) $it['quantity']);
                    if ($qty <= 0) {
                        continue;
                    }
                    $lockProd->execute([':id' => $pid]);
                    $pRow = $lockProd->fetch(PDO::FETCH_ASSOC);
                    if (!$pRow) {
                        continue;
                    }
                    $prevQty = max(0, (int) $pRow['stock_quantity']);
                    if ((int) ($pRow['is_available'] ?? 1) !== 1 || $prevQty < $qty) {
                        $pdo->rollBack();
                        return [
                            'success' => false,
                            'message' => "Cannot reactivate order #{$orderNum}: insufficient stock for \"{$pRow['product_name']}\" ({$prevQty} available, {$qty} needed).",
                        ];
                    }
                    $dedStmt->execute([':qty' => $qty, ':id' => $pid, ':qty_chk' => $qty]);
                    $movStmt->execute([
                        ':pid'    => $pid,
                        ':pname'  => (string) $pRow['product_name'],
                        ':sku'    => !empty($pRow['sku']) ? (string) $pRow['sku'] : ('JW-' . $pid),
                        ':prev'   => $prevQty,
                        ':newq'   => $prevQty - $qty,
                        ':chg'    => -$qty,
                        ':reason' => "Order #{$orderNum} reactivated from Cancelled",
                        ':actor'  => $actor,
                        ':aid'    => $adminId,
                        ':oid'    => $orderId,
                    ]);
                }

                $nextDeducted = 1;
                $upd = $pdo->prepare(
                    'UPDATE orders
                     SET order_status = :os, payment_status = :ps, stock_deducted = 1, stock_deducted_at = NOW()
                     WHERE id = :id'
                );
                $upd->execute([':os' => $newOrderStatus, ':ps' => $effectivePaymentStatus, ':id' => $orderId]);
            } else {
                $upd = $pdo->prepare('UPDATE orders SET order_status = :os, payment_status = :ps WHERE id = :id');
                $upd->execute([':os' => $newOrderStatus, ':ps' => $effectivePaymentStatus, ':id' => $orderId]);
            }

            $pdo->commit();

            return [
                'success'        => true,
                'order_number'   => $orderNum,
                'order_status'   => $newOrderStatus,
                'payment_status' => $effectivePaymentStatus,
                'stock_deducted' => (bool) $nextDeducted,
                'restored'       => $shouldRestore,
                'message'        => $shouldRestore
                    ? "Order {$orderNum} updated to {$newOrderStatus} and inventory stock was restored."
                    : "Order {$orderNum} updated to {$newOrderStatus}.",
            ];
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            return ['success' => false, 'message' => 'Failed to update order status: ' . $e->getMessage()];
        }
    }

    public static function getOrder(int|string $identifier): ?array
    {
        $db = self::getConnection();
        self::ensureTables($db);

        $isId = is_numeric($identifier);
        $field = $isId ? 'id' : 'order_number';

        if ($db instanceof PDO) {
            $stmt = $db->prepare("SELECT * FROM orders WHERE {$field} = :val LIMIT 1");
            $stmt->execute([':val' => $identifier]);
            $order = $stmt->fetch();
            if (!$order) {
                return null;
            }

            $itemsStmt = $db->prepare('SELECT * FROM order_items WHERE order_id = :oid ORDER BY id ASC');
            $itemsStmt->execute([':oid' => $order['id']]);
            $order['items'] = $itemsStmt->fetchAll();
            return $order;
        }

        return null;
    }

    public static function getAllOrders(?string $status = null, int $limit = 100): array
    {
        $db = self::getConnection();
        self::ensureTables($db);

        $where = '';
        $params = [];
        if ($status && $status !== 'all') {
            $where = 'WHERE order_status = :status';
            $params[':status'] = $status;
        }

        if ($db instanceof PDO) {
            $stmt = $db->prepare("SELECT * FROM orders {$where} ORDER BY id DESC LIMIT " . max(1, min(500, $limit)));
            $stmt->execute($params);
            $orders = $stmt->fetchAll();

            foreach ($orders as &$ord) {
                $itemsStmt = $db->prepare('SELECT * FROM order_items WHERE order_id = :oid');
                $itemsStmt->execute([':oid' => $ord['id']]);
                $ord['items'] = $itemsStmt->fetchAll();
            }
            return $orders;
        }

        return [];
    }
}
