<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $guarded = ['id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    } // Kasir
    public function items()
    {
        return $this->hasMany(TransactionItem::class);
    }
}
