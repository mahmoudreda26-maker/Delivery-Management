<?php

namespace App\Support;

enum ApiErrorCode: string
{
    // Authentication
    case UNAUTHENTICATED = 'UNAUTHENTICATED';
    case INVALID_CREDENTIALS = 'INVALID_CREDENTIALS';
    case REFRESH_TOKEN_INVALID = 'REFRESH_TOKEN_INVALID';
    case REFRESH_TOKEN_EXPIRED = 'REFRESH_TOKEN_EXPIRED';
    case REFRESH_TOKEN_REUSED = 'REFRESH_TOKEN_REUSED';

    // Authorization
    case FORBIDDEN = 'FORBIDDEN';

    // Validation
    case VALIDATION_FAILED = 'VALIDATION_FAILED';
    case INVALID_LOCATION = 'INVALID_LOCATION';
    case INVALID_RECORDED_AT = 'INVALID_RECORDED_AT';
    case ACCURACY_OUT_OF_RANGE = 'ACCURACY_OUT_OF_RANGE';
    case BATCH_TOO_LARGE = 'BATCH_TOO_LARGE';

    // Tracking
    case DRIVER_ALREADY_TRACKING = 'DRIVER_ALREADY_TRACKING';
    case NO_ASSIGNED_VEHICLE = 'NO_ASSIGNED_VEHICLE';
    case VEHICLE_ALREADY_IN_USE = 'VEHICLE_ALREADY_IN_USE';
    case TRACKING_INSTANCE_ALREADY_ACTIVE = 'TRACKING_INSTANCE_ALREADY_ACTIVE';
    case NO_ACTIVE_SESSION = 'NO_ACTIVE_SESSION';
    case SESSION_NOT_FOUND = 'SESSION_NOT_FOUND';

    // Resources
    case RECORD_NOT_FOUND = 'RECORD_NOT_FOUND';

    // Rate Limiting
    case RATE_LIMITED = 'RATE_LIMITED';

    // Server Errors
    case INTERNAL_SERVER_ERROR = 'INTERNAL_SERVER_ERROR';
    case SERVICE_UNAVAILABLE = 'SERVICE_UNAVAILABLE';

    public function status(): int
    {
        return match ($this) {
            self::UNAUTHENTICATED,
            self::INVALID_CREDENTIALS,
            self::REFRESH_TOKEN_INVALID,
            self::REFRESH_TOKEN_EXPIRED,
            self::REFRESH_TOKEN_REUSED => 401,

            self::FORBIDDEN => 403,

            self::SESSION_NOT_FOUND,
            self::RECORD_NOT_FOUND => 404,

            self::DRIVER_ALREADY_TRACKING,
            self::VEHICLE_ALREADY_IN_USE,
            self::TRACKING_INSTANCE_ALREADY_ACTIVE => 409,

            self::RATE_LIMITED => 429,

            self::INTERNAL_SERVER_ERROR => 500,

            self::SERVICE_UNAVAILABLE => 503,

            default => 422,
        };
    }
}