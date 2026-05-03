<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Table extends Model
{
    protected $fillable = [
        'number', 'capacity', 'location', 'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'capacity'  => 'integer',
    ];

    // ─── Relationships ───────────────────────────────────────────────────────

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }

    // ─── Scopes ─────────────────────────────────────────────────────────────

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('number');
    }

    /**
     * Meja yang tersedia pada tanggal & time slot tertentu.
     * Mengecualikan reservasi yang dibatalkan.
     */
    public function scopeAvailableAt($query, string $date, string $time)
    {
        return $query->where('is_active', true)
            ->whereDoesntHave('reservations', function ($q) use ($date, $time) {
                $q->where('date', $date)
                  ->where('time', $time)
                  ->whereNotIn('status', ['cancelled']);
            });
    }

    // ─── Accessors ──────────────────────────────────────────────────────────

    public function getLocationLabelAttribute(): string
    {
        return config('warkop.table_locations')[$this->location] ?? ucfirst($this->location);
    }

    public function getDisplayNameAttribute(): string
    {
        return "Meja {$this->number} ({$this->location_label}, {$this->capacity} orang)";
    }
}
