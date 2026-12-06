<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\BudgetController;
use App\Http\Controllers\VendorController;
use App\Http\Controllers\VendorDashboardController;
use App\Http\Controllers\DirectoryController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () { return view('welcome'); });

Route::middleware(['auth'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Checklist
    Route::get('/checklist', [TaskController::class, 'index'])->name('checklist.index');
    Route::post('/checklist', [TaskController::class, 'store'])->name('checklist.store');
    Route::patch('/checklist/{id}', [TaskController::class, 'update'])->name('checklist.update');
    Route::delete('/checklist/{id}', [TaskController::class, 'destroy'])->name('checklist.destroy');

    // Guests
    Route::get('/guests', [GuestController::class, 'index'])->name('guests.index');
    Route::post('/guests', [GuestController::class, 'store'])->name('guests.store');
    Route::patch('/guests/{id}', [GuestController::class, 'update'])->name('guests.update');
    Route::delete('/guests/{id}', [GuestController::class, 'destroy'])->name('guests.destroy');

    // Budget & Savings
    Route::prefix('budget')->name('budget.')->group(function () {
        Route::get('/', [BudgetController::class, 'index'])->name('index');

        // Savings Routes
        Route::get('/savings', [BudgetController::class, 'showSavings'])->name('savings');
        Route::post('/savings', [BudgetController::class, 'storeSaving'])->name('savings.store');
        Route::patch('/savings/{id}', [BudgetController::class, 'updateSaving'])->name('savings.update');
        Route::delete('/savings/{id}', [BudgetController::class, 'destroySaving'])->name('savings.destroy');

        // Wedding Budget (Expense) Routes
        Route::get('/wedding', [BudgetController::class, 'showBudget'])->name('wedding');
        Route::post('/wedding', [BudgetController::class, 'storeBudget'])->name('wedding.store');
        Route::patch('/wedding/{id}', [BudgetController::class, 'updateBudget'])->name('wedding.update');
        Route::delete('/wedding/{id}', [BudgetController::class, 'destroyBudget'])->name('wedding.destroy');
    }); // End Budget Prefix

    // Vendor Directory (Outside budget prefix so the name matches 'vendors.index')
    Route::prefix('vendors')->name('vendors.')->group(function () {
        Route::get('/', [VendorController::class, 'index'])->name('index');
        Route::post('/', [VendorController::class, 'store'])->name('store');
        Route::patch('/{id}/select', [VendorController::class, 'select'])->name('select');
        Route::delete('/{id}', [VendorController::class, 'destroy'])->name('destroy');
    });

});

// Vendor Listings Dashboard (For Vendors)
Route::middleware(['auth'])->prefix('vendor-dashboard')->name('vendor.dashboard.')->group(function () {
    Route::get('/', [VendorDashboardController::class, 'index'])->name('index');
    Route::get('/create', [VendorDashboardController::class, 'create'])->name('create');
    Route::post('/', [VendorDashboardController::class, 'store'])->name('store');
    Route::get('/{id}/edit', [VendorDashboardController::class, 'edit'])->name('edit');
    Route::patch('/{id}', [VendorDashboardController::class, 'update'])->name('update');
    Route::delete('/{id}', [VendorDashboardController::class, 'destroy'])->name('destroy');
});

// Global Vendor Directory (Public or authenticated readers)
Route::get('/directory', [DirectoryController::class, 'index'])->name('directory.index');

// Admin Dashboard
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\AdminController::class, 'index'])->name('dashboard.index');
    Route::delete('/listings/{id}', [\App\Http\Controllers\AdminController::class, 'destroy'])->name('listings.destroy');
});

require __DIR__.'/auth.php';