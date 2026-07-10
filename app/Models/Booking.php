<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'customer_name', 
        'customer_phone', 
        'booking_time', 
        'service_id', 
        'status', 
        'notes'
    ];

    protected $casts = [
        'booking_time' => 'datetime',
    ];

    public function service()
    {
        return $this->belongsTo(Service::class);
    }
}
