<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class Reservation extends Model
{
    // ─── Status Constants ────────────────────────────────────────────────────

    const STATUS_PENDING   = 'pending';
    const STATUS_CONFIRMED = 'confirmed';
    const STATUS_CANCELLED = 'cancelled';
    const STATUS_COMPLETED = 'completed';

    protected $fillable = [
        'reservation_code', 'table_id', 'name', 'phone', 'email',
        'date', 'time', 'people_count', 'status', 'notes',
    ];

    protected $casts = [
        'date'         => 'date',
        'people_count' => 'integer',
    ];

    // ─── Boot ───────────────────────────────────────────────────────────────

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (Reservation $reservation) {
            if (empty($reservation->reservation_code)) {
                $reservation->reservation_code = self::generateCode();
            }
        });
    }

    public static function generateCode(): string
    {
        do {
            $code = 'RSV-' . strtoupper(Str::random(8));
        } while (self::where('reservation_code', $code)->exists());

        return $code;
    }

    // ─── Relationships ───────────────────────────────────────────────────────

    public function meja(): BelongsTo
    {
        return $this->belongsTo(Table::class, 'table_id');
    }

    public function order(): HasOne
    {
        return $this->hasOne(Order::class);
    }

    // ─── Scopes ─────────────────────────────────────────────────────────────

    public function scopeActive($query)
    {
        return $query->whereIn('status', [self::STATUS_PENDING, self::STATUS_CONFIRMED]);
    }

    public function scopeUpcoming($query)
    {
        return $query->where('date', '>=', now()->toDateString())->orderBy('date')->orderBy('time');
    }

    // ─── Accessors ──────────────────────────────────────────────────────────

    public function getStatusLabelAttribute(): string
    {
        return config('warkop.reservation_statuses')[$this->status] ?? ucfirst($this->status);
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING   => 'badge-warning',
            self::STATUS_CONFIRMED => 'badge-success',
            self::STATUS_CANCELLED => 'badge-danger',
            self::STATUS_COMPLETED => 'badge-secondary',
            default                => 'badge-secondary',
        };
    }

    public function getFormattedDateAttribute(): string
    {
        return $this->date->translatedFormat('l, d F Y');
    }

    public function getEndTimeAttribute(): string
    {
        $duration = config('warkop.reservation_duration_hours', 2);
        $start    = \Carbon\Carbon::createFromFormat('H:i', $this->time);
        return $start->addHours($duration)->format('H:i');
    }

    public function getWhatsappLinkAttribute(): string
    {
        $number  = config('warkop.whatsapp_number');
        $message = urlencode(
            "Halo Warkop DKI 93, saya ingin konfirmasi reservasi saya:\n" .
            "Kode: {$this->reservation_code}\n" .
            "Nama: {$this->name}\n" .
            "Tanggal: {$this->formatted_date}\n" .
            "Jam: {$this->time} - {$this->end_time}\n" .
            "Meja: {$this->meja->number}\n" .
            "Jumlah orang: {$this->people_count}"
        );
        return "https://wa.me/{$number}?text={$message}";
    }
}
