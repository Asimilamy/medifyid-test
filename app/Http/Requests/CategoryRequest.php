<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CategoryRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        // The route has no category when creating, so nothing is ignored then.
        $unique = Rule::unique('categories', 'kode')
            ->ignore($this->route('category'))
            ->whereNull('deleted_at');

        return [
            'kode' => ['required', 'string', 'max:50', $unique],
            'nama' => ['required', 'string', 'max:255'],
        ];
    }
}
