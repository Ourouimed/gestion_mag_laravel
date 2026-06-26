<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Increase precision of columns to support larger totals/prices
        Schema::table('products', function (Blueprint $table) {
            $table->decimal('prix', 15, 2)->change();
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->decimal('total', 15, 2)->change();
        });

        Schema::table('order_items', function (Blueprint $table) {
            $table->decimal('sous_total', 15, 2)->change();
        });

        // Drop and recreate the trigger to update the local variable precision
        DB::unprepared('DROP TRIGGER IF EXISTS check_stock_before_insert');
        DB::unprepared('
            CREATE TRIGGER check_stock_before_insert BEFORE INSERT ON order_items
            FOR EACH ROW
            BEGIN
                DECLARE current_stock INT;
                DECLARE product_price DECIMAL(15,2);
                
                SELECT stock, prix INTO current_stock, product_price
                FROM products WHERE id_produit = NEW.id_produit;
                
                IF current_stock < NEW.quantite THEN
                    SIGNAL SQLSTATE "45000" SET MESSAGE_TEXT = "Stock insuffisant pour ce produit.";
                END IF;
                
                SET NEW.sous_total = NEW.quantite * product_price;
            END
        ');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->decimal('prix', 10, 2)->change();
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->decimal('total', 10, 2)->change();
        });

        Schema::table('order_items', function (Blueprint $table) {
            $table->decimal('sous_total', 10, 2)->change();
        });

        DB::unprepared('DROP TRIGGER IF EXISTS check_stock_before_insert');
        DB::unprepared('
            CREATE TRIGGER check_stock_before_insert BEFORE INSERT ON order_items
            FOR EACH ROW
            BEGIN
                DECLARE current_stock INT;
                DECLARE product_price DECIMAL(10,2);
                
                SELECT stock, prix INTO current_stock, product_price
                FROM products WHERE id_produit = NEW.id_produit;
                
                IF current_stock < NEW.quantite THEN
                    SIGNAL SQLSTATE "45000" SET MESSAGE_TEXT = "Stock insuffisant pour ce produit.";
                END IF;
                
                SET NEW.sous_total = NEW.quantite * product_price;
            END
        ');
    }
};
