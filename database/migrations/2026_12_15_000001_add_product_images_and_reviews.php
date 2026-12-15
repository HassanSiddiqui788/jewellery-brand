<?php

declare(strict_types=1);

use Core\Database\Connection;

/**
 * Dynamic Product Management Migration:
 * - Adds `is_featured` flag on `products` (non-destructive)
 * - Creates `product_images` for multi-image galleries per product
 * - Creates `product_reviews` for genuine customer ratings & moderated reviews
 * - Safely backfills `product_images` for existing catalog products without altering `products`
 */
return [
    'up' => static function (\PDO $pdo, Connection $connection): void {
        $driver = $pdo->getAttribute(\PDO::ATTR_DRIVER_NAME);

        if ($driver === 'mysql') {
            // 1. Add `is_featured` column to `products` if not already present
            $colCheck = $pdo->query("SHOW COLUMNS FROM `products` LIKE 'is_featured'")->fetch();
            if (!$colCheck) {
                $pdo->exec('ALTER TABLE `products` ADD COLUMN `is_featured` TINYINT(1) NOT NULL DEFAULT 0 AFTER `status`');
            }
            $idxCheck = $pdo->query("SHOW INDEX FROM `products` WHERE Key_name = 'idx_products_featured_status'")->fetch();
            if (!$idxCheck) {
                $pdo->exec('CREATE INDEX `idx_products_featured_status` ON `products` (`is_featured`, `status`, `id` DESC)');
            }

            // 2. Create `product_images` table
            $pdo->exec(<<<'SQL'
                CREATE TABLE IF NOT EXISTS `product_images` (
                    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
                    `product_id` INT UNSIGNED NOT NULL,
                    `image_path` VARCHAR(255) NOT NULL,
                    `is_main` TINYINT(1) NOT NULL DEFAULT 0,
                    `sort_order` INT UNSIGNED NOT NULL DEFAULT 0,
                    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
                    PRIMARY KEY (`id`),
                    KEY `idx_pi_product_order` (`product_id`, `is_main` DESC, `sort_order` ASC, `id` ASC),
                    CONSTRAINT `fk_product_images_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            SQL);

            // 3. Create `product_reviews` table (genuine customer-submitted reviews only)
            $pdo->exec(<<<'SQL'
                CREATE TABLE IF NOT EXISTS `product_reviews` (
                    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
                    `product_id` INT UNSIGNED NOT NULL,
                    `reviewer_name` VARCHAR(120) NOT NULL,
                    `reviewer_email` VARCHAR(191) NULL DEFAULT NULL,
                    `rating` TINYINT UNSIGNED NOT NULL,
                    `review_title` VARCHAR(180) NULL DEFAULT NULL,
                    `review_text` TEXT NOT NULL,
                    `status` ENUM('approved', 'pending', 'rejected') NOT NULL DEFAULT 'approved',
                    `ip_hash` VARCHAR(64) NULL DEFAULT NULL,
                    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
                    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                    PRIMARY KEY (`id`),
                    KEY `idx_pr_product_status` (`product_id`, `status`, `created_at` DESC),
                    KEY `idx_pr_status_created` (`status`, `created_at` DESC),
                    CONSTRAINT `fk_product_reviews_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            SQL);
        } else {
            $cols = $pdo->query("PRAGMA table_info('products')")->fetchAll(\PDO::FETCH_COLUMN, 1);
            if (!in_array('is_featured', $cols, true)) {
                $pdo->exec('ALTER TABLE products ADD COLUMN is_featured INTEGER NOT NULL DEFAULT 0');
            }
            $pdo->exec(<<<'SQL'
                CREATE TABLE IF NOT EXISTS product_images (
                    id INTEGER PRIMARY KEY AUTOINCREMENT,
                    product_id INTEGER NOT NULL,
                    image_path VARCHAR(255) NOT NULL,
                    is_main INTEGER NOT NULL DEFAULT 0,
                    sort_order INTEGER NOT NULL DEFAULT 0,
                    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
                )
            SQL);
            $pdo->exec(<<<'SQL'
                CREATE TABLE IF NOT EXISTS product_reviews (
                    id INTEGER PRIMARY KEY AUTOINCREMENT,
                    product_id INTEGER NOT NULL,
                    reviewer_name VARCHAR(120) NOT NULL,
                    reviewer_email VARCHAR(191) NULL DEFAULT NULL,
                    rating INTEGER NOT NULL,
                    review_title VARCHAR(180) NULL DEFAULT NULL,
                    review_text TEXT NOT NULL,
                    status VARCHAR(20) NOT NULL DEFAULT 'approved',
                    ip_hash VARCHAR(64) NULL DEFAULT NULL,
                    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
                )
            SQL);
        }

        // 4. Non-destructive backfill of `product_images` from existing products & uploaded gallery config
        $demoConfigFile = dirname(__DIR__, 2) . '/config/demo_product_images.php';
        $galleryConfig = is_file($demoConfigFile) ? (array) (require $demoConfigFile)['gallery_by_slug'] : [];

        $existingProds = $pdo->query('SELECT id, product_slug, main_image FROM products ORDER BY id')->fetchAll(\PDO::FETCH_ASSOC);
        $cntStmt = $pdo->prepare('SELECT COUNT(*) FROM product_images WHERE product_id = :pid');
        $insStmt = $pdo->prepare('INSERT INTO product_images (product_id, image_path, is_main, sort_order) VALUES (:pid, :path, :is_main, :sort_order)');

        foreach ($existingProds as $prod) {
            $pid = (int) $prod['id'];
            $cntStmt->execute([':pid' => $pid]);
            if ((int) $cntStmt->fetchColumn() > 0) {
                continue;
            }

            $paths = [];
            $mainImg = trim((string) ($prod['main_image'] ?? ''));
            if ($mainImg !== '' && strpos($mainImg, 'assets/images/uploads/') === 0) {
                $paths[] = $mainImg;
            }

            $slugKey = strtolower((string) ($prod['product_slug'] ?? ''));
            if ($slugKey !== '' && !empty($galleryConfig[$slugKey]) && is_array($galleryConfig[$slugKey])) {
                foreach ($galleryConfig[$slugKey] as $gPath) {
                    $cleanG = ltrim((string) $gPath, '/');
                    if (strpos($cleanG, 'assets/images/uploads/') === 0 && !in_array($cleanG, $paths, true)) {
                        $paths[] = $cleanG;
                    }
                }
            }

            foreach ($paths as $idx => $pPath) {
                $insStmt->execute([
                    ':pid'        => $pid,
                    ':path'       => $pPath,
                    ':is_main'    => ($idx === 0 ? 1 : 0),
                    ':sort_order' => $idx,
                ]);
            }
        }
    },

    'down' => static function (\PDO $pdo, Connection $connection): void {
        // Guarded rollback (not executed automatically)
        $pdo->exec('DROP TABLE IF EXISTS `product_reviews`');
        $pdo->exec('DROP TABLE IF EXISTS `product_images`');
    },
];
