<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = ['invoice_code', 'user_id', 'customer_id', 'booking_id', 'total_amount', 'pay_amount', 'change_amount'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
    
    public function items()
    {
        return $this->hasMany(TransactionItem::class);
    }
    
    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }
}
