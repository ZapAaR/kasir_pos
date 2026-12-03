<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class SaleStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'idempotency_key' => [
                'required',
                'uuid',
            ],

            'payment_method' => [
                'required',
                'in:cash',
            ],

            'paid_amount' => [
                'required',
                'numeric',
                'min:0',
                'regex:/^\d{1,10}(?:\.\d{1,2})?$/D',
            ],

            'notes' => [
                'nullable',
                'string',
                'max:1000',
            ],

            'items' => [
                'required',
                'array',
                'min:1',
            ],

            'items.*.product_id' => [
                'required',
                'integer',
                'distinct',
                'exists:products,id',
            ],

            'items.*.quantity' => [
                'required',
                'integer',
                'min:1',
                'max:4294967295',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'idempotency_key.required' => 'ID transaksi wajib diisi.',
            'idempotency_key.uuid' => 'ID transaksi tidak valid.',

            'payment_method.required' => 'Metode pembayaran wajib dipilih.',
            'payment_method.in' => 'PHASE 8 hanya mendukung pembayaran tunai.',

            'paid_amount.required' => 'Jumlah pembayaran wajib diisi.',
            'paid_amount.min' => 'Jumlah pembayaran tidak boleh negatif.',
            'paid_amount.regex' => 'Jumlah pembayaran maksimal memiliki dua angka desimal.',

            'items.required' => 'Keranjang belanja masih kosong.',
            'items.min' => 'Minimal harus ada satu produk.',

            'items.*.product_id.required' => 'Produk wajib dipilih.',
            'items.*.product_id.exists' => 'Produk tidak ditemukan.',
            'items.*.product_id.distinct' => 'Produk tidak boleh dimasukkan dua kali.',

            'items.*.quantity.required' => 'Jumlah produk wajib diisi.',
            'items.*.quantity.min' => 'Jumlah produk minimal satu.',
        ];
    }
}
