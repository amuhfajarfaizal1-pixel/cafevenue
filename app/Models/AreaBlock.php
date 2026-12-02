<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AreaBlock extends Model
{
    protected $fillable = ['venue_area_id', 'blocked_date', 'start_time', 'end_time', 'reason', 'created_by'];

    protected function casts(): array
    {
        return ['blocked_date' => 'date'];
    }

    public function area(): BelongsTo
    {
        return $this->belongsTo(VenueArea::class, 'venue_area_id');
    }
}
