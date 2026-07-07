<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreHasilPanenRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
{
    return true;
}

public function rules(): array
{
    return [
        'nama_komoditas' => 'required|string|max:255',
        'jumlah_kg'      => 'required|numeric|min:1',
        'tanggal_panen'  => 'required|date',
    ];
}
}