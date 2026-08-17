<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Cambiar el enum de role para incluir 'cajero'
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'usuario', 'empresa', 'cajero', 'estudiante') DEFAULT 'usuario'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'usuario', 'empresa') DEFAULT 'usuario'");
    }
};
