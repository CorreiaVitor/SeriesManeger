<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SeriesFormRequest extends FormRequest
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
            'series_name' => ['required', 'min:3'],
            'season_number' => ['required', 'integer'],
            'episode_number' => ['required', 'integer'],
        ];
    }

    public function messages()
    {
        return [
            'series_name.required' => 'Preencher a série',
            'series_name.min' => 'A Série deve conter no minímo 3 caracteres',
            'season_number.required' => 'Preencher o numero de temporadas',
            'season_number.integer' => 'A Temporada deve ser números inteiros',
            'episode_number.required' => 'Preencher o numero de episódio',
            'episode_number.integer' => 'Os episódios devem ser números inteiros',
        ];
    }

}
