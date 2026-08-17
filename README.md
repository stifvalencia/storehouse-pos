# Storehouse POS

Sistema de gestión comercial y punto de venta (POS) construido con **Laravel 12** para el portafolio.

Incluye caja con lector de código de barras, facturación electrónica (ticket 80 mm + factura pública con QR), etiquetas de producto con código de barras EAN-13, control de caja (apertura/cierre, movimientos, notas de crédito), biometría (huella/WebAuthn) y aislamiento de información por empresa con permisos por usuario.

## Funcionalidades

- **Punto de venta**: ventas con escáner de código de barras (lectura por teclado USB), cantidades rápidas (`3*codigo`), cálculo de cambio, métodos de pago (efectivo, tarjeta, transferencia, Nequi, Daviplata) y stock con bloqueo de fila (`lockForUpdate`) y transacciones.
- **Facturación**: generación automática de factura por venta, ticket de 80 mm con código de barras EAN-13/CODE-128 y QR hacia la factura pública (URL firmada), anulación con nota de crédito, factura física (`invoices`).
- **Control de caja**: apertura y cierre de caja (con verificación biométrica opcional), movimientos de caja, historial, notas de crédito.
- **Productos**: CRUD con foto, stock, categorías, proveedores, etiquetas imprimibles 58 mm con EAN-13; catálogo con código de barras EAN-13 con dígito de verificación válido (esquema Picqer EAN-13).
- **Roles y permisos**: admin, cajero, empresa, usuario y estudiante. Permisos por usuario (matriz administrable) con caché; menú y dashboard adaptados por rol.
- **Multi-empresa**: cada empresa ve y edita únicamente su propia información (empresas, productos, facturas y dashboard aislados por `company_id`).
- **Biometría**: plantillas de huella (servicio local Digital Persona) y WebAuthn (Windows Hello).
- **Barcodes y QR en SVG** (sin dependencia de GD): códigos EAN-13/CODE-128 con `picqer/php-barcode-generator` y QR con `bacon/bacon-qr-code`.

## Stack

- PHP 8.2+, Laravel 12, Blade
- MySQL / MariaDB
- Bootstrap 5 e íconos Bootstrap (CDN)
- `picqer/php-barcode-generator`, `bacon/bacon-qr-code`, `web-auth/webauthn-lib`
- Sesiones, caché y colas en base de datos (sin Redis)

## Credenciales de demostración

| Rol | Email | Contraseña |
|---|---|---|
| Administrador | admin@storehouse.com | admin1234 |
| Cajero | cajero@storehouse.com | cajero1234 |
| Empresa | empresa@storehouse.com | empresa1234 |
| Usuario | usuario@storehouse.com | usuario1234 |

> La empresa de prueba está vinculada a `Storehouse` (id 1). Los productos de la siembra muestran códigos EAN-13 válidos.

## Instalación local (XAMPP en Windows)

Requisitos: PHP 8.2 o superior con `pdo_mysql`, `mbstring`, `openssl`; MySQL/MariaDB; Composer.

```bash
git clone <URL_DEL_REPO> tienda
cd tienda
composer install
copy .env.example .env        # (o: cp en Linux)
php artisan key:generate
```

1. Crea la base de datos en phpMyAdmin (ej. `pruebaslogin`) e indica las credenciales en `.env`.
2. Ejecuta migraciones y siembra de datos de demostración:

```bash
php artisan migrate --seed
php artisan storage:link
```

3. Levanta el servidor:

```bash
php artisan serve
```

Abre `http://localhost:8000` e inicia sesión con cualquiera de las credenciales de demostración.

## Despliegue (Oracle Cloud, free tier)

1. Crea una instancia Ubuntu 24.04 (VM.Standard.E1 / Ampere A1) y abre los puertos 80 y 443 en la Security List.
2. Instala el entorno:

```bash
sudo apt update
sudo apt install -y nginx php8.3-fpm php8.3-mysql php8.3-mbstring \
  php8.3-xml php8.3-curl php8.3-zip php8.3-bcmath mariadb-server composer git
```

3. Clona el proyecto en `/var/www/tienda`, crea la BD y usuario, configura `.env` con `APP_ENV=production`, `APP_DEBUG=false` y `APP_URL=http://TU_IP`.
4. Ejecuta:

```bash
composer install --no-dev --optimize-autoloader
php artisan migrate --force --seed
php artisan storage:link
php artisan config:cache && php artisan route:cache && php artisan view:cache
```

5. Apunta el document root de nginx a `public/`, da permisos `www-data` sobre `storage/` y `bootstrap/cache/`, y recarga.

> WebAuthn (Windows Hello / huella) requiere HTTPS: si lo necesitas, agrega un DNS gratuito (p. ej. DuckDNS) y un certificado Let's Encrypt.

## Estructura

```
app/Http/Controllers/   Controladores (caja, facturas, empresas, permisos...)
app/Http/Middleware/    role, admin.readonly, company.createonly, company.owner, permission
app/Models/             Modelos Eloquent
database/migrations/    Esquema completo (barcodes, company_id, webauthn...)
database/seeders/       Datos de demostración
resources/views/        Vistas Blade (ticket 80 mm, etiquetas, vista pública)
routes/web.php          Rutas del sistema (protección por rol y middleware)
```

## Licencia

Proyecto de portafolio — MIT. Hecho con Laravel (https://laravel.com).