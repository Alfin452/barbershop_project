<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $guarded = ['id']; // Izinkan semua kolom diisi kecuali ID

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Relasi
    public function schedules()
    {
        return $this->hasMany(Schedule::class);
    }
    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
    public function payrolls()
    {
        return $this->hasMany(Payroll::class);
    }

    // Helper untuk cek role
    public function isAdmin()
    {
        return $this->role === 'admin';
    }
    public function isEmployee()
    {
        return $this->role === 'employee';
    }
}
