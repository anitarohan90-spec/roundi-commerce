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
        Schema::create('cart_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cart_id')->constrained()->onDelete('cascade');
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->decimal('qty');
            $table->uuid('guest_cart_token')->nullable()->index();
            $table->decimal('unit_price', 10, 2)->nullable();
            $table->decimal('line_total', 10, 2)->nullable();
            $table->decimal('subtotal', 10, 2)->nullable();
            $table->decimal('tax_amount', 10, 2)->nullable();
            $table->decimal('tax_rate', 5, 2)->nullable();
                 $table->foreignId('shop_id')
                  ->nullable() // Consider making it nullable for backward compatibility
                  ->after('id') // Place it after the 'id' column
                  ->constrained() // Assumes a 'shops' table exists
                  ->onDelete('cascade'); // Delete cart items if the shop is deleted
        
            $table->decimal('discount_amount', 10, 2)->nullable()->default(0);
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cart_items');
    }
};
