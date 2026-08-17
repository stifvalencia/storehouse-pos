<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use App\Models\Venta;
use App\Models\VentaDetalle;
use App\Models\Factura;
use App\Models\FacturaDetalle;
use App\Models\categories;
use App\Models\companies;
use App\Models\customers;
use App\Models\suppliers;
use App\Models\persons;
use App\Models\products;
use App\Models\invoices;
use App\Models\reports;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            PermissionSeeder::class,
        ]);

        // ── Users (4) ──
        User::create(['name' => 'Administrador', 'email' => 'admin@storehouse.com', 'password' => Hash::make('admin1234'), 'type' => 'admin', 'role' => 'admin']);
        User::create(['name' => 'Juan Usuario', 'email' => 'usuario@storehouse.com', 'password' => Hash::make('usuario1234'), 'type' => 'usuario', 'role' => 'usuario']);
        User::create(['name' => 'Empresa Test', 'email' => 'empresa@storehouse.com', 'password' => Hash::make('empresa1234'), 'type' => 'empresa', 'role' => 'empresa']);
        User::create(['name' => 'Cajero Test', 'email' => 'cajero@storehouse.com', 'password' => Hash::make('cajero1234'), 'type' => 'usuario', 'role' => 'cajero']);

        $rolesDefault = [
            'cajero' => ['sales.view','sales.create','sales.edit','products.view','customers.view','customers.create','invoices.view','invoices.create','reports.view'],
            'empresa' => ['products.view','products.create','categories.view','suppliers.view','reports.view','companies.view','companies.edit'],
            'usuario' => ['products.view','categories.view'],
            'estudiante' => ['products.view'],
        ];
        foreach (User::where('role', '!=', 'admin')->get() as $user) {
            $permNames = $rolesDefault[$user->role] ?? [];
            $permIds = Permission::whereIn('name', $permNames)->pluck('id')->toArray();
            $user->permissions()->sync($permIds);
        }

        // ── Categories (5) ──
        categories::create(['name' => 'Electrónicos', 'state' => 'active']);
        categories::create(['name' => 'Ropa y Accesorios', 'state' => 'active']);
        categories::create(['name' => 'Hogar y Muebles', 'state' => 'active']);
        categories::create(['name' => 'Alimentos y Bebidas', 'state' => 'active']);
        categories::create(['name' => 'Salud y Belleza', 'state' => 'active']);

        // ── Companies (5) ──
        companies::create(['name' => 'Storehouse', 'nit' => '900123456-7', 'address' => 'Cra 50 #10-20, Bogotá', 'phone' => '6012345678', 'email' => 'info@storehouse.com', 'city' => 'Bogotá', 'logo' => '']);
        companies::create(['name' => 'ModaExpress Ltda.', 'nit' => '800234567-8', 'address' => 'Cll 80 #15-30, Medellín', 'phone' => '6045678901', 'email' => 'ventas@modaexpress.com', 'city' => 'Medellín', 'logo' => '']);
        companies::create(['name' => 'HogarTotal S.A.', 'nit' => '700345678-9', 'address' => 'Av 68 #45-60, Cali', 'phone' => '6023456789', 'email' => 'contacto@hogartotal.com', 'city' => 'Cali', 'logo' => '']);
        companies::create(['name' => 'Alimentos del Valle', 'nit' => '600456789-0', 'address' => 'Cra 30 #22-15, Barranquilla', 'phone' => '6056789012', 'email' => 'pedidos@alimentosvalle.com', 'city' => 'Barranquilla', 'logo' => '']);
        companies::create(['name' => 'BellezaPlus S.A.S.', 'nit' => '500567890-1', 'address' => 'Cll 100 #8-50, Bucaramanga', 'phone' => '6078901234', 'email' => 'info@bellezaplus.com', 'city' => 'Bucaramanga', 'logo' => '']);

        // El usuario empresa se vincula a Storehouse (creada arriba, id 1)
        User::where('email', 'empresa@storehouse.com')->update(['company_id' => 1]);

        // ── Customers (5) ──
        customers::create(['name' => 'Carlos López', 'document_type' => 'CC', 'document' => '1012345678', 'email' => 'carlos.lopez@email.com', 'phone' => '3101234567', 'address' => 'Cll 10 #5-30', 'photo' => null, 'quota' => '500000']);
        customers::create(['name' => 'María García', 'document_type' => 'CC', 'document' => '1023456789', 'email' => 'maria.garcia@email.com', 'phone' => '3202345678', 'address' => 'Cra 15 #8-45', 'photo' => null, 'quota' => '300000']);
        customers::create(['name' => 'Pedro Martínez', 'document_type' => 'CC', 'document' => '1034567890', 'email' => 'pedro.martinez@email.com', 'phone' => '3003456789', 'address' => 'Av 30 #12-60', 'photo' => null, 'quota' => '800000']);
        customers::create(['name' => 'Ana Rodríguez', 'document_type' => 'CC', 'document' => '1045678901', 'email' => 'ana.rodriguez@email.com', 'phone' => '3154567890', 'address' => 'Cll 50 #20-10', 'photo' => null, 'quota' => '200000']);
        customers::create(['name' => 'Luis Hernández', 'document_type' => 'CC', 'document' => '1056789012', 'email' => 'luis.hernandez@email.com', 'phone' => '3175678901', 'address' => 'Cra 25 #35-70', 'photo' => null, 'quota' => '1000000']);

        // ── Suppliers (5) ──
        suppliers::create(['name' => 'Distribuidora XYZ', 'email' => 'ventas@distxyz.com', 'company_email' => 'info@distxyz.com', 'phone' => '6011111111', 'company_phone' => '6011111112', 'product' => 'Electrónicos', 'photo' => null, 'company' => 'Distribuidora XYZ S.A.S.']);
        suppliers::create(['name' => 'Textiles del Sur', 'email' => 'pedidos@textilessur.com', 'company_email' => 'contacto@textilessur.com', 'phone' => '6022222222', 'company_phone' => '6022222223', 'product' => 'Telas', 'photo' => null, 'company' => 'Textiles del Sur Ltda.']);
        suppliers::create(['name' => 'Maderas y Más', 'email' => 'ventas@maderasymas.com', 'company_email' => 'info@maderasymas.com', 'phone' => '6033333333', 'company_phone' => '6033333334', 'product' => 'Madera', 'photo' => null, 'company' => 'Maderas y Más S.A.']);
        suppliers::create(['name' => 'Alimentos Gourmet', 'email' => 'pedidos@alimentosgourmet.com', 'company_email' => 'contacto@alimentosgourmet.com', 'phone' => '6044444444', 'company_phone' => '6044444445', 'product' => 'Alimentos', 'photo' => null, 'company' => 'Alimentos Gourmet S.A.S.']);
        suppliers::create(['name' => 'Cosméticos del Norte', 'email' => 'ventas@cosmeticosnorte.com', 'company_email' => 'info@cosmeticosnorte.com', 'phone' => '6055555555', 'company_phone' => '6055555556', 'product' => 'Cosméticos', 'photo' => null, 'company' => 'Cosméticos del Norte Ltda.']);

        // ── Persons (5) ──
        persons::create(['last_name' => 'González', 'age' => 30, 'email' => 'juan.gonzalez@email.com', 'phone' => '3101112233']);
        persons::create(['last_name' => 'Pérez', 'age' => 25, 'email' => 'ana.perez@email.com', 'phone' => '3202223344']);
        persons::create(['last_name' => 'Rojas', 'age' => 35, 'email' => 'carlos.rojas@email.com', 'phone' => '3003334455']);
        persons::create(['last_name' => 'Díaz', 'age' => 28, 'email' => 'laura.diaz@email.com', 'phone' => '3154445566']);
        persons::create(['last_name' => 'Torres', 'age' => 40, 'email' => 'pedro.torres@email.com', 'phone' => '3175556677']);

        // ── Products (5) ──
        products::create(['name' => 'Laptop HP ProBook', 'category' => 'Electrónicos', 'price' => '2500000', 'cost' => '1800000', 'stock' => '15', 'supplier' => 'Distribuidora XYZ', 'barcode' => '7701234567897', 'photo' => null, 'unit_of_measurement' => 'unidad', 'company_id' => 1]);
        products::create(['name' => 'Camiseta Algodón Premium', 'category' => 'Ropa y Accesorios', 'price' => '65000', 'cost' => '35000', 'stock' => '50', 'supplier' => 'Textiles del Sur', 'barcode' => '7701234567996', 'photo' => null, 'unit_of_measurement' => 'unidad', 'company_id' => 2]);
        products::create(['name' => 'Silla Escritorio Ergonómica', 'category' => 'Hogar y Muebles', 'price' => '450000', 'cost' => '280000', 'stock' => '20', 'supplier' => 'Maderas y Más', 'barcode' => '7701234568016', 'photo' => null, 'unit_of_measurement' => 'unidad', 'company_id' => 3]);
        products::create(['name' => 'Café Orgánico 500g', 'category' => 'Alimentos y Bebidas', 'price' => '28000', 'cost' => '15000', 'stock' => '100', 'supplier' => 'Alimentos Gourmet', 'barcode' => '7701234568122', 'photo' => null, 'unit_of_measurement' => 'libra', 'company_id' => 4]);
        products::create(['name' => 'Shampoo Keratina 400ml', 'category' => 'Salud y Belleza', 'price' => '35000', 'cost' => '18000', 'stock' => '80', 'supplier' => 'Cosméticos del Norte', 'barcode' => '7701234568238', 'photo' => null, 'unit_of_measurement' => 'unidad', 'company_id' => 5]);

        // ── Invoices (5) ──
        invoices::create(['description' => 'Compra de laptops para oficina', 'amount' => '3', 'price' => '7500000', 'customer' => 'Carlos López', 'date' => '2026-07-01', 'state' => 'active']);
        invoices::create(['description' => 'Compra de camisetas corporativas', 'amount' => '20', 'price' => '1300000', 'customer' => 'María García', 'date' => '2026-07-05', 'state' => 'active']);
        invoices::create(['description' => 'Sillas ergonómicas para oficina', 'amount' => '5', 'price' => '2250000', 'customer' => 'Pedro Martínez', 'date' => '2026-07-10', 'state' => 'active']);
        invoices::create(['description' => 'Café para la empresa', 'amount' => '30', 'price' => '840000', 'customer' => 'Ana Rodríguez', 'date' => '2026-07-15', 'state' => 'inactive']);
        invoices::create(['description' => 'Shampoo para inventario', 'amount' => '50', 'price' => '1750000', 'customer' => 'Luis Hernández', 'date' => '2026-07-20', 'state' => 'active']);

        // ── Reports (5) ──
        reports::create(['type' => 'entrance', 'amount' => '5000000', 'total' => '5000000', 'date' => '2026-07-22', 'state' => 'completed', 'invoice' => 'FAC-000001', 'cashier' => 'Cajero Test']);
        reports::create(['type' => 'exit', 'amount' => '1200000', 'total' => '1200000', 'date' => '2026-07-22', 'state' => 'completed', 'invoice' => 'FAC-000002', 'cashier' => 'Cajero Test']);
        reports::create(['type' => 'others', 'amount' => '800000', 'total' => '800000', 'date' => '2026-07-23', 'state' => 'pending', 'invoice' => 'FAC-000003', 'cashier' => 'Administrador']);
        reports::create(['type' => 'entrance', 'amount' => '3200000', 'total' => '3200000', 'date' => '2026-07-23', 'state' => 'completed', 'invoice' => 'FAC-000004', 'cashier' => 'Cajero Test']);
        reports::create(['type' => 'exit', 'amount' => '2500000', 'total' => '2500000', 'date' => '2026-07-24', 'state' => 'completed', 'invoice' => 'FAC-000005', 'cashier' => 'Administrador']);

        // ── Ventas (3) ──
        $venta1 = Venta::create([
            'customer_id' => 1,
            'numero_venta' => 'VTA-000001',
            'metodo_pago' => 'efectivo',
            'subtotal' => 2556000,
            'total' => 2556000,
            'dinero_recibido' => 2600000,
            'cambio' => 44000,
            'estado' => 'pagada',
            'fecha' => now()->toDateString(),
        ]);
        VentaDetalle::create(['venta_id' => $venta1->id, 'product_id' => 1, 'cantidad' => 1, 'precio_unitario' => 2500000, 'subtotal' => 2500000]);
        VentaDetalle::create(['venta_id' => $venta1->id, 'product_id' => 4, 'cantidad' => 2, 'precio_unitario' => 28000, 'subtotal' => 56000]);

        $venta2 = Venta::create([
            'customer_id' => 2,
            'numero_venta' => 'VTA-000002',
            'metodo_pago' => 'tarjeta',
            'subtotal' => 900000,
            'total' => 900000,
            'dinero_recibido' => 900000,
            'cambio' => 0,
            'estado' => 'pagada',
            'fecha' => now()->toDateString(),
        ]);
        VentaDetalle::create(['venta_id' => $venta2->id, 'product_id' => 3, 'cantidad' => 2, 'precio_unitario' => 450000, 'subtotal' => 900000]);

        Venta::create([
            'customer_id' => 3,
            'numero_venta' => 'VTA-000003',
            'metodo_pago' => 'efectivo',
            'subtotal' => 105000,
            'total' => 105000,
            'dinero_recibido' => 0,
            'cambio' => 0,
            'estado' => 'pagada',
            'fecha' => now()->toDateString(),
        ]);

        // ── Facturas (2, vinculadas a ventas pagadas) ──
        $factura1 = Factura::create([
            'venta_id' => $venta1->id,
            'customer_id' => 1,
            'company_id' => 1,
            'numero_factura' => 'FAC-000001',
            'subtotal' => 2556000,
            'total' => 2556000,
            'estado' => 'emitida',
            'fecha_emision' => now()->toDateString(),
        ]);
        FacturaDetalle::create(['factura_id' => $factura1->id, 'product_id' => 1, 'cantidad' => 1, 'precio_unitario' => 2500000, 'subtotal' => 2500000]);
        FacturaDetalle::create(['factura_id' => $factura1->id, 'product_id' => 4, 'cantidad' => 2, 'precio_unitario' => 28000, 'subtotal' => 56000]);

        $factura2 = Factura::create([
            'venta_id' => $venta2->id,
            'customer_id' => 2,
            'company_id' => 3,
            'numero_factura' => 'FAC-000002',
            'subtotal' => 900000,
            'total' => 900000,
            'estado' => 'emitida',
            'fecha_emision' => now()->toDateString(),
        ]);
        FacturaDetalle::create(['factura_id' => $factura2->id, 'product_id' => 3, 'cantidad' => 2, 'precio_unitario' => 450000, 'subtotal' => 900000]);
    }
}
