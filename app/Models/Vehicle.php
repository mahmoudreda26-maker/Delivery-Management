<?php

namespace App\Models;

use App\Models\ActivityLog;
use App\Models\Location;
use App\Traits\BelongsToCompany;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Vehicle extends Model
{
    use BelongsToCompany;
    
    protected $fillable = [
        'user_id',
        'plate_number',
        'model',
        'type',
        'status',
        'year',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function locations()
    {
        return $this->hasMany(Location::class);
    }
    public function latestLocation()
    {
        return $this->hasOne(Location::class)->latestOfMany();
    }
    public function driver(): BelongsTo
    {

        return $this->belongsTo(User::class, 'user_id');
    }

    public function activityLogs(): MorphMany
    {
        return $this->morphMany(ActivityLog::class, 'subject');
    }
    public function trackingSessions(): HasMany
    {
        return $this->hasMany(TrackingSession::class);
    }

  

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }
}
