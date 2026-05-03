<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $methods = implode(',', array_keys(config('warkop.payment_methods')));

        return [
            'customer_name'   => ['required', 'string', 'max:100'],
            'customer_phone'  => ['required', 'string', 'regex:/^(\+62|62|0)8[1-9][0-9]{6,12}$/'],
            'customer_email'  => ['required', 'email', 'max:150'],
            'payment_method'  => ['required', 'string', "in:{$methods}"],
            'reservation_id'  => ['nullable', 'integer', 'exists:reservations,id'],
            'notes'           => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'customer_name.required'  => 'Nama wajib diisi.',
            'customer_phone.required' => 'Nomor HP wajib diisi.',
            'customer_phone.regex'    => 'Format nomor HP tidak valid.',
            'customer_email.required' => 'Email wajib diisi.',
            'customer_email.email'    => 'Format email tidak valid.',
            'payment_method.required' => 'Metode pembayaran wajib dipilih.',
            'payment_method.in'       => 'Metode pembayaran tidak valid.',
        ];
    }
}
