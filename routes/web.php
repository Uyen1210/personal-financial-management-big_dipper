<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\TransferController;
use App\Http\Controllers\AIController;
use App\Http\Controllers\CompareController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BudgetController;

Route::get('/', function () {
    return redirect()->route('login');
});

// Auth (public)
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected routes
Route::middleware('auth')->group(function () {
    Route::get('/home', [HomeController::class, 'index'])->name('home');

    Route::get('/calendar', [CalendarController::class, 'index'])->name('calendar');
    Route::get('/calendar/events', [CalendarController::class, 'getEvents']);


    //Route::get('/transfer', [TransferController::class, 'index'])->name('transfer');
    Route::get('/transfer/{type?}', [TransferController::class, 'index'])->name('transfer');
    Route::post('/transfer', [TransferController::class, 'store'])->name('transfer.store');

    Route::get('/ai', [AIController::class, 'index'])->name('ai');
    Route::post('/ai/ask', [AIController::class, 'ask'])->name('ai.ask');

    Route::get('/compare', [CompareController::class, 'index'])->name('compare');

    Route::get('/budget', [BudgetController::class, 'index'])->name('budget.index');
    Route::post('/budget', [BudgetController::class, 'store'])->name('budget.store');
    Route::get('/budget/delete/{id}', [BudgetController::class, 'delete'])->name('budget.delete');

});
