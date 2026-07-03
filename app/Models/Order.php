<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'customer_id',
        'vendor_id',
        'total_amount',
        'shipping_address',
        'status',
        'payment_method',
        'payment_status'
    ];

    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function vendor()
    {
        return $this->belongsTo(User::class, 'vendor_id');
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    public function itemCOunt()
    {
        return $this->items->sum('quantity');
    }

    public function isDelivered()
    {
        return $this->status === 'delivered';
    }

    public function isPaid()
    {
        return $this->payment_status === 'paid';
    }
}
