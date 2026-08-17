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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string("category"); /**categoria */
            $table->string('price'); /**precio */
            $table->string('cost'); /**costo */
            $table->string('stock'); /**stock */
            $table->string('supplier');/**proveedor */
            $table->text('photo')->nullable();
            $table->string("unit_of_measurement"); /**unidad de medida */
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products_');
    }
};
