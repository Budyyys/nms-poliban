<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    protected $fillable = [
        'ticket_number',
        'building_id',
        'device_id',
        'user_id',
        'location',
        'description',
        'attachment',
        'status'
    ];

    public function building()
    {
        return $this->belongsTo(Building::class);
    }

    public function device()
    {
        return $this->belongsTo(Device::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function assignment()
    {
        return $this->hasOne(TicketAssignment::class);
    }

    public function work()
    {
        return $this->hasOne(TicketWork::class);
    }

    public function histories()
    {
        return $this->hasMany(TicketHistory::class);
    }

    public function replacementRequests()
    {
        return $this->hasMany(
            DeviceReplacementRequest::class
        );
    }

    public function replacementRequest()
    {
        return $this->hasOne(
            DeviceReplacementRequest::class
        )->latestOfMany();
    }

    public function replacements()
    {
        return $this->hasMany(
            DeviceReplacement::class
        );
    }

    public function escalation()
    {
        return $this->hasOne(
            TicketEscalation::class
        );
    }

}