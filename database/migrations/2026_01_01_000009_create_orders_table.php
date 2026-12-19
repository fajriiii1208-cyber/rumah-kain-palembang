<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_code', 32)->unique()->index();
            $table->string('mode', 16)->index();
            $table->string('status', 20)->default('pending')->index();
            $table->string('customer_name', 120);
            $table->string('customer_phone', 24);
            $table->string('delivery_method', 16)->default('delivery');
            $table->text('shipping_address')->nullable();
            $table->string('city', 80)->nullable();
            $table->text('notes')->nullable();
            $table->unsignedBigInteger('subtotal');
            $table->unsignedBigInteger('discount_amount')->default(0);
            $table->unsignedBigInteger('packaging_fee')->default(0);
            $table->unsignedBigInteger('shipping_estimate')->default(0);
            $table->unsignedBigInteger('grand_total');
            $table->decimal('total_meters', 6, 2)->default(0.00);
            $table->foreignId('promo_code_id')->nullable()->constrained('promo_codes')->nullOnDelete();
            $table->string('promo_code_snapshot', 32)->nullable();
            $table->foreignId('cabinet_bundle_id')->nullable()->constrained('cabinet_bundles')->nullOnDelete();
            $table->json('config_snapshot');
            $table->text('whatsapp_url')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
