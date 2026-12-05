<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CategoryFilterRequest extends FormRequest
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
        ];
    }
}
