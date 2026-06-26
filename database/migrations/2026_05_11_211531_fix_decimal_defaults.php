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
        // Re-adding default values that were lost during the precision change
        Schema::table('orders', function (Blueprint $table) {
            $table->decimal('total', 15, 2)->default(0)->change();
        });

        Schema::table('order_items', function (Blueprint $table) {
            $table->decimal('sous_total', 15, 2)->default(0)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->decimal('total', 15, 2)->default(null)->change();
        });

        Schema::table('order_items', function (Blueprint $table) {
            $table->decimal('sous_total', 15, 2)->default(null)->change();
        });
    }
};
