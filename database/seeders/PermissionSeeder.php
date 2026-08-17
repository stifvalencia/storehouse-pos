<?php

namespace Database\Seeders;

use App\Models\Permission;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            // ── Productos ──────────────────────────────────────────────
            ['name' => 'products.view',        'label' => 'Ver productos',              'group' => 'productos'],
            ['name' => 'products.create',      'label' => 'Crear productos',            'group' => 'productos'],
            ['name' => 'products.edit',        'label' => 'Editar productos',           'group' => 'productos'],
            ['name' => 'products.delete',      'label' => 'Eliminar productos',         'group' => 'productos'],
            ['name' => 'products.stock',       'label' => 'Gestionar stock',            'group' => 'productos'],

            // ── Categorías ─────────────────────────────────────────────
            ['name' => 'categories.view',      'label' => 'Ver categorías',             'group' => 'categorias'],
            ['name' => 'categories.create',    'label' => 'Crear categorías',           'group' => 'categorias'],
            ['name' => 'categories.edit',      'label' => 'Editar categorías',          'group' => 'categorias'],
            ['name' => 'categories.delete',    'label' => 'Eliminar categorías',        'group' => 'categorias'],

            // ── Clientes ───────────────────────────────────────────────
            ['name' => 'customers.view',       'label' => 'Ver clientes',               'group' => 'clientes'],
            ['name' => 'customers.create',     'label' => 'Crear clientes',             'group' => 'clientes'],
            ['name' => 'customers.edit',       'label' => 'Editar clientes',            'group' => 'clientes'],
            ['name' => 'customers.delete',     'label' => 'Eliminar clientes',          'group' => 'clientes'],

            // ── Proveedores ────────────────────────────────────────────
            ['name' => 'suppliers.view',       'label' => 'Ver proveedores',            'group' => 'proveedores'],
            ['name' => 'suppliers.create',     'label' => 'Crear proveedores',          'group' => 'proveedores'],
            ['name' => 'suppliers.edit',       'label' => 'Editar proveedores',         'group' => 'proveedores'],
            ['name' => 'suppliers.delete',     'label' => 'Eliminar proveedores',       'group' => 'proveedores'],

            // ── Ventas / Caja ──────────────────────────────────────────
            ['name' => 'sales.view',           'label' => 'Ver ventas',                 'group' => 'ventas'],
            ['name' => 'sales.create',         'label' => 'Crear ventas (POS)',         'group' => 'ventas'],
            ['name' => 'sales.edit',           'label' => 'Editar ventas',              'group' => 'ventas'],
            ['name' => 'sales.delete',         'label' => 'Anular ventas',              'group' => 'ventas'],
            ['name' => 'sales.cashier',        'label' => 'Acceso a caja (POS)',        'group' => 'ventas'],

            // ── Facturas ───────────────────────────────────────────────
            ['name' => 'invoices.view',        'label' => 'Ver facturas',               'group' => 'facturas'],
            ['name' => 'invoices.create',      'label' => 'Generar facturas',           'group' => 'facturas'],
            ['name' => 'invoices.edit',        'label' => 'Editar facturas',            'group' => 'facturas'],
            ['name' => 'invoices.delete',      'label' => 'Anular facturas',            'group' => 'facturas'],
            ['name' => 'invoices.print',       'label' => 'Imprimir facturas',          'group' => 'facturas'],

            // ── Notas de Crédito ───────────────────────────────────────
            ['name' => 'credit_notes.view',    'label' => 'Ver notas de crédito',       'group' => 'notas_credito'],
            ['name' => 'credit_notes.create',  'label' => 'Crear notas de crédito',     'group' => 'notas_credito'],

            // ── Movimientos de Caja ────────────────────────────────────
            ['name' => 'cash_movements.view',  'label' => 'Ver movimientos de caja',    'group' => 'caja'],
            ['name' => 'cash_movements.create','label' => 'Registrar movimientos',      'group' => 'caja'],
            ['name' => 'cash_movements.delete','label' => 'Anular movimientos',         'group' => 'caja'],

            // ── Apertura/Cierre de Caja ────────────────────────────────
            ['name' => 'cash_register.open',   'label' => 'Abrir caja',                 'group' => 'caja'],
            ['name' => 'cash_register.close',  'label' => 'Cerrar caja',                'group' => 'caja'],
            ['name' => 'cash_register.view',   'label' => 'Ver historial de cajas',     'group' => 'caja'],

            // ── Reportes ───────────────────────────────────────────────
            ['name' => 'reports.view',         'label' => 'Ver reportes',               'group' => 'reportes'],
            ['name' => 'reports.create',       'label' => 'Crear reportes',             'group' => 'reportes'],
            ['name' => 'reports.export',       'label' => 'Exportar reportes',          'group' => 'reportes'],

            // ── Empresas ───────────────────────────────────────────────
            ['name' => 'companies.view',       'label' => 'Ver empresas',               'group' => 'empresas'],
            ['name' => 'companies.create',     'label' => 'Crear empresas',             'group' => 'empresas'],
            ['name' => 'companies.edit',       'label' => 'Editar empresas',            'group' => 'empresas'],
            ['name' => 'companies.delete',     'label' => 'Eliminar empresas',          'group' => 'empresas'],

            // ── Usuarios ───────────────────────────────────────────────
            ['name' => 'users.view',           'label' => 'Ver usuarios',               'group' => 'usuarios'],
            ['name' => 'users.create',         'label' => 'Crear usuarios',             'group' => 'usuarios'],
            ['name' => 'users.edit',           'label' => 'Editar usuarios',            'group' => 'usuarios'],
            ['name' => 'users.delete',         'label' => 'Eliminar usuarios',          'group' => 'usuarios'],
            ['name' => 'users.assign_roles',   'label' => 'Asignar roles',              'group' => 'usuarios'],

            // ── Permisos ───────────────────────────────────────────────
            ['name' => 'permissions.view',     'label' => 'Ver permisos',               'group' => 'permisos'],
            ['name' => 'permissions.create',   'label' => 'Crear permisos',             'group' => 'permisos'],
            ['name' => 'permissions.edit',     'label' => 'Editar permisos',            'group' => 'permisos'],
            ['name' => 'permissions.delete',   'label' => 'Eliminar permisos',          'group' => 'permisos'],
            ['name' => 'permissions.matrix',   'label' => 'Gestionar matriz de roles',  'group' => 'permisos'],

            // ── Personas ───────────────────────────────────────────────
            ['name' => 'persons.view',         'label' => 'Ver personas',               'group' => 'personas'],
            ['name' => 'persons.create',       'label' => 'Crear personas',             'group' => 'personas'],
            ['name' => 'persons.edit',         'label' => 'Editar personas',            'group' => 'personas'],
            ['name' => 'persons.delete',       'label' => 'Eliminar personas',          'group' => 'personas'],

            // ── Configuración ──────────────────────────────────────────
            ['name' => 'settings.view',        'label' => 'Ver configuración',          'group' => 'configuracion'],
            ['name' => 'settings.edit',        'label' => 'Editar configuración',       'group' => 'configuracion'],
        ];

        foreach ($permissions as $perm) {
            Permission::firstOrCreate(
                ['name' => $perm['name']],
                $perm
            );
        }

        }
}