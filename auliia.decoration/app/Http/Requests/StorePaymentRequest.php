<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'type' => ['required', Rule::in(['dp', 'pelunasan'])],
            'proof_image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ];
    }

    public function attributes(): array
    {
        return [
            'type' => 'jenis pembayaran',
            'proof_image' => 'bukti pembayaran',
        ];
    }

    public function messages(): array
    {
        return [
            'proof_image.image' => 'Bukti pembayaran harus berupa gambar.',
            'proof_image.max' => 'Ukuran bukti pembayaran maksimal 4 MB.',
        ];
    }
}
