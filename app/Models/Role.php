<?php

namespace App\Models;

use Illuminate\Support\Collection;

class Role
{
    public const ROLES = [
        'admin' => 'Administrador',
        'cajero' => 'Cajero',
        'empresa' => 'Empresa',
        'usuario' => 'Usuario',
        'estudiante' => 'Estudiante',
    ];

    public const DEFAULT_PERMISSIONS = [
        'admin' => [
            // Admin tiene todos los permisos
        ],
        'cajero' => [
            'sales.view',
            'sales.create',
            'sales.edit',
            'products.view',
            'customers.view',
            'customers.create',
            'invoices.view',
            'invoices.create',
            'reports.view',
        ],
        'empresa' => [
            'products.view',
            'products.create',
            'categories.view',
            'suppliers.view',
            'reports.view',
            'companies.view',
            'companies.edit',
        ],
        'usuario' => [
            'products.view',
            'categories.view',
        ],
        'estudiante' => [
            'products.view',
        ],
    ];

    public static function all(): array
    {
        return self::ROLES;
    }

    public static function label(string $role): string
    {
        return self::ROLES[$role] ?? ucfirst($role);
    }

    public static function defaultPermissions(string $role): array
    {
        return self::DEFAULT_PERMISSIONS[$role] ?? [];
    }

    public static function badgeClass(string $role): string
    {
        return match($role) {
            'admin' => 'danger',
            'cajero' => 'warning text-dark',
            'empresa' => 'success',
            'usuario' => 'primary',
            'estudiante' => 'info text-dark',
            default => 'secondary',
        };
    }
}