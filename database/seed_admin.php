#!/usr/bin/env php
<?php

declare(strict_types=1);

/**
 * Repeatable Initial Admin Seeder (CLI-only)
 * Usage: php database/seed_admin.php
 *
 * Security guarantees:
 * - Refuses HTTP/web execution (403 Forbidden).
 * - Creates initial local dev admin ONLY if it does not already exist.
 * - Never creates duplicates and never overwrites an existing admin's password.
 * - Uses password_hash() with PASSWORD_DEFAULT.
 */
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Forbidden: This setup script may only be executed from CLI.');
}

/** @var \Core\Application $app */
$app = require dirname(__DIR__) . '/bootstrap/app.php';

use App\Repositories\AdminRepository;
use Core\Database\Connection;

$initialName = 'Studio Director';
$initialEmail = 'admin@admin.com';
$initialPassword = 'admin123';
$initialRole = 'admin';
$initialStatus = 'active';

try {
    /** @var Connection $connection */
    $connection = $app->make(Connection::class);
    $repo = new AdminRepository($connection);

    if (!$repo->tableExists()) {
        fwrite(STDERR, "ERROR: `admins` table does not exist yet. Run `php database/migrate.php up` first.\n");
        exit(1);
    }

    $existing = $repo->findByEmail($initialEmail);
    if ($existing !== null) {
        echo sprintf(
            "[SKIPPED] Admin account already exists (ID: %d, Email: %s, Role: %s, Status: %s). Existing password was NOT overwritten.\n",
            $existing->id,
            $existing->email,
            $existing->role,
            $existing->status
        );
        exit(0);
    }

    $admin = $repo->create(
        name: $initialName,
        email: $initialEmail,
        plainPassword: $initialPassword,
        role: $initialRole,
        status: $initialStatus
    );

    echo sprintf(
        "[SUCCESS] Initial admin account created (ID: %d, Email: %s, Role: %s, Status: %s).\n",
        $admin->id,
        $admin->email,
        $admin->role,
        $admin->status
    );
    exit(0);
} catch (\Throwable $e) {
    $app->logger()->exception($e, ['cli_script' => 'seed_admin']);
    fwrite(STDERR, '[ERROR] Admin seeder failed: ' . $e->getMessage() . PHP_EOL);
    exit(1);
}
