<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MealLogController;
use App\Http\Controllers\WeightController;
use App\Http\Controllers\WaterIntakeController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Authenticated routes
Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Meal logging
    Route::post('/meal_logs', [MealLogController::class, 'store'])->name('meal_logs.store');

    // Weight logging
    Route::post('/weights', [WeightController::class, 'store'])->name('weights.store');

    // Foods logging
    Route::post('/foods', [App\Http\Controllers\FoodController::class, 'store'])->name('foods.store');

    // Water logging
    Route::post('/water-intake', [WaterIntakeController::class, 'store'])->name('water_intake.store');

    Route::post('/user/update-height', [DashboardController::class, 'updateHeight'])->name('user.updateHeight');



    // Profile management
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});



require __DIR__.'/auth.php';
