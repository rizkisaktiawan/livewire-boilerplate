<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Activitylog\Models\Activity as SpatieActivity;

class ActivityLog extends SpatieActivity
{
    use HasFactory, HasUlids;

    protected $table = 'activity_log';

    protected $fillable = [
        'log_name',
        'description',
        'subject_type',
        'subject_id',
        'event',
        'causer_type',
        'causer_id',
        'action',
        'ip_address',
        'properties',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'causer_id');
    }

    public function getActionAttribute($value)
    {
        return $value ?? $this->getProperty('action');
    }

    public function getIpAddressAttribute($value)
    {
        return $value ?? $this->getProperty('ip_address');
    }
}
