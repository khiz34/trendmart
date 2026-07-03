<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'order_id',
        'user_id',
        'amount',
        'payment_method';
        'status',
        'transaction_id',
        'notes'
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function isSuccessful()
    {
        return $this->status === 'paid';
    }

    public function isCode()
    {
        return $this->payment_method === 'cod';
    }
}
