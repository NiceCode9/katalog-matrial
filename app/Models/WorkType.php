<?php

namespace App\Models;

use Database\Factories\WorkTypeFactory;
use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Guarded([])]
class WorkType extends Model
{
    /** @use HasFactory<WorkTypeFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'default_wastage' => 'float',
            'show_in_mini' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function inputs(): HasMany
    {
        return $this->hasMany(WorkTypeInput::class);
    }

    public function openings(): HasMany
    {
        return $this->hasMany(Opening::class);
    }

    public function methods(): HasMany
    {
        return $this->hasMany(CalcMethod::class);
    }
}
