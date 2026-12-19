<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fabrics', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 80)->unique();
            $table->string('sku', 32)->unique();
            $table->string('name', 120);
            $table->string('short_label', 40);
            $table->string('origin_type', 36)->index();
            $table->text('description');
            $table->string('story_note', 255)->nullable();
            $table->unsignedBigInteger('price_per_piece');
            $table->unsignedBigInteger('price_addon_atelier')->default(0);
            $table->decimal('meters_per_piece', 4, 2)->default(2.00);
            $table->unsignedSmallInteger('width_cm')->default(115);
            $table->string('primary_hex', 7);
            $table->string('secondary_hex', 7);
            $table->string('motif_hex', 7);
            $table->string('pattern_key', 60);
            $table->string('image_path', 255)->nullable();
            $table->boolean('cabinet_enabled')->default(true)->index();
            $table->unsignedSmallInteger('cabinet_slot_order')->nullable()->index();
            $table->unsignedInteger('stock_qty')->default(20);
            $table->boolean('is_active')->default(true)->index();
            $table->boolean('is_featured')->default(false);
            $table->unsignedSmallInteger('sort_order')->default(0)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fabrics');
    }
};
