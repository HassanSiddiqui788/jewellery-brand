<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Admin;

/**
 * Prepared-statement repository for the `admins` table.
 */
final class AdminRepository extends BaseRepository
{
    public function tableExists(): bool
    {
        try {
            $driver = $this->connection->pdo()->getAttribute(\PDO::ATTR_DRIVER_NAME);
            if ($driver === 'mysql') {
                $row = $this->fetchOne("SHOW TABLES LIKE 'admins'");
                return $row !== null;
            }
            $row = $this->fetchOne("SELECT name FROM sqlite_master WHERE type='table' AND name='admins' LIMIT 1");
            return $row !== null;
        } catch (\Throwable) {
            return false;
        }
    }

    public function findByEmail(string $email): ?Admin
    {
        $normalized = strtolower(trim($email));
        if ($normalized === '') {
            return null;
        }

        $row = $this->fetchOne(
            'SELECT id, name, email, password_hash, role, status, last_login_at, created_at, updated_at
             FROM admins
             WHERE LOWER(email) = :email
             LIMIT 1',
            [':email' => $normalized]
        );

        return $row !== null ? Admin::fromArray($row) : null;
    }

    public function findById(int $id): ?Admin
    {
        if ($id <= 0) {
            return null;
        }

        $row = $this->fetchOne(
            'SELECT id, name, email, password_hash, role, status, last_login_at, created_at, updated_at
             FROM admins
             WHERE id = :id
             LIMIT 1',
            [':id' => $id]
        );

        return $row !== null ? Admin::fromArray($row) : null;
    }

    public function create(
        string $name,
        string $email,
        string $plainPassword,
        string $role = 'admin',
        string $status = 'active'
    ): Admin {
        $cleanName = trim($name);
        $cleanEmail = strtolower(trim($email));
        $cleanRole = strtolower(trim($role)) !== '' ? strtolower(trim($role)) : 'admin';
        $cleanStatus = strtolower(trim($status)) === 'inactive' ? 'inactive' : 'active';
        $hash = password_hash($plainPassword, PASSWORD_DEFAULT);

        $this->connection->execute(
            'INSERT INTO admins (name, email, password_hash, role, status)
             VALUES (:name, :email, :password_hash, :role, :status)',
            [
                ':name' => $cleanName,
                ':email' => $cleanEmail,
                ':password_hash' => $hash,
                ':role' => $cleanRole,
                ':status' => $cleanStatus,
            ]
        );

        $id = (int) $this->connection->lastInsertId();
        $created = $this->findById($id);
        if (!$created instanceof Admin) {
            throw new \RuntimeException('Failed to reload newly created admin record.');
        }

        return $created;
    }

    public function touchLastLogin(int $adminId): void
    {
        if ($adminId <= 0) {
            return;
        }

        $this->connection->execute(
            'UPDATE admins SET last_login_at = CURRENT_TIMESTAMP WHERE id = :id',
            [':id' => $adminId]
        );
    }

    public function updateStatus(int $adminId, string $status): void
    {
        $cleanStatus = strtolower(trim($status)) === 'inactive' ? 'inactive' : 'active';
        $this->connection->execute(
            'UPDATE admins SET status = :status WHERE id = :id',
            [':status' => $cleanStatus, ':id' => $adminId]
        );
    }
}
