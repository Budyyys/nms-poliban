<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NetworkStatistic extends Model
{
    protected $fillable = [
        'device_id',
        'download_bps',
        'upload_bps',
        'latency',
        'packet_loss',
        'active_users',
    ];

    public function device()
    {
        return $this->belongsTo(Device::class);
    }
}