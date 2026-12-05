<?php

namespace App\Models;

use Database\Factories\CalcMethodFactory;
use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Guarded([])]
class CalcMethod extends Model
{
    /** @use HasFactory<CalcMethodFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'options' => 'array',
            'is_default' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function workType(): BelongsTo
    {
        return $this->belongsTo(WorkType::class);
    }

    public function components(): HasMany
    {
        return $this->hasMany(CalcComponent::class);
    }
}
