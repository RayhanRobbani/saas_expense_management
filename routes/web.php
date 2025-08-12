<?php

use App\Http\Controllers\AppSettingController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\EmployeeSalaryController;
use App\Http\Controllers\EmployeeSalaryPaymentController;
use App\Http\Controllers\ExpenseCategoryController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Superadmin\BusinessController;
use App\Http\Controllers\Superadmin\SubscriptionController;
use App\Http\Controllers\FactoryController;
use App\Http\Controllers\OpeningBalanceController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductManufactureController;
use App\Http\Controllers\ProductStockController;
use App\Http\Controllers\ProductUnitController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;
use App\Models\OpeningBalance;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;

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

Route::get('/clean', function () {
    Artisan::call('optimize:clear');
    Artisan::call('config:clear');
    Artisan::call('route:clear');
    Artisan::call('view:clear');
    Artisan::call('config:cache');
    Artisan::call('route:cache');
    Artisan::call('view:cache');
    Artisan::call('storage:link');

    return back();
});


Route::middleware('auth')->group(function () {
    // SUPERADMIN
    Route::middleware('superadmin')->prefix('superadmin')->name('superadmin.')->group(function () {
        Route::resource('business', BusinessController::class)->except(['show', 'destroy']);
        Route::resource('subscription', SubscriptionController::class)->except(['create', 'show', 'destroy']);
        Route::get('subscription/{business}/create', [SubscriptionController::class, 'create'])->name('subscription.create');
    });

    Route::controller(HomeController::class)->group(function () {
        Route::get('/', 'welcome')->name('home')->withoutMiddleware('auth');
        Route::get('/dashboard', 'dashboard')->name('dashboard');
        Route::get('/factory-dashboard/{factory}', 'factory_dashboard')->name('factory.dashboard');
        // Route::get('/change-password', 'change_password')->name('password.change');
        Route::get('/check-subscription', 'check_subscription')->name('check_subscription');
        // Route::get('/disguise', 'disguise')->name('disguise');
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::controller(AppSettingController::class)->prefix('app-setting')->name('app-setting.')->group(function () {
        Route::get('/change-locale/{locale}', 'change_locale')->name('change-locale');
        Route::get('/change-theme/{theme}', 'change_theme')->name('change-theme');
    });

    Route::resource('factories', FactoryController::class)->except(['show', 'edit', 'update']);
    Route::resource('users', UserController::class)->except(['show']);
    Route::resource('product-units', ProductUnitController::class)->except(['show', 'edit', 'update']);
    Route::resource('expense-categories', ExpenseCategoryController::class)->except(['show']);

    Route::put('opening-balance/update', [OpeningBalanceController::class, 'update'])->name('opening-balance.update');

    Route::controller(ReportController::class)->prefix('reports')->name('reports.')->group(function () {
        Route::get('/daily-stock-report', 'daily_stock_report')->name('daily-stock-report');
        Route::get('/total-stock-report', 'total_stock_report')->name('total-stock-report');
        Route::get('/daily-expense-report', 'daily_expense_report')->name('daily-expense-report');
        Route::get('/total-expense-report', 'total_expense_report')->name('total-expense-report');
    });

    // FACTORIES
    Route::middleware('session')->group(function () {
        Route::resource('employees', EmployeeController::class)->except(['create', 'show']);
        Route::resource('employee-salaries', EmployeeSalaryController::class)->except(['create', 'show']);
        Route::resource('employee-salary-payments', EmployeeSalaryPaymentController::class)->except(['create', 'show']);
        Route::get('employee-salary-payments/voucher/{employeeSalaryPayment}', [EmployeeSalaryPaymentController::class, 'print_voucher'])->name('employee-salary-payments.print-voucher');
        Route::resource('expenses', ExpenseController::class)->except(['create', 'show']);
        Route::get('expenses/voucher/{expense}', [ExpenseController::class, 'print_voucher'])->name('expenses.print-voucher');
        Route::resource('products', ProductController::class)->except(['create', 'show']);
        Route::resource('product-stocks', ProductStockController::class)->except(['create', 'show']);
        Route::resource('manufacture-batches', ProductManufactureController::class)->except(['show', 'edit', 'update']);
    });
});

require __DIR__ . '/auth.php';
