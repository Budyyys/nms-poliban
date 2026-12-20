<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeviceReplacement extends Model
{
    protected $fillable = [

        'replacement_request_id',

        'ticket_id',

        'device_id',

        'old_hostname',

        'new_hostname',

        'old_ip_address',

        'new_ip_address',

        'old_mac_address',

        'new_mac_address',

        'old_interface',

        'new_interface',

        'replaced_by',

        'replaced_at'

    ];

    protected $casts = [

        'replaced_at' => 'datetime',

    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    /**
     * Request pergantian perangkat
     */
    public function replacementRequest()
    {
        return $this->belongsTo(
            DeviceReplacementRequest::class,
            'replacement_request_id'
        );
    }

    /**
     * Ticket asal
     */
    public function ticket()
    {
        return $this->belongsTo(
            Ticket::class
        );
    }

    /**
     * Device yang diganti
     */
    public function device()
    {
        return $this->belongsTo(
            Device::class
        );
    }

    /**
     * Teknisi yang melakukan pergantian
     */
    public function replacedBy()
    {
        return $this->belongsTo(
            User::class,
            'replaced_by'
        );
    }
}