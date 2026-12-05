<?php

namespace App\Http\Requests;

use App\Models\MasterItem;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MasterItemRequest extends FormRequest
{
    /**
     * Access is already limited by the auth middleware on the route.
     */
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'form_token' => ['nullable', 'uuid'],
            'nama' => ['required', 'string', 'max:255'],
            'item_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_image' => ['nullable', 'boolean'],
            'harga_beli' => ['required', 'integer', 'min:0', 'max:2147483647'],
            'laba' => ['required', 'integer', 'min:0', 'max:2147483647'],
            'supplier' => ['required', Rule::in(MasterItem::SUPPLIERS)],
            'jenis' => ['required', Rule::in(MasterItem::JENIS)],
            'categories' => ['nullable', 'array'],
            'categories.*' => ['integer', 'distinct', Rule::exists('categories', 'id')->whereNull('deleted_at')],
        ];
    }
}
