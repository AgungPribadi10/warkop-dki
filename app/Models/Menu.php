<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Menu extends Model
{
    protected $fillable = [
        'category_id', 'name', 'slug', 'description',
        'price', 'image', 'is_available',
    ];

    protected $casts = [
        'price'        => 'integer',
        'is_available' => 'boolean',
    ];

    // ─── Boot ───────────────────────────────────────────────────────────────

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (Menu $menu) {
            if (empty($menu->slug)) {
                $menu->slug = Str::slug($menu->name);
            }
        });
    }

    // ─── Relationships ───────────────────────────────────────────────────────

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    // ─── Scopes ─────────────────────────────────────────────────────────────

    public function scopeAvailable($query)
    {
        return $query->where('is_available', true);
    }

    // ─── Accessors ──────────────────────────────────────────────────────────

    public function getFormattedPriceAttribute(): string
    {
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }

    public function getImageUrlAttribute(): string
    {
        if ($this->image) {
            return asset('storage/' . $this->image);
        }

        $localMenuPath = 'assets/img/menu/';
        $extensions = ['jpg', 'jpeg', 'png', 'webp'];

        foreach ($extensions as $ext) {
            $filename = $this->name . '.' . $ext;

            if (file_exists(public_path($localMenuPath . $filename))) {
                return asset($localMenuPath . $filename);
            }
        }

        // Check for hero images as a secondary fallback if any exist
        foreach ($extensions as $ext) {
            if (file_exists(public_path('assets/img/hero/' . $this->name . '.' . $ext))) {
                return asset('assets/img/hero/' . $this->name . '.' . $ext);
            }
        }

        return 'https://via.placeholder.com/600x600?text=' . urlencode($this->name);
    }
}
