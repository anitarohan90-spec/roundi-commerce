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
        Schema::create('headers', function (Blueprint $table) {
            $table->id();
             $table->string('shop_name')->nullable();
            $table->string('status_text')->nullable()->default('Open all day'); // e.g. "Open all day"
            $table->string('status_color')->default('green'); // badge color
            $table->string('bg_color')->default('#f3f4f6')->nullable();
            $table->string('bg_color1')->default('#f3f4f6')->nullable();
            $table->string('bg_color4')->default('#f3f4f6')->nullable();
            $table->text('description')->nullable();
            $table->string('phone')->nullable();
            $table->string('contact_title')->nullable();
            $table->string('website')->nullable();
            $table->string('instagram')->nullable();
            $table->string('address')->nullable();
            $table->foreignId('shop_id')->nullable()->after('id')->constrained('shops')->cascadeOnDelete();
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('headers');
    }
};
