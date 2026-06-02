<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Override;

class StoreMusicRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'string|required|max:255',
            'album' => 'string|required|max:255',
            'artista' => 'string|required|max:255',
            'duration_seconds' => 'integer|required|max:1000',
        ];
    }

    #[Override]
    public function messages()
    {
        return [
            'name.string' => "O nome da música deve ser uma String",
            'album.string' => "O album da música deve ser uma String",
            'artista.string' => "O artista da música deve ser uma String",
            'name.required' => "O nome da música deve existir",
            'album.required' => "O album da música deve existir",
            'artista.required' => "O artista da música deve existir",
        ];
    }
}


