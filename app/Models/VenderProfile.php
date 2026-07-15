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
        'status',
        'cnic_number',
        'cnic_front_path',
        'cnic_back_path',
        'verified_at',
        'verified_by',
        'rejection_reason',
        'niche_category',
    ];

    protected $casts = [
        'verified_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function products()
    {
        return $this->hasMany(Product::class, 'vendor_id', 'user_id');
    }

    public function verifiedBy()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}