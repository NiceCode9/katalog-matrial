<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreInquiryRequest;
use App\Models\Inquiry;
use App\Services\CartService;
use App\Services\InquiryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RfqController extends Controller
{
    public function __construct(
        public CartService $cart,
        public InquiryService $inquiries,
    ) {}

    public function create(): View
    {
        return view('rfq.create', [
            'items' => $this->cart->items(),
        ]);
    }

    public function store(StoreInquiryRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($existing = Inquiry::query()->where('submission_token', $data['submission_token'])->first()) {
            session(['inquiry_code' => $existing->code]);

            return redirect()->route('rfq.success', $existing->code);
        }

        $inquiry = $this->inquiries->create($data, $this->cart->items(), $request->file('boq'));

        $this->cart->clear();
        session(['inquiry_code' => $inquiry->code]);

        return redirect()->route('rfq.success', $inquiry->code);
    }

    public function success(Inquiry $inquiry): View
    {
        abort_unless(session('inquiry_code') === $inquiry->code, 404);

        $inquiry->load('items');

        return view('rfq.success', [
            'inquiry' => $inquiry,
        ]);
    }
}
