<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class VenueArea extends Model
{
    protected $fillable = [
        'cafe_id',
        'area_type_id',
        'name',
        'capacity',
        'base_price',
        'cooperation_scheme',
        'cooperation_label',
        'minimum_spend',
        'dp_percentage',
        'dp_deadline_hours',
        'operating_hours',
        'facilities',
        'illustration_kind',
        'photo_path',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'facilities' => 'array',
            'is_active' => 'boolean',
        ];
    }

    /** Foto area; bila belum ada, memakai foto cafe. */
    public function coverPhoto(): ?string
    {
        return $this->photo_path ?: $this->cafe?->photo_path;
    }

    public function cafe(): BelongsTo
    {
        return $this->belongsTo(Cafe::class, 'cafe_id');
    }

    public function areaType(): BelongsTo
    {
        return $this->belongsTo(MasterAreaType::class, 'area_type_id');
    }

    public function blocks(): HasMany
    {
        return $this->hasMany(AreaBlock::class, 'venue_area_id');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class, 'venue_area_id');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class, 'venue_area_id')->where('is_visible', true)->latest();
    }

    public function allReviews(): HasMany
    {
        return $this->hasMany(Review::class, 'venue_area_id')->latest();
    }

    public function messages(): HasMany
    {
        return $this->hasMany(VenueMessage::class, 'venue_area_id')->latest();
    }

    public function averageRating(): ?string
    {
        $avg = $this->reviews()->avg('rating');
        return $avg ? number_format((float) $avg, 1) : null;
    }

    public function dpAmount(): int
    {
        return (int) round($this->base_price * ($this->dp_percentage / 100));
    }
}
