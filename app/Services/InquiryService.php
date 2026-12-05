<?php

namespace App\Services;

use App\Mail\NewInquiryMail;
use App\Models\Inquiry;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class InquiryService
{
    /**
     * @param  array<string, mixed>  $data
     * @param  array<int, array{product: Product, qty: float, unit_price: int, tier_label: ?string, subtotal: int}>  $cartItems
     */
    public function create(array $data, array $cartItems, ?UploadedFile $boq = null): Inquiry
    {
        if ($existing = Inquiry::query()->where('submission_token', $data['submission_token'])->first()) {
            return $existing;
        }

        $filePath = $boq?->store('boq', 'local');

        $inquiry = DB::transaction(function () use ($data, $cartItems, $boq, $filePath) {
            $prefix = 'RFQ-'.now()->format('Ymd').'-';

            for ($attempt = 0; $attempt < 3; $attempt++) {
                $code = $prefix.str_pad(Inquiry::query()->where('code', 'like', $prefix.'%')->count() + 1 + $attempt, 4, '0', STR_PAD_LEFT);

                try {
                    $inquiry = Inquiry::query()->create([
                        ...Arr::except($data, ['boq', 'consent', 'payload', 'website']),
                        'code' => $code,
                        'source' => $data['source'] ?? 'rfq',
                        'file_path' => $filePath,
                        'file_name' => $boq?->getClientOriginalName(),
                        'payload' => [
                            ...($data['payload'] ?? []),
                            'mode' => $data['mode'] ?? null,
                            'cart_item_count' => count($cartItems),
                        ],
                        'status' => 'baru',
                        'consented_at' => now(),
                    ]);

                    foreach ($cartItems as $sortOrder => $item) {
                        $inquiry->items()->create([
                            'product_id' => $item['product']->id,
                            'product_name' => $item['product']->name,
                            'sku' => $item['product']->sku,
                            'unit' => $item['product']->sellUnit?->symbol ?? '',
                            'qty' => $item['qty'],
                            'unit_price' => $item['unit_price'],
                            'tier_label' => $item['tier_label'],
                            'sort_order' => $sortOrder,
                        ]);
                    }

                    return $inquiry;
                } catch (UniqueConstraintViolationException $exception) {
                    if ($attempt === 2) {
                        throw $exception;
                    }
                }
            }
        });

        try {
            Mail::to(Setting::get('rfq_email', config('mail.from.address')))
                ->send(new NewInquiryMail($inquiry));
        } catch (\Throwable $exception) {
            report($exception);
        }

        return $inquiry;
    }
}
