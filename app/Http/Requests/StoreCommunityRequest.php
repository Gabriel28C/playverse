<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCommunityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'game_id' => ['required', 'integer', Rule::exists('games', 'id')->where('is_active', true)],
            'name' => ['required', 'string', 'min:4', 'max:80'],
            'tagline' => ['required', 'string', 'min:8', 'max:140'],
            'description' => ['required', 'string', 'min:30', 'max:3000'],
            'rules' => ['nullable', 'string', 'max:5000'],
            'icon' => ['required', 'string', 'max:8'],
            'accent_color' => ['required', 'string', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'visibility' => ['required', Rule::in(['public', 'private'])],
        ];
    }

    public function messages(): array
    {
        return [
            'description.min' => 'Cuéntale a la comunidad un poco más sobre su propósito (mínimo 30 caracteres).',
            'game_id.exists' => 'El juego seleccionado no está disponible.',
        ];
    }

    public function attributes(): array
    {
        return [
            'game_id' => 'juego',
            'tagline' => 'lema',
            'description' => 'descripción',
            'rules' => 'normas',
            'icon' => 'icono',
            'accent_color' => 'color de acento',
            'visibility' => 'visibilidad',
        ];
    }
}
