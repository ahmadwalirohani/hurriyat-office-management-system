<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateItemRequeset extends FormRequest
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
            'type' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'department' => 'nullable|string|max:255',
            'code' => 'required|string|unique:item_inventories,code'. (request()->input('is_update') == 'true' ? ',' . request()->input("id") . ',id' : ''),
            'image' => 'nullable|image|max:2048',  // max file size 2MB
            'current_stock' => 'required|numeric|min:0',
            'reserve_stock' => 'nullable|numeric|min:0',
            'opening_stock' => 'nullable|numeric|min:0',
            'remarks' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            //'is_first_stock' => 'nullable|boolean',
            //'status' => 'nullable|boolean',
        ];
    }
}
