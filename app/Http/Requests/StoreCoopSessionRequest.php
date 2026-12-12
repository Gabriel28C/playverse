<?php

namespace App\Http\Requests;

use App\Models\Community;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreCoopSessionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'game_id' => ['required', 'integer', Rule::exists('games', 'id')->where('is_active', true)],
            'community_id' => ['nullable', 'integer', Rule::exists('communities', 'id')],
            'title' => ['required', 'string', 'min:8', 'max:120'],
            'description' => ['required', 'string', 'min:20', 'max:2000'],
            'platform' => ['required', Rule::in(array_keys(config('playverse.platforms')))],
            'skill_level' => ['required', Rule::in(array_keys(config('playverse.skill_levels')))],
            'scheduled_at' => ['required', 'date', 'after:now', 'before:+1 year'],
            'max_players' => ['required', 'integer', 'min:2', 'max:20'],
            'voice_chat' => ['nullable', 'boolean'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {
                if (! $this->filled('community_id')) {
                    return;
                }

                $community = Community::find($this->integer('community_id'));

                if (! $community || ! $community->isMember($this->user())) {
                    $validator->errors()->add('community_id', 'Debes pertenecer a la comunidad para crear una partida en su nombre.');
                }
            },
        ];
    }

    public function attributes(): array
    {
        return [
            'game_id' => 'juego',
            'community_id' => 'comunidad',
            'title' => 'título',
            'description' => 'descripción',
            'platform' => 'plataforma',
            'skill_level' => 'nivel',
            'scheduled_at' => 'fecha y hora',
            'max_players' => 'número de jugadores',
        ];
    }
}
