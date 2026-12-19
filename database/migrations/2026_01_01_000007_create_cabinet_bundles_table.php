<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cabinet_bundles', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 60)->unique();
            $table->string('name', 100);
            $table->string('subtitle', 140);
            $table->unsignedTinyInteger('slots_count')->default(6);
            $table->unsignedBigInteger('bundle_price');
            $table->unsignedBigInteger('compare_at_price')->nullable();
            $table->string('packaging_label', 120);
            $table->string('pickup_location', 120);
            $table->boolean('is_default')->default(false);
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cabinet_bundles');
    }
};
