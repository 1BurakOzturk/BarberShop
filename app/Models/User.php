<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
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

    // ── Relationships ───────────────────────────────────────

    /**
     * Appointments where this user is the customer.
     */
    public function customerAppointments(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Appointment::class, 'customer_id');
    }

    /**
     * Appointments where this user is the barber.
     */
    public function barberAppointments(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Appointment::class, 'barber_id');
    }

    /**
     * Days off for this barber.
     */
    public function daysOff(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(BarberDayOff::class, 'barber_id');
    }

    // ── Helpers ──────────────────────────────────────────────

    public function isOwner(): bool
    {
        return $this->hasRole('owner');
    }

    public function isBarber(): bool
    {
        return $this->hasRole('barber');
    }

    public function isCustomer(): bool
    {
        return $this->hasRole('customer');
    }
}
