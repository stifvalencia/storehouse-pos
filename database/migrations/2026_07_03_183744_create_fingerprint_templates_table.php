<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fingerprint_templates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->text('template_data');
            $table->string('finger_type', 30)->default('right_index');
            $table->string('status', 20)->default('active');
            $table->timestamps();
            $table->unique(['user_id', 'finger_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fingerprint_templates');
    }
};
