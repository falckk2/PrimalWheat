<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('consumer')->index();
            $table->string('farm_name')->nullable();
            $table->text('farm_description')->nullable();
            $table->timestamp('farmer_approved_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'farm_name', 'farm_description', 'farmer_approved_at']);
        });
    }
};
