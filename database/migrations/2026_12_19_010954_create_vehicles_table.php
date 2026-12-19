<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 80)->unique();
            $table->string('name', 120);
            $table->string('kicker', 120)->nullable();
            $table->text('description')->nullable();
            $table->text('long_description')->nullable();
            $table->string('category', 20)->default('personal');
            $table->unsignedBigInteger('price_tzs')->nullable();
            $table->json('points')->nullable();
            $table->string('image')->nullable();
            $table->string('panel', 30)->nullable();
            $table->string('panel_text', 30)->nullable();
            $table->json('highlights')->nullable();
            $table->json('specs')->nullable();
            $table->json('charging')->nullable();
            $table->json('use_cases')->nullable();
            $table->json('ownership')->nullable();
            $table->json('reliability')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['is_active', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
