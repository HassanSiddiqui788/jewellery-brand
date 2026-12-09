<?php

declare(strict_types=1);

use Core\Database\Connection;

/**
 * Phase 3 Migration: Create dedicated `admins` table for isolated admin authentication & RBAC.
 */
return [
    'up' => static function (\PDO $pdo, Connection $connection): void {
        $driver = $pdo->getAttribute(\PDO::ATTR_DRIVER_NAME);

        if ($driver === 'mysql') {
            $sql = <<<'SQL'
                CREATE TABLE IF NOT EXISTS `admins` (
                    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
                    `name` VARCHAR(120) NOT NULL,
                    `email` VARCHAR(191) NOT NULL,
                    `password_hash` VARCHAR(255) NOT NULL,
                    `role` VARCHAR(50) NOT NULL DEFAULT 'admin',
                    `status` ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
                    `last_login_at` DATETIME NULL DEFAULT NULL,
                    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
                    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                    PRIMARY KEY (`id`),
                    UNIQUE KEY `uq_admins_email` (`email`),
                    KEY `idx_admins_status_role` (`status`, `role`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            SQL;
        } else {
            $sql = <<<'SQL'
                CREATE TABLE IF NOT EXISTS admins (
                    id INTEGER PRIMARY KEY AUTOINCREMENT,
                    name VARCHAR(120) NOT NULL,
                    email VARCHAR(191) NOT NULL UNIQUE,
                    password_hash VARCHAR(255) NOT NULL,
                    role VARCHAR(50) NOT NULL DEFAULT 'admin',
                    status VARCHAR(20) NOT NULL DEFAULT 'active',
                    last_login_at DATETIME NULL DEFAULT NULL,
                    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
                )
            SQL;
        }

        $pdo->exec($sql);
    },

    'down' => static function (\PDO $pdo, Connection $connection): void {
        $pdo->exec('DROP TABLE IF EXISTS `admins`');
    },
];
