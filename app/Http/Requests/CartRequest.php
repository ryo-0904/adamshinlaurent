<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CartRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        // store と update でルールを切り替え
        return match ($this->method()) {
            'POST' => [
                'item_id' => 'required|exists:items,id',
                'color_id' => 'required|exists:item_colors,id',
                'size_id' => 'required|exists:item_sizes,id',
                'carts_quantity' => 'required|integer|min:1',
            ],
            'PATCH', 'PUT' => [
                'carts_quantity' => 'required|integer|min:1',
            ],
            default => [],
        };
    }

    /**
     * カスタムメッセージ
     */
    public function messages(): array
    {
        return [
            'item_id.required' => '商品情報が取得できませんでした。',
            'item_id.exists' => '指定された商品が存在しません。',
            'item_option_id.exists' => '選択されたオプションが存在しません。',
            'carts_quantity.required' => '数量を入力してください。',
            'carts_quantity.integer' => '数量は整数で入力してください。',
            'carts_quantity.min' => '数量は1以上で入力してください。',
        ];
    }
}
