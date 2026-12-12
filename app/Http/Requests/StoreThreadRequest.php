<?php

namespace App\Http\Requests;

use App\Models\Community;
use App\Models\Thread;
use Illuminate\Foundation\Http\FormRequest;

class StoreThreadRequest extends FormRequest
{
    public function authorize(): bool
    {
        $community = $this->route('community');

        return $community instanceof Community
            && $this->user()->can('create', [Thread::class, $community]);
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'min:8', 'max:160'],
            'body' => ['required', 'string', 'min:20', 'max:10000'],
        ];
    }

    public function attributes(): array
    {
        return [
            'title' => 'título',
            'body' => 'mensaje',
        ];
    }
}
