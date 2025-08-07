<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateResidentRequest extends FormRequest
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
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'required|string|max:500',
            'house_number' => 'required|string|max:10',
            'resident_type_id' => 'required|exists:resident_types,id',
            'user_id' => 'nullable|exists:users,id|unique:residents,user_id,' . $this->route('resident')->id,
            'is_active' => 'boolean',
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
            'name.required' => 'Nama warga wajib diisi.',
            'address.required' => 'Alamat warga wajib diisi.',
            'house_number.required' => 'Nomor rumah wajib diisi.',
            'resident_type_id.required' => 'Jenis warga wajib dipilih.',
            'resident_type_id.exists' => 'Jenis warga yang dipilih tidak valid.',
            'user_id.exists' => 'Akun pengguna yang dipilih tidak valid.',
            'user_id.unique' => 'Akun pengguna sudah terhubung dengan warga lain.',
        ];
    }
}