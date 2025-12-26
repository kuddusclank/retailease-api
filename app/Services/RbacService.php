<?php

namespace App\Services;

use App\Enums\UserRole;

class RbacService
{
    /**
     * Check if a user's role has the required permission.
     * For now, permission = role match or admin (admin can do everything).
     */
    public static function hasPermission(string $userRole, string $requiredRole): bool
    {
        // Admins have all permissions
        if ($userRole === UserRole::ADMIN->value) {
            return true;
        }

        // Check if the user's role matches the required role
        return $userRole === $requiredRole;
    }
}
