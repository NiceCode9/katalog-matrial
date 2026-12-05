<?php

namespace App\Http\Requests;

use App\Models\WorkType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CalculateRequest extends FormRequest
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
        $rules = [
            'work' => ['required', 'string', Rule::exists('work_types', 'slug')->where('is_active', true)],
            'method' => ['required', 'string'],
            'wastage' => ['nullable', 'numeric', 'min:0', 'max:50'],
            'inputs' => ['required', 'array'],
            'openings' => ['nullable', 'array'],
        ];

        $workType = WorkType::query()
            ->where('slug', $this->input('work'))
            ->where('is_active', true)
            ->with('inputs')
            ->first();

        if (! $workType) {
            return $rules;
        }

        $rules['method'][] = Rule::exists('calc_methods', 'code')
            ->where('work_type_id', $workType->id)
            ->where('is_active', true);

        foreach ($workType->inputs as $input) {
            $rules['inputs.'.$input->code] = [
                'required',
                'numeric',
                'min:'.($input->min_value ?? 0),
                'max:'.($input->max_value ?? 999999),
            ];

            if (in_array($input->role, ['sides', 'coats'], true)) {
                $rules['inputs.'.$input->code][] = 'integer';
            }
        }

        foreach (array_keys((array) $this->input('openings', [])) as $openingId) {
            $rules['openings.'.$openingId] = ['integer', 'min:0', 'max:50'];
        }

        return $rules;
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'work.required' => 'Jenis pekerjaan wajib dipilih.',
            'work.exists' => 'Jenis pekerjaan tidak tersedia.',
            'method.required' => 'Metode perhitungan wajib dipilih.',
            'method.exists' => 'Metode tidak cocok dengan jenis pekerjaan.',
            'inputs.required' => 'Dimensi pekerjaan wajib diisi.',
            'inputs.*.required' => 'Dimensi wajib diisi.',
            'inputs.*.numeric' => 'Dimensi harus berupa angka.',
            'inputs.*.min' => 'Nilai dimensi terlalu kecil.',
            'inputs.*.max' => 'Nilai dimensi terlalu besar.',
            'openings.*.integer' => 'Jumlah bukaan harus bilangan bulat.',
            'openings.*.max' => 'Jumlah bukaan maksimal 50.',
        ];
    }
}
