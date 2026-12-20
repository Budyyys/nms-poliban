<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TicketEscalation extends Model
{
    protected $fillable = [

        'ticket_id',

        'reported_by',

        'reason',

        'overdue_days',

        'status',

        'reported_at',

    ];

    protected $casts = [

        'reported_at' => 'datetime',

    ];

    /**
     * Ticket yang dieskalasi
     */
    public function ticket()
    {
        return $this->belongsTo(
            Ticket::class
        );
    }

    /**
     * Kepala Divisi Jaringan yang membuat laporan
     */
    public function reporter()
    {
        return $this->belongsTo(
            User::class,
            'reported_by'
        );
    }
}