<?php

namespace App\Http\Requests;

use App\Models\Order;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'decoration_id' => ['required', 'integer', Rule::exists('decorations', 'id')->where('is_active', true)],
            'event_date' => ['required', 'date', 'after_or_equal:today'],
            'event_location' => ['required', 'string', 'min:5', 'max:500'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $date = $this->input('event_date');

            if ($date && ! Order::isDateAvailable($date)) {
                $validator->errors()->add('event_date', 'Tanggal sudah terisi, pilih tanggal lain.');
            }
        });
    }

    public function messages(): array
    {
        return [
            'event_date.after_or_equal' => 'Tanggal acara tidak boleh di masa lalu.',
            'event_location.min' => 'Lokasi acara minimal 5 karakter.',
        ];
    }
}
