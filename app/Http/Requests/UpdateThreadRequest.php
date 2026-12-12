<?php

namespace App\Http\Requests;

use App\Models\Thread;
use Illuminate\Foundation\Http\FormRequest;

class UpdateThreadRequest extends FormRequest
{
    public function authorize(): bool
    {
        $thread = $this->route('thread');

        return $thread instanceof Thread && $this->user()->can('update', $thread);
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'min:8', 'max:160'],
            'body' => ['required', 'string', 'min:20', 'max:10000'],
        ];
    }
}
