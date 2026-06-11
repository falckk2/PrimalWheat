<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('grain_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->text('body');
            $table->string('grain_type')->nullable();
            $table->string('quantity')->nullable(); // free text, e.g. "20 kg"
            $table->string('status')->default('open')->index();
            $table->timestamps();
        });

        Schema::create('grain_request_responses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('grain_request_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->text('body');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('grain_request_responses');
        Schema::dropIfExists('grain_requests');
    }
};
