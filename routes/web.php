<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepositController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\WithdrawalController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }

    return redirect()->route('login');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    // Customers
    Route::resource('customers', CustomerController::class);

    // Accounts
    Route::resource('accounts', AccountController::class);

    // Deposits
    Route::get('/deposits', [DepositController::class, 'create'])->name('deposits.create');
    Route::post('/deposits', [DepositController::class, 'store'])->name('deposits.store');

    // Withdrawals
    Route::get('/withdrawals', [WithdrawalController::class, 'create'])->name('withdrawals.create');
    Route::post('/withdrawals', [WithdrawalController::class, 'store'])->name('withdrawals.store');

    // Transactions
    Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');

    // Reports
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/', [ReportController::class, 'index'])->name('index');
        Route::get('/customers', [ReportController::class, 'customers'])->name('customers');
        Route::get('/customers/pdf', [ReportController::class, 'customersPdf'])->name('customers.pdf');
        Route::get('/customers/daily/pdf', [ReportController::class, 'customersPdf'])->name('customers.daily.pdf')->defaults('period', 'daily');
        Route::get('/customers/monthly/pdf', [ReportController::class, 'customersPdf'])->name('customers.monthly.pdf')->defaults('period', 'monthly');
        Route::get('/accounts', [ReportController::class, 'accounts'])->name('accounts');
        Route::get('/accounts/pdf', [ReportController::class, 'accountsPdf'])->name('accounts.pdf');
        Route::get('/accounts/daily/pdf', [ReportController::class, 'accountsPdf'])->name('accounts.daily.pdf')->defaults('period', 'daily');
        Route::get('/accounts/monthly/pdf', [ReportController::class, 'accountsPdf'])->name('accounts.monthly.pdf')->defaults('period', 'monthly');
        Route::get('/transactions', [ReportController::class, 'transactions'])->name('transactions');
        Route::get('/transactions/pdf', [ReportController::class, 'transactionsPdf'])->name('transactions.pdf');
        Route::get('/transactions/daily/pdf', [ReportController::class, 'transactionsPdf'])->name('transactions.daily.pdf')->defaults('period', 'daily');
        Route::get('/transactions/monthly/pdf', [ReportController::class, 'transactionsPdf'])->name('transactions.monthly.pdf')->defaults('period', 'monthly');
    });

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
