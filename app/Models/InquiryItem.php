<?php

namespace App\Models;

use Database\Factories\InquiryItemFactory;
use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Guarded([])]
class InquiryItem extends Model
{
    /** @use HasFactory<InquiryItemFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'qty' => 'float',
            'unit_price' => 'integer',
        ];
    }

    public function inquiry(): BelongsTo
    {
        return $this->belongsTo(Inquiry::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
