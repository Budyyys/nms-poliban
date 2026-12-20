<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Device extends Model
{
    protected $fillable = [
        'building_id',
        'device_type_id',
        'nama_device',
        'hostname',
        'ip_address',
        'mac_address',
        'interface',
        'status',
        'last_seen_at',
        'mikrotik_netwatch_id',
        'mikrotik_lease_id',
    ];

    protected $casts = [
        'last_seen_at' => 'datetime',
        'connected_users' => 'integer'
    ];

    public function building()
    {
        return $this->belongsTo(Building::class);
    }

    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }
    
    public function deviceType()
    {
        return $this->belongsTo(DeviceType::class);
    }

    public function logs()
    {
        return $this->hasMany(DeviceLog::class);
    }
    
    public function latestStatistic()
    {
        return $this->hasOne(NetworkStatistic::class)
        ->latestOfMany();
    }

    public function replacementRequests()
{
    return $this->hasMany(DeviceReplacementRequest::class);
}

public function replacements()
    {
        return $this->hasMany(
            DeviceReplacement::class
        );
    }
}