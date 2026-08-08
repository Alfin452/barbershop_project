<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'user_id',
        'customer_name', 
        'customer_phone',
        'customer_address',
        'booking_time', 
        'service_id', 
        'services',
        'products',
        'status', 
        'notes'
    ];

    protected $casts = [
        'booking_time' => 'datetime',
        'services' => 'array',
        'products' => 'array',
    ];

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
