<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
         Schema::create('drivers', function (Blueprint $table) {
            $table->id();
                                                // $table->unique('user_id');
            $table->string('name')->nullable(); // 👈 Add this
            $table->string('license_number')->unique();
            $table->string('vehicle_type');
            $table->string('vehicle_plate');
            $table->string('address')->nullable();
            $table->boolean('is_online')->default(true);
            $table->boolean('is_available')->default(true);
            // database/migrations/xxxx_xx_xx_create_drivers_table.php


            $table->foreignId('user_id')
                ->unique() // one user = one driver
                ->constrained('users')
                ->cascadeOnDelete();


            $table->foreignId('collection_point_id')->nullable()->constrained()->nullOnDelete();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('drivers');
    }
};
