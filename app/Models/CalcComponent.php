<?php

namespace App\Models;

use Database\Factories\CalcComponentFactory;
use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Guarded([])]
class CalcComponent extends Model
{
    /** @use HasFactory<CalcComponentFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'ratio' => 'float',
            'min_qty' => 'float',
        ];
    }

    public function calcMethod(): BelongsTo
    {
        return $this->belongsTo(CalcMethod::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
