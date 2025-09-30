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
        Schema::create('site_footers', function (Blueprint $table) {
            $table->id();
            $table->string('logo')->nullable();
            $table->string('link')->nullable();
            $table->string('footer_text')->nullable();
             $table->string('bg_color')->nullable()->default('#f3f4f6');
            $table->foreignId('shop_id')
                  ->nullable()
                  ->constrained('shops')
                  ->cascadeOnDelete(); // link to shop
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('site_footers');
    }
};
