<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Product;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Admin user
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@test.com',
            'password' => Hash::make('password123'),
            'role' => 'Admin',
            'credit_balance' => 0.00,
        ]);

        // Create Employee user
        User::create([
            'name' => 'Employee User',
            'email' => 'employee@test.com',
            'password' => Hash::make('password123'),
            'role' => 'Employee',
            'credit_balance' => 0.00,
        ]);

        // Create Customer users
        User::create([
            'name' => 'Customer One',
            'email' => 'customer@test.com',
            'password' => Hash::make('password123'),
            'role' => 'Customer',
            'credit_balance' => 500.00,
        ]);

        User::create([
            'name' => 'Customer Two',
            'email' => 'customer2@test.com',
            'password' => Hash::make('password123'),
            'role' => 'Customer',
            'credit_balance' => 200.00,
        ]);

        // Create sample products
        Product::create([
            'name' => 'Laptop',
            'price' => 999.99,
            'description' => 'High-performance laptop with 16GB RAM and 512GB SSD',
            'quantity_in_stock' => 10,
        ]);

        Product::create([
            'name' => 'Smartphone',
            'price' => 599.99,
            'description' => 'Latest smartphone with amazing camera and long battery life',
            'quantity_in_stock' => 25,
        ]);

        Product::create([
            'name' => 'Headphones',
            'price' => 149.99,
            'description' => 'Wireless noise-cancelling headphones',
            'quantity_in_stock' => 50,
        ]);

        Product::create([
            'name' => 'Keyboard',
            'price' => 79.99,
            'description' => 'Mechanical gaming keyboard with RGB lighting',
            'quantity_in_stock' => 30,
        ]);

        Product::create([
            'name' => 'Mouse',
            'price' => 49.99,
            'description' => 'Ergonomic wireless mouse',
            'quantity_in_stock' => 40,
        ]);
    }
}
