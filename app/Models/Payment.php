<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    // ─── Status Constants ────────────────────────────────────────────────────

    const STATUS_PENDING = 'pending';
    const STATUS_PAID    = 'paid';
    const STATUS_FAILED  = 'failed';

    protected $fillable = [
        'order_id', 'payment_method', 'payment_status',
        'amount', 'external_id', 'paid_at',
    ];

    protected $casts = [
        'amount'  => 'integer',
        'paid_at' => 'datetime',
    ];

    // ─── Relationships ───────────────────────────────────────────────────────

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    // ─── Accessors ──────────────────────────────────────────────────────────

    public function getStatusLabelAttribute(): string
    {
        return config('warkop.payment_statuses')[$this->payment_status] ?? ucfirst($this->payment_status);
    }

    public function getMethodLabelAttribute(): string
    {
        return config('warkop.payment_methods')[$this->payment_method] ?? ucfirst($this->payment_method);
    }

    public function getFormattedAmountAttribute(): string
    {
        return 'Rp ' . number_format($this->amount, 0, ',', '.');
    }
}
