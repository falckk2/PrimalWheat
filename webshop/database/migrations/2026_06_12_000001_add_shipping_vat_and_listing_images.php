<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Swedish VAT: 12% on food, 25% on tools/equipment.
            $table->decimal('vat_rate', 5, 2)->default(12.00)->after('price_ore');
        });

        Schema::table('order_items', function (Blueprint $table) {
            $table->decimal('vat_rate', 5, 2)->default(12.00)->after('unit_price_ore');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->unsignedInteger('shipping_ore')->default(0)->after('total_ore');
            $table->unsignedInteger('vat_ore')->default(0)->after('shipping_ore');
        });

        Schema::table('listings', function (Blueprint $table) {
            $table->string('image_path')->nullable()->after('description');
        });
    }

    public function down(): void
    {
        Schema::table('products', fn (Blueprint $table) => $table->dropColumn('vat_rate'));
        Schema::table('order_items', fn (Blueprint $table) => $table->dropColumn('vat_rate'));
        Schema::table('orders', fn (Blueprint $table) => $table->dropColumn(['shipping_ore', 'vat_ore']));
        Schema::table('listings', fn (Blueprint $table) => $table->dropColumn('image_path'));
    }
};
