<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name_sv');
            $table->string('name_en');
            $table->string('section')->index(); // grains | tools
            $table->unsignedInteger('sort')->default(0);
            $table->timestamps();
        });

        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->string('slug')->unique();
            $table->string('name_sv');
            $table->string('name_en');
            $table->text('description_sv');
            $table->text('description_en');
            $table->unsignedInteger('price_ore'); // SEK in öre
            $table->string('unit', 10)->default('kg'); // kg | st
            $table->decimal('stock_quantity', 10, 2)->default(0);
            $table->json('grain_info')->nullable(); // nutrition, gluten strength, uses
            $table->string('image_path')->nullable();
            $table->boolean('active')->default(true)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
        Schema::dropIfExists('categories');
    }
};
