
<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DriverController;
use App\Http\Controllers\TripController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VehicleController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');

Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:5,1')
    ->name('login.authenticate');

Route::middleware('auth')->group(function () {

    Route::get('/change-password', [AuthController::class, 'showChangePassword'])
        ->name('password.change');

    Route::post('/change-password', [AuthController::class, 'changePassword'])
        ->name('password.update');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

});

Route::middleware(['auth', 'password.changed'])->group(function () {

    Route::resource('trips', TripController::class)
        ->except(['show']);

    Route::resource('vehicles', VehicleController::class)
        ->except(['show']);

    Route::resource('drivers', DriverController::class)
        ->except(['show']);

    Route::resource('users', UserController::class)
        ->except(['show']);

});
