<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreReportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'reportable_type' => ['required', Rule::in(['thread', 'reply', 'direct_message', 'user'])],
            'reportable_id' => ['required', 'integer', 'min:1'],
            'reason' => ['required', Rule::in(array_keys(config('playverse.report_reasons')))],
            'details' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
