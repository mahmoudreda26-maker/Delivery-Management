<?php

namespace App\Repositories;

use App\Models\TrackingSession;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Pagination\CursorPaginator;

class TrackingSessionRepository
{

    public function active(User $driver): ?TrackingSession
    {
        return TrackingSession::where('driver_id', $driver->id)
            ->where('status', 'active')
            ->latest('started_at')
            ->first();
    }

    public function activeByVehicle(Vehicle $vehicle): ?TrackingSession
    {
        return TrackingSession::where('vehicle_id', $vehicle->id)
            ->where('status', 'active')
            ->first();
    }

    public function start(User $driver,Vehicle $vehicle): TrackingSession {
        return TrackingSession::create([
            'driver_id' => $driver->id,
            'vehicle_id' => $vehicle->id,
            'started_at' => now(),
            'status' => 'active',
        ]);
    }

    public function end(User $driver): ?TrackingSession
    {
        $session = TrackingSession::where('driver_id', $driver->id)->where('status', 'active')->latest('started_at')->first();
        if (!$session) {
            return null;
        }
        $session->update(['ended_at' => now(), 'status' => 'completed',]);
        return $session->fresh();
    }

    public function getAll()
    {
        return TrackingSession::with(['driver', 'vehicle',])->latest('started_at')->get();
    }

    public function getLocations(
        TrackingSession $session,
        int $limit = 100,
        ?string $cursor = null
    ): CursorPaginator {
        return $session->locations()
            ->orderBy('recorded_at', 'asc')
            ->orderBy('id', 'asc')
            ->cursorPaginate($limit, ['*'], 'cursor', $cursor);
    }

    public function findSessionForLocation(int $driverId, string $recordedAt): ?TrackingSession
    {
        return TrackingSession::query()
            ->where('driver_id', $driverId)
            ->where('started_at', '<=', $recordedAt)
            ->where(function ($query) use ($recordedAt) {
                $query->whereNull('ended_at')
                    ->orWhere('ended_at', '>=', $recordedAt);
            })
            ->first();
    }
}
