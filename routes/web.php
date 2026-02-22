<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminLoanController;
use App\Http\Controllers\Admin\AdminMemberController;
use App\Http\Controllers\Admin\AdminOrderController;
use App\Http\Controllers\Admin\AdminWalletController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Customer\CustomerDashboardController;
use App\Http\Controllers\Customer\CustomerLoanController;
use App\Http\Controllers\Customer\CustomerOrderController;
use App\Http\Controllers\Customer\CustomerWalletController;
use App\Http\Controllers\Delivery\DeliveryDashboardController;
use App\Http\Controllers\Delivery\DeliveryOrderController;
use App\Http\Controllers\FieldMember\FieldDashboardController;
use App\Http\Controllers\FieldMember\FieldOrderController;
use App\Http\Controllers\SuperAdmin\AreaController;
use App\Http\Controllers\SuperAdmin\CategoryController;
use App\Http\Controllers\SuperAdmin\LoanController as SuperLoanController;
use App\Http\Controllers\SuperAdmin\ProductController;
use App\Http\Controllers\SuperAdmin\ReportController;
use App\Http\Controllers\SuperAdmin\SuperDashboardController;
use App\Http\Controllers\SuperAdmin\UserManagementController;
use App\Http\Controllers\SuperAdmin\WalletController as SuperWalletController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));
Route::get('/up', fn () => 'ok');

Route::middleware('guest')->group(function () {
    Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('login', [LoginController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('logout', [LoginController::class, 'logout'])->name('logout');

    // Super Admin
    Route::prefix('super')->middleware('role:super_admin')->name('super.')->group(function () {
        Route::get('dashboard', [SuperDashboardController::class, 'index'])->name('dashboard');
        Route::resource('areas', AreaController::class);
        Route::resource('users', UserManagementController::class)->only(['index', 'create', 'store', 'edit', 'update']);
        Route::resource('products', ProductController::class);
        Route::get('categories', [CategoryController::class, 'index'])->name('categories.index');
        Route::post('categories', [CategoryController::class, 'store'])->name('categories.store');
        Route::put('categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
        Route::delete('categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');
        Route::get('wallets', [SuperWalletController::class, 'index'])->name('wallets.index');
        Route::post('wallets/recharge', [SuperWalletController::class, 'recharge'])->name('wallets.recharge');
        Route::post('wallets/adjust', [SuperWalletController::class, 'adjust'])->name('wallets.adjust');
        Route::get('loans', [SuperLoanController::class, 'index'])->name('loans.index');
        Route::get('loans/{loan}', [SuperLoanController::class, 'show'])->name('loans.show');
        Route::post('loans/{loan}/approve', [SuperLoanController::class, 'approve'])->name('loans.approve');
        Route::post('loans/{loan}/reject', [SuperLoanController::class, 'reject'])->name('loans.reject');
        Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
    });

    // Area Admin
    Route::prefix('admin')->middleware('role:area_admin')->name('admin.')->group(function () {
        Route::get('dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('orders', [AdminOrderController::class, 'index'])->name('orders.index');
        Route::get('orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
        Route::patch('orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.updateStatus');
        Route::post('orders/{order}/assign-delivery', [AdminOrderController::class, 'assignDelivery'])->name('orders.assignDelivery');
        Route::post('orders/{order}/otp', [AdminOrderController::class, 'generateOtp'])->name('orders.generateOtp');
        Route::get('members', [AdminMemberController::class, 'index'])->name('members.index');
        Route::get('members/customers', [AdminMemberController::class, 'customers'])->name('members.customers');
        Route::get('wallets', [AdminWalletController::class, 'index'])->name('wallets.index');
        Route::post('wallets/recharge', [AdminWalletController::class, 'recharge'])->name('wallets.recharge');
        Route::get('loans', [AdminLoanController::class, 'index'])->name('loans.index');
        Route::get('loans/{loan}', [AdminLoanController::class, 'show'])->name('loans.show');
        Route::post('loans/{loan}/approve', [AdminLoanController::class, 'approve'])->name('loans.approve');
        Route::post('loans/{loan}/reject', [AdminLoanController::class, 'reject'])->name('loans.reject');
    });

    // Field Member
    Route::prefix('field')->middleware('role:field_member')->name('field.')->group(function () {
        Route::get('dashboard', [FieldDashboardController::class, 'index'])->name('dashboard');
        Route::get('orders', [FieldOrderController::class, 'index'])->name('orders.index');
        Route::get('orders/create', [FieldOrderController::class, 'create'])->name('orders.create');
        Route::post('orders', [FieldOrderController::class, 'store'])->name('orders.store');
    });

    // Customer
    Route::prefix('customer')->middleware('role:customer')->name('customer.')->group(function () {
        Route::get('dashboard', [CustomerDashboardController::class, 'index'])->name('dashboard');
        Route::get('orders', [CustomerOrderController::class, 'index'])->name('orders.index');
        Route::get('orders/{order}', [CustomerOrderController::class, 'show'])->name('orders.show');
        Route::get('wallet', [CustomerWalletController::class, 'index'])->name('wallet.index');
        Route::resource('loans', CustomerLoanController::class)->only(['index', 'create', 'store', 'show']);
    });

    // Delivery Staff
    Route::prefix('delivery')->middleware('role:delivery_staff')->name('delivery.')->group(function () {
        Route::get('dashboard', [DeliveryDashboardController::class, 'index'])->name('dashboard');
        Route::get('orders', [DeliveryOrderController::class, 'index'])->name('orders.index');
        Route::get('orders/{order}', [DeliveryOrderController::class, 'show'])->name('orders.show');
        Route::post('orders/{order}/confirm', [DeliveryOrderController::class, 'confirmDelivery'])->name('orders.confirm');
    });
});
