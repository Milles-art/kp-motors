<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('driver_stories', function (Blueprint $table) {
            $table->id();
            $table->string('name', 80);
            $table->string('role_or_company', 120)->nullable();
            $table->foreignId('vehicle_id')->nullable()->constrained()->nullOnDelete();
            $table->string('quote', 280);
            $table->text('body')->nullable();
            $table->string('photo_path')->nullable();
            $table->boolean('published')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index('sort_order');
            $table->index(['published', 'sort_order']);
            $table->index(['published', 'vehicle_id', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('driver_stories');
    }
};
