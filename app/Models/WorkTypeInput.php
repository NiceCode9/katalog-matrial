<?php

namespace App\Models;

use Database\Factories\WorkTypeInputFactory;
use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Guarded([])]
class WorkTypeInput extends Model
{
    /** @use HasFactory<WorkTypeInputFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'min_value' => 'float',
            'max_value' => 'float',
            'step' => 'float',
            'default_value' => 'float',
        ];
    }

    public function workType(): BelongsTo
    {
        return $this->belongsTo(WorkType::class);
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }
}
