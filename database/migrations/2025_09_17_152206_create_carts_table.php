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
    {Schema::create('carts', function (Blueprint $table) {
            $table->id();
            $table->string('session_id')->nullable()->unique();
            $table->foreignId('customer_id')->nullable()->constrained()->onDelete('cascade'); //  add this
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade');
                 $table->foreignId('shop_id')
                  ->nullable() // Consider making it nullable for backward compatibility
                  ->after('id') // Place it after the 'id' column
                  ->constrained() // Assumes a 'shops' table exists
                  ->onDelete('cascade'); // Delete cart items if the shop is deleted        
            $table->decimal('total', 10, 2)->default(0);
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('carts');
    }
};
