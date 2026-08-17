<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['entrance', 'exit', 'others']); /**tipo de reporte */
            $table->string('amount');
            $table->string('total'); 
            $table->date('date'); 
            $table->string("state"); /**estado */
            $table->string("invoice") ; /**factura */
            $table->string("cashier"); /**cajero */
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reports_');
    }
};
