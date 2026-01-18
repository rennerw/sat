<?php

namespace App\Http\Requests\Client;

use App\Models\Client;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class UpdateRequest extends FormRequest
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
            'nome' => 'required|min:3|max:255',
            'cpf' => [
                'required',
                'regex:/\d{3}\.\d{3}\.\d{3}\-\d{2}/m',
                Rule::unique("clients",'cpf')->ignore($this->route('client')->id)
            ],
            'telefone' => 'required|max:14|min:13',
            'email' => 'required|email|max:255',
            'cep' => 'required|regex:/\d{5}\-\d{3}/m|max:9|min:9',
            'rua' => 'required|max:255|min:3',
            'bairro' => 'required|max:255|min:3',
            'numero' => 'required|max:10|min:1',
            'complemento' => 'nullable|max:255|min:3',
            'cidade' => 'required|max:255',
            'uf' => 'required|regex:/[A-Z][A-Z]/'
        ];
    }
}
