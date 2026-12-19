<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('base_colors', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 60)->unique();
            $table->string('name', 80);
            $table->string('short_label', 32);
            $table->string('hex_code', 7);
            $table->string('shadow_hex', 7);
            $table->string('ink_contrast_hex', 7)->default('#FBF7F1');
            $table->string('swatch_family', 24);
            $table->unsignedBigInteger('price_delta')->default(0);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('base_colors');
    }
};
