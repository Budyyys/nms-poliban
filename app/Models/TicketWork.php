<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TicketWork extends Model
{
    protected $fillable = [
        'ticket_id',
        'technician_id',
        'work_description',
        'before_photo',
        'after_photo',
        'completed_at'
    ];

    protected $casts = [
        'completed_at' => 'datetime'
    ];

    public function ticket()
    {
        return $this->belongsTo(Ticket::class);
    }

    public function technician()
    {
        return $this->belongsTo(
            User::class,
            'technician_id'
        );
    }
}