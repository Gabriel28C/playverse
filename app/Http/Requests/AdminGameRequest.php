<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AdminGameRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->is_admin === true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:80'],
            'genre' => ['required', 'string', 'min:2', 'max:60'],
            'icon' => ['required', 'string', 'max:8'],
            'color_from' => ['required', 'string', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'color_to' => ['required', 'string', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'description' => ['required', 'string', 'min:20', 'max:1000'],
            'developer' => ['nullable', 'string', 'max:120'],
            'publisher' => ['nullable', 'string', 'max:120'],
            'release_date' => ['nullable', 'date'],
            'platforms' => ['nullable', 'string', 'max:300'],
            'official_url' => ['nullable', 'url', 'max:255'],
            'players_label' => ['nullable', 'string', 'max:40'],
            'is_featured' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'nombre',
            'genre' => 'género',
            'icon' => 'icono',
            'color_from' => 'color inicial',
            'color_to' => 'color final',
            'description' => 'descripción',
            'developer' => 'desarrollador',
            'publisher' => 'distribuidora',
            'release_date' => 'fecha de lanzamiento',
            'platforms' => 'plataformas',
            'official_url' => 'sitio oficial',
            'players_label' => 'jugadores',
            'sort_order' => 'orden',
        ];
    }
}
