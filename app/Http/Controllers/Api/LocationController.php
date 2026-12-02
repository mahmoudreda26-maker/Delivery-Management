<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\LocationHistoryRequest;
use App\Http\Requests\LocationRequest;
use App\Http\Resources\LocationResource;
use App\Http\Resources\TrackingResource;
use App\Models\Vehicle;
use App\Services\LocationService;
use App\Services\TrackingService;
use App\Traits\ApiResponse;
use App\Http\Requests\SyncLocationsRequest;

class LocationController extends Controller
{
    use ApiResponse;

    public function store(
        LocationRequest $request,
        TrackingService $trackingService
    ) {
        $location = $trackingService->updateAndBroadcastLocation(
            $request->user(),
            $request->validated()
        );

        return $this->success(
            new LocationResource($location),
            'Operation successful',
            201
        );
    }

    public function history(
        LocationHistoryRequest $request,
        LocationService $locationService
    ) {
        $vehicle = $request->user()->vehicle;

        abort_if(!$vehicle, 422, 'No vehicle assigned.');

        $data = array_merge(
            $request->validated(),
            ['vehicle_id' => $vehicle->id]
        );

        $locations = $locationService->history($data);

        return $this->success(
            LocationResource::collection($locations),
            'Location history retrieved successfully.'
        );
    }

    public function latest(
        Vehicle $vehicle,
        LocationService $locationService
    ) {
        $location = $locationService->latest($vehicle);

        if (!$location) {
            return $this->success(
                null,
                'No location found for this vehicle.'
            );
        }

        return $this->success(
            new TrackingResource($location),
            'Latest location retrieved successfully.'
        );
    }

    public function latestLocations(LocationService $locationService)
    {
        $locations = $locationService->latestLocations();

        return $this->success(
            LocationResource::collection($locations),
            'Latest locations retrieved successfully.'
        );
    }
    public function sync(
        SyncLocationsRequest $request,
        LocationService $locationService
    ) {
        $result = $locationService->syncLocations(
            $request->validated('locations')
        );

        return $this->success(
            $result,
            'Locations synced successfully.'
        );
    }
}
