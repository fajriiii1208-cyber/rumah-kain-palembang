<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('garment_styles', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 80)->unique();
            $table->string('name', 120);
            $table->string('short_label', 48);
            $table->string('category', 24)->index();
            $table->string('occasion', 40);
            $table->text('description');
            $table->unsignedBigInteger('base_price');
            $table->decimal('base_meters', 4, 2);
            $table->string('svg_key', 60);
            $table->string('image_path', 255)->nullable();
            $table->string('accent_hex', 7)->default('#5A0F24');
            $table->string('badge_text', 40)->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0)->index();
            $table->boolean('is_active')->default(true)->index();
            $table->boolean('is_featured')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('garment_styles');
    }
};
