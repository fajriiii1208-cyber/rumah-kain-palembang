<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('panel_placements', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 60)->unique();
            $table->string('name', 100);
            $table->string('short_label', 36);
            $table->text('description');
            $table->json('compatible_categories');
            $table->decimal('extra_meters', 4, 2)->default(0.00);
            $table->unsignedBigInteger('price_delta')->default(0);
            $table->string('svg_overlay_key', 60);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('panel_placements');
    }
};
