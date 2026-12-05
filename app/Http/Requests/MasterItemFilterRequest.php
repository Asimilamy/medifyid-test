<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Filters shared by the item list and the Excel download.
 */
class MasterItemFilterRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'kode' => ['nullable', 'string', 'max:255'],
            'nama' => ['nullable', 'string', 'max:255'],
            'hargamin' => ['nullable', 'numeric'],
            'hargamax' => ['nullable', 'numeric'],
        ];
    }
}
