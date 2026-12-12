<?php

namespace App\Http\Requests;

use App\Models\Community;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCommunityRequest extends FormRequest
{
    public function authorize(): bool
    {
        $community = $this->route('community');

        return $community instanceof Community
            && $this->user()->can('update', $community);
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
}
