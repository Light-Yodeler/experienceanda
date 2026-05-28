<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\Admin\ReportController;

// Auth routes dari Breeze
require __DIR__.'/auth.php';

// Redirect root ke dashboard atau login
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Dashboard user biasa
Route::get('/dashboard', function () {
    $todayExpectedGuests = collect();
    if (auth()->user()->can('view-guests') || auth()->user()->hasRole('admin')) {
        $todayExpectedGuests = \App\Models\Guest::with('rooms')
            ->whereDate('check_in_date', \Carbon\Carbon::today())
            ->where('status', 'expected')
            ->get();
    }
    return view('dashboard', compact('todayExpectedGuests'));
})->middleware(['auth'])->name('dashboard');

// Admin Panel
Route::prefix('admin')
    ->middleware(['auth', \App\Http\Middleware\AdminMiddleware::class])
    ->name('admin.')
    ->group(function () {

        // Dashboard admin
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Users CRUD
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::get('/users/{user}', [UserController::class, 'show'])->name('users.show');
        Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

        // Roles CRUD
        Route::get('/roles', [RoleController::class, 'index'])->name('roles.index');
        Route::post('/roles', [RoleController::class, 'store'])->name('roles.store');
        Route::get('/roles/{role}', [RoleController::class, 'show'])->name('roles.show');
        Route::put('/roles/{role}', [RoleController::class, 'update'])->name('roles.update');
        Route::delete('/roles/{role}', [RoleController::class, 'destroy'])->name('roles.destroy');

        // Permissions CRUD
        Route::get('/permissions', [PermissionController::class, 'index'])->name('permissions.index');
        Route::post('/permissions', [PermissionController::class, 'store'])->name('permissions.store');
        Route::delete('/permissions/{permission}', [PermissionController::class, 'destroy'])->name('permissions.destroy');

        // Settings
        Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
        Route::post('/settings', [SettingController::class, 'update'])->name('settings.update');
        Route::post('/settings/delete-logo', [SettingController::class, 'deleteLogo'])->name('settings.deleteLogo');
    });

// Guest management (accessible by admin or user with view-guests permission)
Route::middleware(['auth', 'role_or_permission:admin|view-guests'])->group(function () {
    Route::get('/guests', [GuestController::class, 'index'])->name('guests.index');
    Route::post('/guests', [GuestController::class, 'store'])->name('guests.store');
    Route::get('/guests/{guest}', [GuestController::class, 'show'])->name('guests.show');
    Route::put('/guests/{guest}', [GuestController::class, 'update'])->name('guests.update');
    Route::delete('/guests/{guest}', [GuestController::class, 'destroy'])->name('guests.destroy');
    Route::patch('/guests/{guest}/checkout', [GuestController::class, 'checkout'])->name('guests.checkout');
    Route::patch('/guests/{guest}/checkin', [GuestController::class, 'checkin'])->name('guests.checkin');
});

// Room availability & Reports (accessible by all authenticated users)
Route::middleware(['auth'])->group(function () {
    Route::get('/room-availability', [RoomController::class, 'index'])->name('rooms.index');
    Route::patch('/rooms/{room}/status', [RoomController::class, 'updateStatus'])->name('rooms.updateStatus');
    Route::get('/reports/rooms', [ReportController::class, 'roomReport'])->name('reports.rooms');
    Route::get('/reports/rooms/export', [ReportController::class, 'exportExcel'])->name('reports.rooms.export');
});
