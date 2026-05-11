<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TenantController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\StayController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ApplianceController;
use App\Http\Controllers\TenantApplianceController;
use App\Http\Controllers\MaintenanceController;
use App\Http\Controllers\AuthController;
use App\Models\Room;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Percy's Boarding House - Web Routes
|--------------------------------------------------------------------------
*/

// --- Authentication Routes (Public) ---
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// --- Management Routes (Protected - Require Login) ---
Route::middleware('auth')->group(function () {

    // 1. Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // 2. Tenants Management
    Route::group(['prefix' => 'tenants', 'as' => 'tenants.'], function () {
        Route::get('/', [TenantController::class, 'index'])->name('index');
        Route::post('/', [TenantController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [TenantController::class, 'edit'])->name('edit'); 
        Route::get('/{id}', [TenantController::class, 'show'])->name('show');
        Route::put('/{id}', [TenantController::class, 'update'])->name('update');
        Route::delete('/{id}', [TenantController::class, 'destroy'])->name('destroy');
    });

    // 3. Rooms Management
    Route::group(['prefix' => 'rooms', 'as' => 'rooms.'], function () {
        Route::get('/', [RoomController::class, 'index'])->name('index');
        Route::post('/', [RoomController::class, 'store'])->name('store');
        Route::put('/{id}', [RoomController::class, 'update'])->name('update');
        Route::delete('/{id}', [RoomController::class, 'destroy'])->name('destroy');
    });

    // 4. Room Assignments (Stays / Check-ins)
    Route::group(['prefix' => 'stays', 'as' => 'stays.'], function () {
        Route::get('/', [StayController::class, 'index'])->name('index');
        Route::post('/', [StayController::class, 'store'])->name('store');
        Route::put('/{id}', [StayController::class, 'update'])->name('update');
        Route::delete('/{id}', [StayController::class, 'destroy'])->name('destroy');
        Route::patch('/{id}/check-out', [StayController::class, 'checkout'])->name('checkout');
    });

    // 5. Payments & Billing
    Route::group(['prefix' => 'payments', 'as' => 'payments.'], function () {
        Route::get('/', [PaymentController::class, 'index'])->name('index');
        Route::get('/process', [PaymentController::class, 'create'])->name('create');
        Route::post('/', [PaymentController::class, 'store'])->name('store');
        Route::get('/{id}', [PaymentController::class, 'show'])->name('show');
        Route::delete('/{id}', [PaymentController::class, 'destroy'])->name('destroy');
    });

    // 6. Appliances (Catalog & Tenant Assignments)
    Route::group(['prefix' => 'appliances', 'as' => 'appliances.'], function () {
        Route::get('/', [ApplianceController::class, 'index'])->name('index');
        Route::post('/', [ApplianceController::class, 'store'])->name('store');
        Route::put('/{id}', [ApplianceController::class, 'update'])->name('update');
        Route::delete('/{id}', [ApplianceController::class, 'destroy'])->name('destroy');

        // Tenant Assignments
        Route::get('/tenant-records', [TenantApplianceController::class, 'index'])->name('tenant_records');
        Route::post('/assign', [TenantApplianceController::class, 'store'])->name('assign');
        
        // CHANGED: Pointed to 'update' method to match TenantApplianceController.php
        Route::put('/update/{id}', [TenantApplianceController::class, 'update'])->name('update_record'); 
        
        Route::patch('/end-assignment/{tenant_id}', [TenantApplianceController::class, 'endAssignment'])->name('end_assignment');
        Route::delete('/unassign-all/{tenant_id}', [TenantApplianceController::class, 'unassignAll'])->name('unassign_all');
        Route::delete('/remove/{id}', [TenantApplianceController::class, 'destroy'])->name('destroy_record');
    });

    // 7. Maintenance Requests
    Route::group(['prefix' => 'maintenance', 'as' => 'maintenance.'], function () {
        Route::get('/', [MaintenanceController::class, 'index'])->name('index');
        Route::post('/', [MaintenanceController::class, 'store'])->name('store');
        Route::put('/{id}', [MaintenanceController::class, 'update'])->name('update');
        Route::put('/{id}/status', [MaintenanceController::class, 'updateStatus'])->name('updateStatus');
        Route::delete('/{id}', [MaintenanceController::class, 'destroy'])->name('destroy');
    });

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

});

/*
|--------------------------------------------------------------------------
| System Utilities
|--------------------------------------------------------------------------
*/

Route::get('/system/sync-room-status', function() {
    $rooms = Room::withCount(['stayRecords as active_count' => function($query) {
        $query->whereNull('move_out_date');
    }])->get();

    foreach($rooms as $room) {
        $newStatus = ($room->active_count >= $room->capacity) ? 'Occupied' : 'Available';
        $room->update(['status' => $newStatus]);
    }

    return response()->json(['message' => 'Room occupancy statuses synchronized!']);
})->name('system.sync');