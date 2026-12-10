<?php

use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FrontOrderController;
use App\Http\Controllers\ManualPaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

Route::get('/', [FrontOrderController::class, 'index'])->name('landing');
Route::post('/order', [FrontOrderController::class, 'store'])->middleware('throttle:12,1')->name('order.store');
Route::middleware(['signed', 'throttle:30,1'])->group(function () {
    Route::get('/tagihan/{transaction}', [ManualPaymentController::class, 'show'])->name('billing.show');
    Route::post('/tagihan/{transaction}', [ManualPaymentController::class, 'store'])->name('billing.store');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::resource('services', ServiceController::class)->except('show');
    Route::resource('customers', CustomerController::class)->except('show');
    Route::get('/transactions/{transaction}/print', [TransactionController::class, 'print'])->name('transactions.print');
    Route::get('/pickups', [TransactionController::class, 'pickups'])->name('transactions.pickups');
    Route::put('/pickups/{transaction}', [TransactionController::class, 'processPickup'])->name('transactions.processPickup');
    Route::resource('transactions', TransactionController::class)->only('index', 'create', 'store', 'show', 'update');
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export', [ReportController::class, 'exportPdf'])->name('reports.export');
    Route::get('/payment/{transaction}', [ManualPaymentController::class, 'show'])->name('payment.show');
    Route::post('/payment/{transaction}', [ManualPaymentController::class, 'store'])->name('payment.store');
    Route::get('/payment/{transaction}/proof', [ManualPaymentController::class, 'proof'])->name('payment.proof');
});

require __DIR__.'/auth.php';
