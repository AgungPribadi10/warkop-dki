<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class Order extends Model
{
    // ─── Status Constants ────────────────────────────────────────────────────

    const STATUS_PENDING   = 'pending';
    const STATUS_PAID      = 'paid';
    const STATUS_CANCELLED = 'cancelled';

    protected $fillable = [
        'order_code', 'reservation_id', 'customer_name', 'customer_phone',
        'customer_email', 'subtotal', 'tax', 'total', 'status', 'notes',
    ];

    protected $casts = [
        'subtotal' => 'integer',
        'tax'      => 'integer',
        'total'    => 'integer',
    ];

    // ─── Boot ───────────────────────────────────────────────────────────────

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (Order $order) {
            if (empty($order->order_code)) {
                $order->order_code = self::generateCode();
            }
        });
    }

    public static function generateCode(): string
    {
        do {
            $code = 'WD-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4));
        } while (self::where('order_code', $code)->exists());

        return $code;
    }

    // ─── Relationships ───────────────────────────────────────────────────────

    public function reservation(): BelongsTo
    {
        return $this->belongsTo(Reservation::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }

    // ─── Scopes ─────────────────────────────────────────────────────────────

    public function scopeLatestFirst($query)
    {
        return $query->latest();
    }

    // ─── Accessors ──────────────────────────────────────────────────────────

    public function getStatusLabelAttribute(): string
    {
        return config('warkop.order_statuses')[$this->status] ?? ucfirst($this->status);
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING   => 'badge-warning',
            self::STATUS_PAID      => 'badge-success',
            self::STATUS_CANCELLED => 'badge-danger',
            default                => 'badge-secondary',
        };
    }

    public function getFormattedTotalAttribute(): string
    {
        return 'Rp ' . number_format($this->total, 0, ',', '.');
    }

    public function getFormattedSubtotalAttribute(): string
    {
        return 'Rp ' . number_format($this->subtotal, 0, ',', '.');
    }

    public function getFormattedTaxAttribute(): string
    {
        return 'Rp ' . number_format($this->tax, 0, ',', '.');
    }

    public function getWhatsappLinkAttribute(): string
    {
        $number  = config('warkop.whatsapp_number');
        $message = urlencode(
            "Halo Warkop DKI 93! Saya ingin konfirmasi pesanan:\n" .
            "Kode Order: {$this->order_code}\n" .
            "Nama: {$this->customer_name}\n" .
            "Total: {$this->formatted_total}\n" .
            "Status: {$this->status_label}"
        );
        return "https://wa.me/{$number}?text={$message}";
    }
}
