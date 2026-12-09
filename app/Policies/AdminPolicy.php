<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Admin;

/**
 * Role-Based Access Control (RBAC) policy for Admin Panel authorization.
 */
final class AdminPolicy implements PolicyInterface
{
    /**
     * Roles permitted to access the Admin Panel and their granted abilities.
     *
     * @var array<string, list<string>>
     */
    private const ROLE_ABILITIES = [
        'super_admin' => ['*'],
        'admin' => [
            'admin.access',
            'dashboard.view',
            'products.manage',
            'categories.manage',
            'orders.manage',
            'customers.view',
            'inventory.manage',
            'messages.manage',
            'settings.manage',
        ],
    ];

    /**
     * Evaluates whether an admin is authorized for a given ability and/or role constraint.
     *
     * @param array<string, mixed> $context Supported: ['required_roles' => list<string>]
     */
    public function allows(string $ability, mixed $subject = null, array $context = []): bool
    {
        if (!$subject instanceof Admin) {
            return false;
        }

        // Inactive admins are strictly denied regardless of role
        if (!$subject->isActive()) {
            return false;
        }

        $role = strtolower(trim($subject->role));
        if ($role === '' || !isset(self::ROLE_ABILITIES[$role])) {
            return false;
        }

        if (!empty($context['required_roles'])) {
            $required = array_map(
                static fn (mixed $r): string => strtolower(trim((string) $r)),
                (array) $context['required_roles']
            );
            if (!in_array($role, $required, true)) {
                return false;
            }
        }

        $granted = self::ROLE_ABILITIES[$role];
        if (in_array('*', $granted, true)) {
            return true;
        }

        return in_array($ability, $granted, true);
    }

    /**
     * @return list<string>
     */
    public static function allowedPanelRoles(): array
    {
        return array_keys(self::ROLE_ABILITIES);
    }
}
