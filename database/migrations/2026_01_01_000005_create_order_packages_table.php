<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_packages', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 60)->unique();
            $table->string('name', 100);
            $table->string('short_label', 36);
            $table->text('description');
            $table->unsignedTinyInteger('multiplier_sets')->default(1);
            $table->decimal('meter_multiplier', 4, 2)->default(1.00);
            $table->unsignedTinyInteger('discount_percent')->default(0);
            $table->unsignedBigInteger('tailoring_fee_per_set')->default(0);
            $table->boolean('requires_tailoring')->default(false);
            $table->string('badge_text', 40)->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_packages');
    }
};
