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
        Schema::table('carts', function (Blueprint $table) {
            // Drop the old unique constraint on session_id
            $table->dropUnique(['session_id']);
            
            // Add a composite unique constraint on session_id and shop_id
            $table->unique(['session_id', 'shop_id'], 'carts_session_id_shop_id_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('carts', function (Blueprint $table) {
            // Drop the composite unique constraint
            $table->dropUnique(['session_id', 'shop_id']);
            
            // Restore the old unique constraint on session_id
            $table->unique(['session_id'], 'carts_session_id_unique');
        });
    }
};
