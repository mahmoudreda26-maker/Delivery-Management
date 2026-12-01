
<?php

use App\Http\Controllers\Api\ActivityLogController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DriverController;
use App\Http\Controllers\Api\FailedLoginAttemptController;
use App\Http\Controllers\Api\LocationController;
use App\Http\Controllers\Api\LoginHistoryController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\TrackingSessionController;
use App\Http\Controllers\Api\VehicleController;
use Illuminate\Support\Facades\Route;

// Authentication
Route::prefix('auth')->group(function () {

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:login');

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/me', [AuthController::class, 'me']);
    });
});


// Manager Routes
Route::middleware(['auth:sanctum', 'role:manager'])->group(function () {

    // Activity Logs
    Route::get('/activity-logs', [ActivityLogController::class, 'index']);
    Route::get('/activity-logs/{activityLog}', [ActivityLogController::class, 'show']);

    // Drivers Management
    Route::apiResource('drivers', DriverController::class);

    // Vehicles Management
    Route::get('vehicles/live', [VehicleController::class, 'live']);

    Route::apiResource('vehicles', VehicleController::class)
        ->whereNumber('vehicle');

    Route::patch('vehicles/{id}/assign', [VehicleController::class, 'assignDriver'])
        ->whereNumber('id');

    // Tracking Sessions
    Route::get('/tracking-sessions', [TrackingSessionController::class, 'index']);

    Route::get('/tracking-sessions/{trackingSession}/locations', [TrackingSessionController::class, 'locations']);

    // Live Locations
    Route::get('/vehicles/latest-locations', [LocationController::class, 'latestLocations']);

    Route::get('/vehicles/{vehicle}/latest-location', [LocationController::class, 'latest'])
        ->whereNumber('vehicle');

    // Login History
    Route::get('/login-history', [LoginHistoryController::class, 'index']);
    Route::post('/login-history', [LoginHistoryController::class, 'store']);
    Route::get('/login-history/last', [LoginHistoryController::class, 'show']);
    Route::put('/login-history/logout', [LoginHistoryController::class, 'update']);
    Route::delete('/login-history/old', [LoginHistoryController::class, 'destroy']);

    // Failed Login Attempts
    Route::get('/failed-attempt', [FailedLoginAttemptController::class, 'index']);
    Route::delete('/failed-attempt/old', [FailedLoginAttemptController::class, 'destroy']);

    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index']);
    Route::get('/notifications/unread', [NotificationController::class, 'unread']);
    Route::patch('/notifications/{notification}/read', [NotificationController::class, 'markAsRead']);
    Route::patch('/notifications/read-all', [NotificationController::class, 'markAllAsRead']);
    Route::delete('/notifications/{notification}', [NotificationController::class, 'destroy']);
});


// Driver Routes
Route::middleware(['auth:sanctum', 'role:driver'])->group(function () {

    // Tracking Sessions
    Route::post('/tracking-sessions/start', [TrackingSessionController::class, 'start']);
    Route::post('/tracking-sessions/end', [TrackingSessionController::class, 'end']);
    Route::get('/tracking-sessions/active', [TrackingSessionController::class, 'active']);

    // Locations
    Route::post('/locations', [LocationController::class, 'store']);
    Route::get('/locations/history', [LocationController::class, 'history']);
    Route::post('/locations/sync', [LocationController::class, 'sync']);
});
