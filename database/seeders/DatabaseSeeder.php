<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $admin = User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        $client = User::factory()->create([
            'name' => 'Client User',
            'email' => 'client@example.com',
            'password' => bcrypt('password'),
            'role' => 'client',
            'adresse' => '123 Rue de Casablanca',
        ]);

        $cat1 = Category::create(['name' => 'Électronique', 'description' => 'Gadgets et appareils électroniques']);
        $cat2 = Category::create(['name' => 'Informatique', 'description' => 'PC, composants et périphériques']);

        Product::create([
            'nom_produit' => 'Smartphone Pro Max',
            'prix' => 9999.99,
            'stock' => 15,
            'category_id' => $cat1->id
        ]);

        Product::create([
            'nom_produit' => 'Laptop Gamer RGB',
            'prix' => 15500.00,
            'stock' => 5,
            'category_id' => $cat2->id
        ]);

        Product::create([
            'nom_produit' => 'Casque Audio Bluetooth',
            'prix' => 450.00,
            'stock' => 50,
            'category_id' => $cat1->id
        ]);
        
        Product::create([
            'nom_produit' => 'Souris Sans Fil',
            'prix' => 120.00,
            'stock' => 0,
            'category_id' => $cat2->id
        ]);
    }
}
