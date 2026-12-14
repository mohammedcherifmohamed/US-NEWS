<?php

use App\Http\Controllers\AccountPasswordController;
use App\Http\Controllers\Auth\YasraAuthController;
use App\Http\Controllers\Auth\YasraPasswordResetController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DeliveryController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\FieldReportController;
use App\Http\Controllers\HotelController;
use App\Http\Controllers\HotelPurchaseController;
use App\Http\Controllers\HotelReminderController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\RoleManagementController;
use App\Http\Controllers\UserManagementController;
use Illuminate\Support\Facades\Route;

Route::middleware('nocache')->group(function () {
    Route::get('/login', [YasraAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [YasraAuthController::class, 'login'])->name('login.attempt');

    Route::get('/forgot-password', [YasraPasswordResetController::class, 'showForgotForm'])->name('password.request');
    Route::post('/forgot-password', [YasraPasswordResetController::class, 'sendResetLink'])->name('password.email');
    Route::get('/reset-password/{token}', [YasraPasswordResetController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [YasraPasswordResetController::class, 'reset'])->name('password.store');
});

Route::middleware(['auth', 'active', 'nocache'])->group(function () {
    Route::post('/logout', [YasraAuthController::class, 'logout'])->name('logout');

    Route::get('/account/password', [AccountPasswordController::class, 'edit'])->name('account.password.edit');
    Route::put('/account/password', [AccountPasswordController::class, 'update'])->name('account.password.update');

    Route::get('/', [DashboardController::class, 'index'])
        ->middleware('can:view dashboard')
        ->name('home');

    Route::prefix('invoices')->name('invoices.')->middleware('can:manage invoices')->group(function () {
        Route::get('/', [InvoiceController::class, 'index'])->name('index');
        Route::get('/create', [InvoiceController::class, 'create'])->name('create');
        Route::post('/', [InvoiceController::class, 'store'])->name('store');
        Route::get('/{invoice}/edit', [InvoiceController::class, 'edit'])->name('edit');
        Route::put('/{invoice}', [InvoiceController::class, 'update'])->name('update');
        Route::patch('/{invoice}/toggle-status', [InvoiceController::class, 'toggleStatus'])->name('toggle-status');
    });

    Route::prefix('hotels')->name('hotels.')->middleware('can:manage hotels')->group(function () {
        Route::get('/', [HotelController::class, 'index'])->name('index');
        Route::get('/create', [HotelController::class, 'create'])->name('create');
        Route::post('/', [HotelController::class, 'store'])->name('store');
        Route::get('/{hotel}', [HotelController::class, 'show'])->name('show');
        Route::get('/{hotel}/edit', [HotelController::class, 'edit'])->name('edit');
        Route::put('/{hotel}', [HotelController::class, 'update'])->name('update');
        Route::post('/{hotel}/purchases', [HotelPurchaseController::class, 'store'])->name('purchases.store');
        Route::post('/{hotel}/reminders', [HotelReminderController::class, 'store'])->name('reminders.store');
        Route::patch('/{hotel}/toggle-status', [HotelController::class, 'toggleStatus'])
            ->middleware('can:deactivate hotels')
            ->name('toggle-status');
        Route::delete('/{hotel}', [HotelController::class, 'destroy'])
            ->middleware('role:Admin')
            ->name('destroy');
    });

    Route::prefix('products')->name('products.')->middleware('can:manage products')->group(function () {
        Route::get('/', [ProductController::class, 'index'])->name('index');
        Route::get('/create', [ProductController::class, 'create'])->name('create');
        Route::post('/', [ProductController::class, 'store'])->name('store');
        Route::get('/{product}/edit', [ProductController::class, 'edit'])->name('edit');
        Route::put('/{product}', [ProductController::class, 'update'])->name('update');
        Route::patch('/{product}/toggle-status', [ProductController::class, 'toggleStatus'])
            ->middleware('can:deactivate products')
            ->name('toggle-status');
        Route::delete('/{product}', [ProductController::class, 'destroy'])
            ->middleware('role:Admin')
            ->name('destroy');
    });

    Route::prefix('employees')->name('employees.')->middleware('can:manage employees')->group(function () {
        Route::get('/', [EmployeeController::class, 'index'])->name('index');
        Route::get('/{employee}', [EmployeeController::class, 'show'])->name('show');
        Route::delete('/{employee}', [EmployeeController::class, 'destroy'])
            ->middleware('role:Admin')
            ->name('destroy');
    });

    Route::patch('/reminders/{reminder}/done', [HotelReminderController::class, 'markDone'])
        ->middleware('can:manage hotels')
        ->name('reminders.done');

    Route::prefix('deliveries')->name('deliveries.')->middleware('can:view deliveries')->group(function () {
        Route::get('/', [DeliveryController::class, 'index'])->name('index');
        Route::get('/create', [DeliveryController::class, 'create'])
            ->middleware('can:create deliveries')
            ->name('create');
        Route::post('/', [DeliveryController::class, 'store'])
            ->middleware('can:create deliveries')
            ->name('store');
        Route::get('/{delivery}', [DeliveryController::class, 'show'])->name('show');
        Route::patch('/{delivery}/status', [DeliveryController::class, 'updateStatus'])->name('status');
        Route::patch('/{delivery}/reschedule', [DeliveryController::class, 'rescheduleOrReassign'])
            ->middleware('can:reschedule deliveries')
            ->name('reschedule');
        Route::post('/{delivery}/proof', [DeliveryController::class, 'uploadProof'])->name('proof');
    });

    Route::prefix('reports')->name('reports.')->middleware('can:view reports')->group(function () {
        Route::get('/', [FieldReportController::class, 'index'])->name('index');
        Route::get('/create', [FieldReportController::class, 'create'])
            ->middleware('can:create reports')
            ->name('create');
        Route::post('/', [FieldReportController::class, 'store'])
            ->middleware('can:create reports')
            ->name('store');
        Route::get('/{report}', [FieldReportController::class, 'show'])->name('show');
        Route::get('/{report}/edit', [FieldReportController::class, 'edit'])
            ->middleware('can:create reports')
            ->name('edit');
        Route::put('/{report}', [FieldReportController::class, 'update'])
            ->middleware('can:create reports')
            ->name('update');
        Route::patch('/{report}/validate', [FieldReportController::class, 'validateReport'])
            ->middleware('can:validate reports')
            ->name('validate');
        Route::patch('/{report}/correction', [FieldReportController::class, 'requestCorrection'])
            ->middleware('can:validate reports')
            ->name('correction');
        Route::get('/{report}/pdf', [FieldReportController::class, 'exportPdf'])->name('pdf');
    });

    Route::patch('/notifications/{notification}/read', [NotificationController::class, 'markRead'])
        ->name('notifications.read');

    Route::prefix('users')->name('users.')->middleware('can:manage users')->group(function () {
        Route::get('/', [UserManagementController::class, 'index'])->name('index');
        Route::get('/create', [UserManagementController::class, 'create'])->name('create');
        Route::post('/', [UserManagementController::class, 'store'])->name('store');
        Route::get('/{user}/edit', [UserManagementController::class, 'edit'])->name('edit');
        Route::put('/{user}', [UserManagementController::class, 'update'])->name('update');
        Route::patch('/{user}/toggle-status', [UserManagementController::class, 'toggleStatus'])->name('toggle-status');
        Route::patch('/{user}/reset-password', [UserManagementController::class, 'resetPassword'])->name('reset-password');
        Route::delete('/{user}', [UserManagementController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('roles')->name('roles.')->middleware('role:Admin')->group(function () {
        Route::get('/', [RoleManagementController::class, 'index'])->name('index');
        Route::get('/create', [RoleManagementController::class, 'create'])->name('create');
        Route::post('/', [RoleManagementController::class, 'store'])->name('store');
        Route::get('/{role}/edit', [RoleManagementController::class, 'edit'])->name('edit');
        Route::put('/{role}', [RoleManagementController::class, 'update'])->name('update');
    });
});
