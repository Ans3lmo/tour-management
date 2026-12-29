<?php

namespace App\Http\Controllers;

use App\Models\Trip;
use Illuminate\Http\JsonResponse;

class TripApiController extends Controller
{
    public function index(): JsonResponse
    {
        $trips = Trip::select(
            'id',
            'origin',
            'destination',
            'departure_at',
            'arrival_at',
            'vehicle_id',
            'driver_id'
        )
            ->orderBy('departure_at')
            ->get();

        return response()->json($trips, 200);
    }
}
