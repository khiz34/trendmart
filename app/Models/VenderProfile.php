<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VenderProfile extends Model
{
    protected $fillable = [
        'user_id',
        'store_name',
        'store_description',
        'store_logo',
        'phone',
        'address',
        'commission_rate',
        'status'
    ];

    public function user ()
    {
        return $this->belongsTo(User::class);
    }

    public function products()
    {
        return $this->hasMany(Product::class, 'vendor_id', 'user_id');
    }
}
