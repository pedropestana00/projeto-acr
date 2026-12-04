<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class UpdateProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        if (Auth::user() == null) {
            return false;
        }
        if (!Auth::user()->isAdmin) {
            return false;
        }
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
            'name' => 'required|min:3|max:255',
            'desc' => 'required|min:5|max:255',
            'material' => 'nullable|max:120',
            'cat' => 'required|exists:categories,id',
            'cost' => 'required|numeric|min:0.01|max:999999.99',
            'img' => 'nullable|string|max:500',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'O Nome da mobília é obrigatório.',
            'name.min' => 'O Nome da mobília deve ter pelo menos 3 caracteres.',
            'desc.required' => 'A Descrição é obrigatória.',
            'desc.min' => 'A Descrição deve ter pelo menos 5 caracteres.',
            'cat.required' => 'A Categoria é obrigatória.',
            'cost.required' => 'O Preço é obrigatório.',
            'cost.numeric' => 'O Preço tem de ser um valor numérico.',
            'img.url' => 'O URL da imagem não é válido.',
        ];
    }
}