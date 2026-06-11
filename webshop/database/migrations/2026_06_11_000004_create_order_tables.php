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
            // Nullable: webshop orders can be placed as guest.
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('email');
            $table->string('name');
            $table->string('phone');
            $table->string('delivery_method'); // home | pickup_point
            $table->string('carrier')->nullable(); // postnord | dsv | instabox
            $table->string('pickup_point')->nullable();
            $table->string('street')->nullable();
            $table->string('postal_code', 16)->nullable();
            $table->string('city')->nullable();
            $table->string('status')->default('pending')->index();
            $table->unsignedInteger('total_ore');
            $table->string('currency', 3)->default('SEK');
            $table->timestamps();
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $table->string('product_name'); // snapshot at purchase time
            $table->decimal('quantity', 10, 2);
            $table->unsignedInteger('unit_price_ore');
            $table->unsignedInteger('line_total_ore');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
    }
};
