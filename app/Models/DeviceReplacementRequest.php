<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeviceReplacementRequest extends Model
{
    protected $fillable = [

        'ticket_id',

        'device_id',

        'requested_by',

        'approved_by',

        'reason',

        'status',

        'approval_notes',

        'requested_at',

        'approved_at',

        'completed_at',

    ];

    protected $casts = [

        'approved_at' => 'datetime',

        'completed_at' => 'datetime',

    ];

    public function ticket()
    {
        return $this->belongsTo(Ticket::class);
    }

    public function device()
    {
        return $this->belongsTo(Device::class);
    }

    public function requester()
    {
        return $this->belongsTo(
            User::class,
            'requested_by'
        );
    }

    public function approver()
    {
        return $this->belongsTo(
            User::class,
            'approved_by'
        );
    }

    public function replacement()
    {
        return $this->hasOne(
            DeviceReplacement::class,
            'replacement_request_id'
        );
    }
}