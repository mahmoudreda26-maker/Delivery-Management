<?php

namespace App\Services;

use App\Events\TrackingSessionEnded;
use App\Events\TrackingSessionStarted;
use App\Models\TrackingSession;
use App\Models\User;
use App\Models\Vehicle;
use App\Repositories\TrackingSessionRepository;
use Illuminate\Pagination\CursorPaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TrackingSessionService
{
    public function __construct(
        protected TrackingSessionRepository $trackingSessionRepository
    ) {}


    public function start(User $driver): TrackingSession
    {
        $trackingSession = DB::transaction(function () use ($driver) {

            // Lock driver row
            $driver = User::whereKey($driver->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Get assigned vehicle
            $vehicle = $driver->vehicle;

            if (!$vehicle) {
                throw ValidationException::withMessages([
                    'vehicle' => [
                        'No vehicle is assigned to the current driver.'
                    ],
                ]);
            }

            // Lock vehicle row
            $vehicle = Vehicle::whereKey($vehicle->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Check active session for driver
            $activeSession = $this->trackingSessionRepository
                ->active($driver);

            if ($activeSession) {
                throw ValidationException::withMessages([
                    'session' => [
                        'Driver already has an active tracking session.'
                    ],
                ]);
            }

            // Check active session for vehicle
            $vehicleInUse = $this->trackingSessionRepository
                ->activeByVehicle($vehicle);

            if ($vehicleInUse) {
                throw ValidationException::withMessages([
                    'vehicle' => [
                        'VEHICLE_ALREADY_IN_USE'
                    ],
                ]);
            }

            // Create tracking session
            return $this->trackingSessionRepository
                ->start($driver, $vehicle);
        });

        event(new TrackingSessionStarted($trackingSession));

        return $trackingSession;
    }


    public function end(User $driver): TrackingSession
    {
        $trackingSession = DB::transaction(function () use ($driver) {

            $session = $this->trackingSessionRepository->active($driver);

            if (!$session) {
                throw ValidationException::withMessages([
                    'session' => [
                        'No active tracking session found.'
                    ],
                ]);
            }

            $endedSession = $this->trackingSessionRepository->end($driver);

            $endedSession->vehicle()->update([
                'status' => 'idle',
            ]);

            return $endedSession;
        });

        event(new TrackingSessionEnded($trackingSession));

        return $trackingSession;
    }

    public function active(User $driver): ?TrackingSession
    {
        return $this->trackingSessionRepository->active($driver);
    }

    public function getAll()
    {
        return $this->trackingSessionRepository->getAll();
    }


    public function getLocations(
        TrackingSession $session,
        int $limit = 100,
        ?string $cursor = null
    ): CursorPaginator {
        return $this->trackingSessionRepository->getLocations(
            $session,
            $limit,
            $cursor
        );
    }
}
