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
        Schema::create('order_items', function (Blueprint $table) {
            $table->id('id_ligne');
            $table->foreignId('id_commande')->constrained('orders', 'id_commande')->onDelete('cascade');
            $table->foreignId('id_produit')->constrained('products', 'id_produit')->onDelete('cascade');
            $table->integer('quantite');
            $table->decimal('sous_total', 10, 2)->default(0);
            $table->timestamps();
        });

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

        DB::unprepared('
            CREATE TRIGGER update_stock_and_total_after_insert AFTER INSERT ON order_items
            FOR EACH ROW
            BEGIN
                UPDATE products SET stock = stock - NEW.quantite WHERE id_produit = NEW.id_produit;
                UPDATE orders SET total = total + NEW.sous_total WHERE id_commande = NEW.id_commande;
            END
        ');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_items');
        DB::unprepared('DROP TRIGGER IF EXISTS check_stock_before_insert');
        DB::unprepared('DROP TRIGGER IF EXISTS update_stock_and_total_after_insert');
    }
};
