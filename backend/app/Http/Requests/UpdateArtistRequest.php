<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateArtistRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'genre' => ['nullable', 'string', 'max:100'],
            'profile_pic_url' => ['nullable', 'string', 'max:255'],
        ];
    }
}
