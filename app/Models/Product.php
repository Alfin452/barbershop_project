<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $guarded = ['id'];

    public function stockLogs()
    {
        return $this->hasMany(StockLog::class);
    }

    public function latestLog()
    {
        // Mengambil log stok terakhir untuk melihat siapa user-nya
        return $this->hasOne(StockLog::class)->latestOfMany();
    }
}
