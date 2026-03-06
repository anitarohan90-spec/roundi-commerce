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
            
            // 1. Foreign Keys
            $table->foreignId('shop_id')
                  ->constrained('shops')
                  ->cascadeOnDelete();
                  
            $table->foreignId('category_id') // Self-referencing for sub-categories
                  ->nullable()
                  ->constrained('categories')
                  ->nullOnDelete();

            // 2. Data Columns
            $table->string('name');
            $table->string('slug');
            
            $table->timestamps();

            // 3. Logic Constraints
            // This allows Shop A and Shop B to both have "Electronics" 
            // but prevents Shop A from having two "Electronics" categories.
            $table->unique(['shop_id', 'slug']);
            $table->unique(['shop_id', 'name']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};

// use Illuminate\Database\Migrations\Migration;
// use Illuminate\Database\Schema\Blueprint;
// use Illuminate\Support\Facades\Schema;

// return new class extends Migration
// {
//     /**
//      * Run the migrations.
//      */
//     public function up(): void
//     {
//         Schema::create('categories', function (Blueprint $table) {
//             $table->id();
//             $table->foreignId('shop_id')
//                 ->constrained('shops')
//                 ->cascadeOnDelete();
//             $table->string('name');
//             $table->string('slug');
//             $table->foreignId('category_id')
//                 ->nullable()
//                 ->constrained('categories')
//                 ->nullOnDelete();
//             $table->timestamps();

//             // ✅ Prevent duplicates per shop
//             $table->unique(['shop_id', 'slug']);
//             $table->unique(['shop_id', 'name']);


//             $table->foreignId('shop_id')->constrained()->cascadeOnDelete();
//         $table->string('name');
//         $table->string('slug');
//         // Add other columns...
//         $table->timestamps();

//         // ✅ FIX: Ensure the combination of shop_id and slug is unique, 
//         // rather than making the slug globally unique.
//         $table->unique(['shop_id', 'slug']);
//         });
//     }

//     /**
//      * Reverse the migrations.
//      */
//     public function down(): void
//     {
//         Schema::dropIfExists('categories');
//     }
// };
