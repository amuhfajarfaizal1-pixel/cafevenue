<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cafe extends Model
{
    protected $fillable = [
        'owner_id',
        'category_id',
        'name',
        'branch_name',
        'district',
        'address',
        'distance_km',
        'phone',
        'bank_name',
        'bank_account_number',
        'bank_account_holder',
        'operating_hours',
        'venue_rules',
        'refund_policy',
        'description',
        'cover_theme',
        'photo_path',
        'verification_status',
        'verification_note',
        'verified_at',
        'verified_by',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'distance_km' => 'decimal:2',
            'verified_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(MasterCategory::class, 'category_id');
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function areas(): HasMany
    {
        return $this->hasMany(VenueArea::class, 'cafe_id');
    }

    public function menus(): HasMany
    {
        return $this->hasMany(CafeMenu::class, 'cafe_id');
    }

    public function fullName(): string
    {
        return $this->branch_name ? "{$this->name} ({$this->branch_name})" : $this->name;
    }

    public function verificationLabel(): array
    {
        return match ($this->verification_status) {
            'verified' => ['Terverifikasi', 'ok'],
            'revision' => ['Perlu Perbaikan', 'warn'],
            'rejected' => ['Ditolak', 'bad'],
            default => ['Menunggu Verifikasi', 'info'],
        };
    }
}
