<?php

use App\Http\Controllers\TripApiController;
use Illuminate\Support\Facades\Route;

Route::get('/trips', [TripApiController::class, 'index'])
    ->name('api.trips.index');
