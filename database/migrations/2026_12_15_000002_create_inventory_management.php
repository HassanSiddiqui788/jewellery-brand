<?php

declare(strict_types=1);

use Core\Database\Connection;

/**
 * Inventory & Stock Management Migration:
 * - Adds `sku`, `low_stock_threshold`, `is_available`, `updated_stock_at` to `products`
 * - Adds `stock_deducted`, `stock_deducted_at`, `stock_restored_at`, `idempotency_key` to `orders`
 * - Creates `inventory_movements` audit table
 * - Safely backfills default SKU (`JW-<id>`) for existing products without altering prices or stock
 */
return [
    'up' => static function (\PDO $pdo, Connection $connection): void {
        $driver = $pdo->getAttribute(\PDO::ATTR_DRIVER_NAME);

        if ($driver === 'mysql') {
            $addCol = static function (string $table, string $col, string $def) use ($pdo): void {
                $exists = $pdo->query("SHOW COLUMNS FROM `{$table}` LIKE " . $pdo->quote($col))->fetch();
                if (!$exists) {
                    $pdo->exec("ALTER TABLE `{$table}` ADD COLUMN {$def}");
                }
            };

            $addIdx = static function (string $table, string $idxName, string $sql) use ($pdo): void {
                $exists = $pdo->query("SHOW INDEX FROM `{$table}` WHERE Key_name = " . $pdo->quote($idxName))->fetch();
                if (!$exists) {
                    $pdo->exec($sql);
                }
            };

            // 1. Extend `products`
            $addCol('products', 'sku', '`sku` VARCHAR(64) NULL DEFAULT NULL AFTER `product_slug`');
            $addCol('products', 'low_stock_threshold', '`low_stock_threshold` INT UNSIGNED NOT NULL DEFAULT 5 AFTER `stock_quantity`');
            $addCol('products', 'is_available', '`is_available` TINYINT(1) NOT NULL DEFAULT 1 AFTER `status`');
            $addCol('products', 'updated_stock_at', '`updated_stock_at` TIMESTAMP NULL DEFAULT NULL AFTER `updated_at`');

            // Backfill unique SKUs cleanly before creating unique index
            $pdo->exec("UPDATE `products` SET `sku` = CONCAT('JW-', `id`) WHERE `sku` IS NULL OR `sku` = ''");

            $addIdx('products', 'uq_products_sku', 'CREATE UNIQUE INDEX `uq_products_sku` ON `products` (`sku`)');
            $addIdx('products', 'idx_products_stock_avail', 'CREATE INDEX `idx_products_stock_avail` ON `products` (`status`, `is_available`, `stock_quantity`)');

            // 2. Extend `orders` (create first if needed in fresh env)
            $ordersExists = $pdo->query("SHOW TABLES LIKE 'orders'")->fetch();
            if ($ordersExists) {
                $addCol('orders', 'stock_deducted', '`stock_deducted` TINYINT(1) NOT NULL DEFAULT 0 AFTER `order_status`');
                $addCol('orders', 'stock_deducted_at', '`stock_deducted_at` TIMESTAMP NULL DEFAULT NULL AFTER `stock_deducted`');
                $addCol('orders', 'stock_restored_at', '`stock_restored_at` TIMESTAMP NULL DEFAULT NULL AFTER `stock_deducted_at`');
                $addCol('orders', 'idempotency_key', '`idempotency_key` VARCHAR(64) NULL DEFAULT NULL AFTER `notes`');
                $addIdx('orders', 'uq_orders_idempotency', 'CREATE UNIQUE INDEX `uq_orders_idempotency` ON `orders` (`idempotency_key`)');
            }

            // 3. Create `inventory_movements` history table
            $pdo->exec(<<<'SQL'
                CREATE TABLE IF NOT EXISTS `inventory_movements` (
                    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
                    `product_id` INT UNSIGNED NOT NULL,
                    `product_name` VARCHAR(200) NOT NULL,
                    `sku` VARCHAR(64) NULL DEFAULT NULL,
                    `previous_stock` INT NOT NULL,
                    `new_stock` INT NOT NULL,
                    `quantity_changed` INT NOT NULL,
                    `movement_type` ENUM('manual', 'sale', 'cancel_restore', 'payment_failed_restore', 'initial') NOT NULL DEFAULT 'manual',
                    `reason` VARCHAR(255) NOT NULL,
                    `actor_name` VARCHAR(120) NOT NULL DEFAULT 'System',
                    `admin_id` INT UNSIGNED NULL DEFAULT NULL,
                    `order_id` INT NULL DEFAULT NULL,
                    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
                    PRIMARY KEY (`id`),
                    KEY `idx_inv_product_created` (`product_id`, `created_at` DESC, `id` DESC),
                    KEY `idx_inv_created` (`created_at` DESC, `id` DESC),
                    CONSTRAINT `fk_inv_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            SQL);
        } else {
            $pCols = $pdo->query("PRAGMA table_info('products')")->fetchAll(\PDO::FETCH_COLUMN, 1);
            if (!in_array('sku', $pCols, true)) {
                $pdo->exec('ALTER TABLE products ADD COLUMN sku TEXT NULL');
                $pdo->exec("UPDATE products SET sku = 'JW-' || id WHERE sku IS NULL OR sku = ''");
            }
            if (!in_array('low_stock_threshold', $pCols, true)) {
                $pdo->exec('ALTER TABLE products ADD COLUMN low_stock_threshold INTEGER NOT NULL DEFAULT 5');
            }
            if (!in_array('is_available', $pCols, true)) {
                $pdo->exec('ALTER TABLE products ADD COLUMN is_available INTEGER NOT NULL DEFAULT 1');
            }
            if (!in_array('updated_stock_at', $pCols, true)) {
                $pdo->exec('ALTER TABLE products ADD COLUMN updated_stock_at DATETIME NULL');
            }

            $pdo->exec(<<<'SQL'
                CREATE TABLE IF NOT EXISTS inventory_movements (
                    id INTEGER PRIMARY KEY AUTOINCREMENT,
                    product_id INTEGER NOT NULL,
                    product_name TEXT NOT NULL,
                    sku TEXT NULL,
                    previous_stock INTEGER NOT NULL,
                    new_stock INTEGER NOT NULL,
                    quantity_changed INTEGER NOT NULL,
                    movement_type TEXT NOT NULL DEFAULT 'manual',
                    reason TEXT NOT NULL,
                    actor_name TEXT NOT NULL DEFAULT 'System',
                    admin_id INTEGER NULL,
                    order_id INTEGER NULL,
                    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
                )
            SQL);
        }
    },

    'down' => static function (\PDO $pdo): void {
        // Non-destructive down policy preserves catalog and order history
        $driver = $pdo->getAttribute(\PDO::ATTR_DRIVER_NAME);
        if ($driver === 'mysql') {
            $pdo->exec('DROP TABLE IF EXISTS `inventory_movements`');
        }
    },
];
