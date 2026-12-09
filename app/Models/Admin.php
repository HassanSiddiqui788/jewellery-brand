<?php

declare(strict_types=1);

namespace App\Models;

/**
 * Pure Admin domain model (never exposes password hashes in public serialization).
 */
final class Admin
{
    public function __construct(
        public readonly int $id,
        public readonly string $name,
        public readonly string $email,
        public readonly string $passwordHash,
        public readonly string $role = 'admin',
        public readonly string $status = 'active',
        public readonly ?string $lastLoginAt = null,
        public readonly ?string $createdAt = null,
        public readonly ?string $updatedAt = null
    ) {
    }

    /**
     * @param array<string, mixed> $row
     */
    public static function fromArray(array $row): self
    {
        return new self(
            id: (int) ($row['id'] ?? 0),
            name: (string) ($row['name'] ?? ''),
            email: (string) ($row['email'] ?? ''),
            passwordHash: (string) ($row['password_hash'] ?? ''),
            role: (string) ($row['role'] ?? 'admin'),
            status: (string) ($row['status'] ?? 'active'),
            lastLoginAt: isset($row['last_login_at']) ? (string) $row['last_login_at'] : null,
            createdAt: isset($row['created_at']) ? (string) $row['created_at'] : null,
            updatedAt: isset($row['updated_at']) ? (string) $row['updated_at'] : null,
        );
    }

    public function isActive(): bool
    {
        return strtolower(trim($this->status)) === 'active';
    }

    public function hasRole(string $role): bool
    {
        return strtolower(trim($this->role)) === strtolower(trim($role));
    }

    public function initials(): string
    {
        $parts = preg_split('/\s+/', trim($this->name)) ?: [];
        $initials = '';
        foreach ($parts as $part) {
            if ($part !== '') {
                $initials .= mb_strtoupper(mb_substr($part, 0, 1, 'UTF-8'), 'UTF-8');
            }
            if (mb_strlen($initials, 'UTF-8') >= 2) {
                break;
            }
        }
        return $initials !== '' ? $initials : 'AD';
    }

    /**
     * Safe array representation excluding password_hash.
     *
     * @return array<string, mixed>
     */
    public function toSafeArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'role' => $this->role,
            'status' => $this->status,
            'last_login_at' => $this->lastLoginAt,
            'created_at' => $this->createdAt,
            'updated_at' => $this->updatedAt,
        ];
    }
}
