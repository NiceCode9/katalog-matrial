<?php

namespace App\Models;

use Database\Factories\FleetFactory;
use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Guarded([])]
class Fleet extends Model
{
    /** @use HasFactory<FleetFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'capacity_ton' => 'float',
            'capacity_m3' => 'float',
            'is_active' => 'boolean',
        ];
    }
}
