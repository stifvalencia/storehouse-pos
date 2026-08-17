<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Paso 1: hacer las columnas nullable primero
        Schema::table('customers', function (Blueprint $table) {
            $table->string('email')->nullable()->change();
            $table->string('phone')->nullable()->change();
            $table->string('address')->nullable()->change();
            $table->string('photo')->nullable()->change();
        });

        // Paso 2: convertir strings vacíos a NULL para no violar el UNIQUE de email
        DB::table('customers')
            ->where('email', '')
            ->update(['email' => null]);

        DB::table('customers')
            ->where('phone', '')
            ->update(['phone' => null]);

        DB::table('customers')
            ->where('address', '')
            ->update(['address' => null]);

        DB::table('customers')
            ->where('photo', '')
            ->update(['photo' => null]);
    }

    public function down(): void
    {
        // Restaurar NULLs a cadenas vacías antes de quitar nullable
        DB::table('customers')->whereNull('email')->update(['email' => '']);
        DB::table('customers')->whereNull('phone')->update(['phone' => '']);
        DB::table('customers')->whereNull('address')->update(['address' => '']);
        DB::table('customers')->whereNull('photo')->update(['photo' => '']);

        Schema::table('customers', function (Blueprint $table) {
            $table->string('email')->nullable(false)->default('')->change();
            $table->string('phone')->nullable(false)->default('')->change();
            $table->string('address')->nullable(false)->default('')->change();
            $table->string('photo')->nullable(false)->default('')->change();
        });
    }
};
