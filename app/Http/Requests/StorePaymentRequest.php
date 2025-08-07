<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePaymentRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'resident_id' => 'required|exists:residents,id',
            'payment_category_id' => 'required|exists:payment_categories,id',
            'amount' => 'required|numeric|min:0',
            'method' => 'required|in:cash,transfer',
            'period' => 'required|string|regex:/^\d{4}-\d{2}$/',
            'payment_date' => 'required|date',
            'notes' => 'nullable|string|max:1000',
        ];
    }

    /**
     * Get custom error messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'resident_id.required' => 'Warga wajib dipilih.',
            'resident_id.exists' => 'Warga yang dipilih tidak valid.',
            'payment_category_id.required' => 'Kategori pembayaran wajib dipilih.',
            'payment_category_id.exists' => 'Kategori pembayaran yang dipilih tidak valid.',
            'amount.required' => 'Jumlah pembayaran wajib diisi.',
            'amount.numeric' => 'Jumlah pembayaran harus berupa angka.',
            'amount.min' => 'Jumlah pembayaran minimal 0.',
            'method.required' => 'Metode pembayaran wajib dipilih.',
            'method.in' => 'Metode pembayaran harus Tunai atau Transfer.',
            'period.required' => 'Periode pembayaran wajib diisi.',
            'period.regex' => 'Format periode harus YYYY-MM.',
            'payment_date.required' => 'Tanggal pembayaran wajib diisi.',
            'payment_date.date' => 'Format tanggal pembayaran tidak valid.',
        ];
    }
}