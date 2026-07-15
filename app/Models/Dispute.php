<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Dispute extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'vendor_id',
        'raised_by',
        'assigned_admin_id',
        'type',
        'status',
        'description',
        'evidence_photo_paths',
        'resolution_notes',
        'resolution_type',
        'refund_amount',
    ];

    protected $casts = [
        'evidence_photo_paths' => 'array',
        'refund_amount' => 'decimal:2',
        'resolved_at' => 'datetime',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function vendor()
    {
        return $this->belongsTo(User::class, 'vendor_id');
    }

    public function buyer()
    {
        return $this->belongsTo(User::class, 'raised_by');
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'assigned_admin_id');
    }

    public function messages()
    {
        return $this->hasMany(DisputeMessage::class);
    }

    public function scopeOpen(Builder $query): Builder
    {
        return $query->whereNotIn('status', ['resolved', 'rejected']);
    }

    public function resolve(string $resolutionType, ?string $notes = null, ?float $refundAmount = null): void
    {
        $this->update([
            'status' => 'resolved',
            'resolution_type' => $resolutionType,
            'resolution_notes' => $notes,
            'refund_amount' => $refundAmount,
            'resolved_at' => now(),
        ]);
    }
}