<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class StoreCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        if (Auth::user() == null || !Auth::user()->isAdmin) {
            return false;
        }
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|min:2|max:255',
            'desc' => 'nullable|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'O Nome da categoria é obrigatório.',
            'name.min' => 'O Nome da categoria deve ter pelo menos 2 caracteres.',
            'name.max' => 'O Nome da categoria não pode exceder 255 caracteres.',
        ];
    }
}
