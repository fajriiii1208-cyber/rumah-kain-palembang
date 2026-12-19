<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('flyer_cards', function (Blueprint $table) {
            $table->id();
            $table->string('size', 12)->default('small')->index();
            $table->string('badge_text', 60)->nullable();
            $table->string('badge_tone', 16)->default('red');
            $table->string('title', 120);
            $table->string('subtitle', 255)->nullable();
            $table->string('image_path', 255)->nullable();
            $table->string('link_url', 255)->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0)->index();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('flyer_sections', function (Blueprint $table) {
            $table->id();
            $table->string('anchor', 64)->unique();
            $table->string('nav_label', 60)->nullable();
            $table->string('badge_text', 60)->nullable();
            $table->string('badge_tone', 16)->default('red');
            $table->string('title', 120);
            $table->string('subtitle', 255)->nullable();
            $table->string('cta_text', 60)->nullable();
            $table->string('cta_url', 255)->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0)->index();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('flyer_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('flyer_section_id')->constrained('flyer_sections')->cascadeOnDelete();
            $table->string('name', 120);
            $table->string('meta', 120)->nullable();
            $table->string('filter_label', 40)->nullable();
            $table->string('badge_text', 60)->nullable();
            $table->string('badge_tone', 16)->nullable();
            $table->unsignedBigInteger('price')->nullable();
            $table->unsignedBigInteger('compare_price')->nullable();
            $table->string('price_note', 120)->nullable();
            $table->string('image_path', 255)->nullable();
            $table->string('link_url', 255)->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0)->index();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();

            $table->index(['flyer_section_id', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('flyer_items');
        Schema::dropIfExists('flyer_sections');
        Schema::dropIfExists('flyer_cards');
    }
};
