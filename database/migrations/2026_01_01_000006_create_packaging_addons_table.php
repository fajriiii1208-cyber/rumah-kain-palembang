<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('packaging_addons', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 60)->unique();
            $table->string('name', 100);
            $table->string('short_label', 36);
            $table->string('addon_type', 24)->index();
            $table->text('description');
            $table->unsignedBigInteger('price')->default(0);
            $table->string('box_color_hex', 7)->default('#5A0F24');
            $table->string('ribbon_hex', 7)->default('#D4AF37');
            $table->string('svg_key', 60);
            $table->boolean('is_default')->default(false);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('packaging_addons');
    }
};
