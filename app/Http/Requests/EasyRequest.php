<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EasyRequest extends FormRequest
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
        $regras =[
            'nome' => ['required', 'min:3'],
            'descricao' => ['required', 'unique:easy,descricao,' . $this->id],
        ];
        return $regras;
    }

    public function messages()
    {
        return [
            'nome.required' => 'O campo nome é obrigatório.',
            'nome.min' => 'O campo nome deve ter no mínimo 3 caracteres.',
            'descricao.required' => 'O campo descrição é obrigatório.',
            'descricao.unique' => 'A descrição já existe no sistema.',
        ];
    }
}
