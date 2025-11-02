<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ItemsEditRequest extends FormRequest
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
            'sales_price' => 'required|numeric|min:0',
            'before_tax_price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:item_categories,id',
            'item_sex' => 'required|in:mens,womens,unisex',
            'published_date' => 'required|date',
            'display_end_date' => 'nullable|date|after_or_equal:published_date',
            'is_displayable' => 'boolean',
            'description' => 'nullable|string|max:5000',
            'memo' => 'nullable|string|max:5000',
        ];
    }
}
