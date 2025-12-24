<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StoreController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\PermissionController;

// Public routes
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Authentication routes
Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected routes (require authentication)
Route::middleware(['auth'])->group(function () {
    
    // Customer Store (Requirements 8, 9)
    Route::get('/store', [StoreController::class, 'index'])->name('store.index');
    Route::get('/store/product/{id}', [StoreController::class, 'show'])->name('store.show');
    
    // Customer Profile (Requirements 10, 14)
    Route::middleware(['App\Http\Middleware\CheckRole:Customer'])->group(function () {
        Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
        Route::get('/profile/purchases', [ProfileController::class, 'purchases'])->name('profile.purchases');
        Route::post('/purchase/{id}', [PurchaseController::class, 'purchase'])->name('store.purchase');
    });
    
    // Admin/Employee routes (Requirements 5, 6, 7)
    Route::middleware(['App\Http\Middleware\CheckRole:Admin,Employee'])->group(function () {
        Route::resource('products', ProductController::class);
        Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');
    });
    
    // Admin only routes (Requirements 3, 4)
    Route::middleware(['App\Http\Middleware\CheckRole:Admin'])->group(function () {
        Route::get('/admin/employees', [EmployeeController::class, 'index'])->name('admin.employees.index');
        Route::get('/admin/employees/create', [EmployeeController::class, 'create'])->name('admin.employees.create');
        Route::post('/admin/employees', [EmployeeController::class, 'store'])->name('admin.employees.store');
        
        Route::get('/admin/permissions', [PermissionController::class, 'index'])->name('admin.permissions.index');
        Route::post('/admin/permissions', [PermissionController::class, 'store'])->name('admin.permissions.store');
        Route::put('/admin/permissions/{id}', [PermissionController::class, 'update'])->name('admin.permissions.update');
        Route::delete('/admin/permissions/{id}', [PermissionController::class, 'destroy'])->name('admin.permissions.destroy');
    });
});
