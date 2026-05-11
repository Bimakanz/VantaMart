<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'user_id',
        'vanmart_id',
        'jumlah',
        'total_harga',
        'status_pembayaran',
        'metode_pembayaran',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function vanmart()
    {
        return $this->belongsTo(Vanmart::class);
    }
}
