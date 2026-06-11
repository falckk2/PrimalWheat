<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('listings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('seller_id')->constrained('users')->cascadeOnDelete();
            $table->string('format'); // fixed | auction | mixed
            $table->string('title');
            $table->text('description');
            $table->string('grain_type')->nullable(); // olandsvete, spelt, emmer, ...
            $table->unsignedInteger('harvest_year')->nullable();
            $table->decimal('quantity_total', 10, 2);
            $table->decimal('quantity_available', 10, 2);
            $table->string('unit', 10)->default('kg');
            // fixed: price per unit; auction/mixed: starting price for the whole lot
            $table->unsignedInteger('price_ore');
            $table->unsignedInteger('buy_now_price_ore')->nullable(); // mixed only
            $table->unsignedInteger('min_increment_ore')->default(500);
            $table->timestamp('ends_at')->nullable(); // auction & mixed
            $table->string('status')->default('active');
            $table->timestamps();
            $table->index(['status', 'ends_at']);
            $table->index(['status', 'format']);
        });

        Schema::create('bids', function (Blueprint $table) {
            $table->id();
            $table->foreignId('listing_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('amount_ore');
            $table->timestamps();
            $table->index(['listing_id', 'amount_ore']);
        });

        Schema::create('marketplace_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('listing_id')->constrained()->cascadeOnDelete();
            $table->foreignId('buyer_id')->constrained('users')->cascadeOnDelete();
            $table->decimal('quantity', 10, 2);
            $table->unsignedInteger('item_total_ore');
            $table->unsignedInteger('commission_ore'); // platform fee (3%)
            $table->string('kind'); // purchase | buy_now | auction_win
            $table->string('payment_status')->default('pending')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('marketplace_orders');
        Schema::dropIfExists('bids');
        Schema::dropIfExists('listings');
    }
};
