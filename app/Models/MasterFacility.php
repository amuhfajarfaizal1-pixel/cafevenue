<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MasterFacility extends Model
{
    protected $fillable = ['name', 'slug', 'icon', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }
}
