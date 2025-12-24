<?php

// Create Admin User Script
// Place this file in: c:\xampp\med\public\create_admin.php
// Then visit: http://localhost:8000/create_admin.php

require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use App\Models\Product;
use Illuminate\Support\Facades\Hash;

echo "<h1>Creating Test Data...</h1>";

// Create Admin
try {
    $admin = User::create([
        'name' => 'Admin User',
        'email' => 'admin@test.com',
        'password' => Hash::make('password123'),
        'role' => 'Admin',
        'credit_balance' => 0.00,
    ]);
    echo "<p>✅ Admin created: admin@test.com / password123</p>";
} catch (\Exception $e) {
    echo "<p>⚠️ Admin already exists or error: " . $e->getMessage() . "</p>";
}

// Create Employee
try {
    $employee = User::create([
        'name' => 'Employee User',
        'email' => 'employee@test.com',
        'password' => Hash::make('password123'),
        'role' => 'Employee',
        'credit_balance' => 0.00,
    ]);
    echo "<p>✅ Employee created: employee@test.com / password123</p>";
} catch (\Exception $e) {
    echo "<p>⚠️ Employee already exists or error: " . $e->getMessage() . "</p>";
}

// Create Customer with credit
try {
    $customer = User::create([
        'name' => 'Customer Test',
        'email' => 'customer@test.com',
        'password' => Hash::make('password123'),
        'role' => 'Customer',
        'credit_balance' => 500.00,
    ]);
    echo "<p>✅ Customer created: customer@test.com / password123 (Credit: $500)</p>";
} catch (\Exception $e) {
    echo "<p>⚠️ Customer already exists or error: " . $e->getMessage() . "</p>";
}

// Create Products
$products = [
    [
        'name' => 'Laptop',
        'price' => 999.99,
        'description' => 'High-performance laptop with 16GB RAM and 512GB SSD',
        'quantity_in_stock' => 10,
    ],
    [
        'name' => 'Smartphone',
        'price' => 599.99,
        'description' => 'Latest smartphone with amazing camera and long battery life',
        'quantity_in_stock' => 25,
    ],
    [
        'name' => 'Headphones',
        'price' => 149.99,
        'description' => 'Wireless noise-cancelling headphones',
        'quantity_in_stock' => 50,
    ],
    [
        'name' => 'Keyboard',
        'price' => 79.99,
        'description' => 'Mechanical gaming keyboard with RGB lighting',
        'quantity_in_stock' => 30,
    ],
    [
        'name' => 'Mouse',
        'price' => 49.99,
        'description' => 'Ergonomic wireless mouse',
        'quantity_in_stock' => 40,
    ],
];

foreach ($products as $productData) {
    try {
        Product::create($productData);
        echo "<p>✅ Product created: {$productData['name']} - \${$productData['price']}</p>";
    } catch (\Exception $e) {
        echo "<p>⚠️ Product '{$productData['name']}' already exists or error</p>";
    }
}

echo "<hr>";
echo "<h2>✅ Setup Complete!</h2>";
echo "<p><strong>Test Accounts:</strong></p>";
echo "<ul>";
echo "<li>Admin: admin@test.com / password123</li>";
echo "<li>Employee: employee@test.com / password123</li>";
echo "<li>Customer: customer@test.com / password123 (Credit: $500)</li>";
echo "</ul>";
echo "<p><a href='/login'>Go to Login</a> | <a href='/store'>Go to Store</a></p>";
echo "<p style='color: red;'><strong>IMPORTANT:</strong> Delete this file (create_admin.php) after use for security!</p>";
