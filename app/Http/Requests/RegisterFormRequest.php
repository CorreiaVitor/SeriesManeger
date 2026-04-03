<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterFormRequest extends FormRequest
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
            'name' => ['required', 'min:3'],
            'email' => ['required'],
            'password' => ['required', 'min:6', 'confirmed'],
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'O campo nome é obrigatório',
            'name.min' => 'O nome deve conter no minímo :min caracteres',
            'email.required' => 'O campo email é obrigatório',
            'password.required' => 'A campo senha é obrigatório',
            'password.min' => 'A senha deve conter no minímo :min caracteres',
            'password.confirmed' => 'O campo senha e repetir senha devem  ser iguais',
        ];
    }
}
