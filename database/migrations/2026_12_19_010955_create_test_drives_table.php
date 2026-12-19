<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('test_drives', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vehicle_id')->nullable()->constrained()->nullOnDelete();
            $table->string('use_type', 20)->default('personal');
            $table->string('timeline', 20)->nullable();
            $table->string('company_name', 120)->nullable();
            $table->string('fleet_size', 10)->nullable();
            $table->string('business_use', 500)->nullable();
            $table->date('preferred_date');
            $table->string('time_slot', 20);
            $table->string('full_name', 100);
            $table->string('phone', 20);
            $table->string('email', 200)->nullable();
            $table->text('notes')->nullable();
            $table->string('status', 20)->default('new');
            $table->timestamps();

            $table->index(['status', 'created_at']);
            $table->index(['phone', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('test_drives');
    }
};
