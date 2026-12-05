<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreInquiryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'type' => ['required', Rule::in(['rfq', 'credit_application', 'document_request', 'sample_request', 'contact'])],
            'source' => ['nullable', Rule::in(['katalog', 'kalkulator', 'layanan', 'product', 'home', 'rfq'])],
            'submission_token' => ['required', 'uuid'],
            'company_name' => ['nullable', 'string', 'max:190'],
            'pic_name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:30', 'regex:/^[0-9+\-\s()]+$/'],
            'email' => ['required', 'email', 'max:190'],
            'project_name' => ['nullable', 'string', 'max:190'],
            'project_value_range' => ['nullable', 'string', 'max:60'],
            'payment_pref' => ['nullable', Rule::in(['cash', 'top14', 'top30', 'top60'])],
            'message' => ['nullable', 'string', 'max:5000'],
            'boq' => ['nullable', 'file', 'mimes:pdf,xlsx,xls,doc,docx,dwg', 'max:25600'],
            'consent' => ['accepted'],
            'website' => ['prohibited'],
            'payload' => ['nullable', 'array'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'consent.accepted' => 'Anda harus menyetujui penggunaan data untuk penawaran.',
            'boq.max' => 'File BoQ maksimal 25 MB.',
            'boq.mimes' => 'Format file BoQ harus PDF, Excel, Word, atau DWG.',
            'website.prohibited' => 'Pengiriman ditolak.',
        ];
    }
}
