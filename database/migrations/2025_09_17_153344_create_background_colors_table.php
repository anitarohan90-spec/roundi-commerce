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
         Schema::create('background_colors', function (Blueprint $table) {
            $table->id();
            $table->string('bg_color')->nullable();
            $table->string('bg_color1')->nullable();
            $table->string('bg_color2')->nullable();
            $table->string('bg_color3')->nullable();
            $table->string('bg_color4')->nullable();
            $table->foreignId('shop_id')->nullable()->after('id')->constrained('shops')->cascadeOnDelete();
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('background_colors');
    }
};
