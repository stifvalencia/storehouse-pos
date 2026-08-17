<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Añade la columna 'role' (enum) y copia los valores de 'type' para
     * que los usuarios ya registrados conserven su rol correctamente.
     */
    public function up(): void
    {
        // 1. Si la columna role ya existe (de una migración anterior incorrecta), la eliminamos
        if (Schema::hasColumn('users', 'role')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('role');
            });
        }

        // 2. Creamos la columna role como enum correctamente
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'usuario', 'empresa'])
                  ->default('usuario')
                  ->after('type');
        });

        // 3. Copiamos los valores de 'type' a 'role' para no perder datos
        DB::table('users')->update([
            'role' => DB::raw('`type`'),
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }
};