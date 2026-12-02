<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VenueMessage extends Model
{
    protected $fillable = [
        'venue_area_id',
        'sender_id',
        'sender_name',
        'message',
        'reply',
        'replied_by',
        'replied_at',
    ];

    protected function casts(): array
    {
        return ['replied_at' => 'datetime'];
    }

    public function area(): BelongsTo
    {
        return $this->belongsTo(VenueArea::class, 'venue_area_id');
    }

    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sender_id');
    }
}
