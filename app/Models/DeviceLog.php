<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeviceLog extends Model
{
    protected $fillable = [
        'device_id',
        'status',
        'started_at',
        'ended_at',
        'duration_minutes',
        'message'
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'ended_at'   => 'datetime',
    ];

    public function device()
    {
        return $this->belongsTo(Device::class);
    }
}