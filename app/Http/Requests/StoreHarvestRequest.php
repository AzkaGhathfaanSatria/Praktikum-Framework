<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreHarvestRequest extends FormRequest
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
            'commodity_name' => 'required|string|max:255', // Nama komoditas wajib diisi 
            'weight_kg' => 'required|numeric|min:1',       // Berat wajib angka dan minimal 1 
            'harvest_date' => 'required|date',
            //
        ];
    }
}
