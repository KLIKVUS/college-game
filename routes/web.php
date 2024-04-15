<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CollegeController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CollegeBalanceController;
use App\Http\Controllers\CollegeImprovementsLogsController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\StorePurchaseLogController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [HomeController::class, 'index'])->name('home.index');

Route::as('login.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [LoginController::class, 'create'])->name('create');
        Route::post('/login', [LoginController::class, 'store'])->name('store');
    });

    Route::middleware('auth')->group(function () {
        Route::get('/logout', [LoginController::class, 'destroy'])->name('destroy');
    });
});

Route::prefix('colleges')->as('colleges.')->group(function () {
    Route::middleware(['auth', 'user-access:1'])->group(function () {
        Route::get('/create', [CollegeController::class, 'create'])->name('create');
        Route::post('/', [CollegeController::class, 'store'])->name('store');

        Route::get('/{college}/edit', [CollegeController::class, 'edit'])->name('edit');
        Route::put('/{college}', [CollegeController::class, 'update'])->name('update');

        Route::delete('/{college}', [CollegeController::class, 'destroy'])->name('destroy');

        Route::prefix('/{college}/improvements')->as('improvements.')->group(function () {
            Route::post('/{improvement}/disable', [CollegeImprovementsLogsController::class, 'disable_college_improvement'])->name('disable');
        });
    });

    Route::middleware(['auth', 'user-access:1,2'])->group(function () {
        Route::prefix('/{college}/balance')->as('balance.')->group(function () {
            Route::put('/', [CollegeBalanceController::class, 'update'])->name('update');
        });
    });

    Route::middleware(['auth', 'user-access:1,3'])->group(function () {
        Route::prefix('/{college}/purchase')->as('purchase.')->group(function () {
            Route::put('/', [StorePurchaseLogController::class, 'store'])->name('store');
        });

        Route::prefix('/{college}/improvements')->as('improvements.')->group(function () {
            Route::put('/', [CollegeImprovementsLogsController::class, 'store'])->name('store');
        });
    });

    Route::get('/', [CollegeController::class, 'index'])->name('index');

    Route::get('/{college}', [CollegeController::class, 'show'])->name('show');
});
