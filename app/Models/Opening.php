<?php

namespace App\Models;

use Database\Factories\OpeningFactory;
use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Guarded([])]
class Opening extends Model
{
    /** @use HasFactory<OpeningFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'area_m2' => 'float',
        ];
    }

    public function workType(): BelongsTo
    {
        return $this->belongsTo(WorkType::class);
    }
}
