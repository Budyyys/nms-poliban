<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, SoftDeletes, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'google_id',
        'avatar',
        'role'
    ];

    protected $hidden = [
        'password',
        'remember_token'
    ];
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function tickets()
{
    return $this->hasMany(Ticket::class);
}

public function assignments()
{
    return $this->hasMany(
        TicketAssignment::class,
        'technician_id'
    );
}

public function works()
{
    return $this->hasMany(
        TicketWork::class,
        'technician_id'
    );
}

public function histories()
{
    return $this->hasMany(TicketHistory::class);
}

/**
 * Permohonan yang dibuat Teknisi
 */
public function replacementRequests()
{
    return $this->hasMany(
        DeviceReplacementRequest::class,
        'requested_by'
    );
}

/**
 * Approval Kepala UPA
 */
public function approvedReplacementRequests()
{
    return $this->hasMany(
        DeviceReplacementRequest::class,
        'approved_by'
    );
}

/**
 * Pergantian yang dikerjakan Teknisi
 */
public function deviceReplacements()
{
    return $this->hasMany(
        DeviceReplacement::class,
        'replaced_by'
    );
}

public function ticketEscalations()
{
    return $this->hasMany(
        TicketEscalation::class,
        'reported_by'
    );
}
}
