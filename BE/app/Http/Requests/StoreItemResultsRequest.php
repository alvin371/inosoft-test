<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreItemResultsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'results' => ['required', 'array', 'min:1'],
            'results.*.inspection_parameter_id' => ['required', 'uuid', 'exists:inspection_parameters,id'],
            'results.*.result_value' => ['nullable', 'string', 'max:500'],
            'results.*.result_status' => ['nullable', 'in:pass,fail,na,pending'],
            'results.*.notes' => ['nullable', 'string'],
        ];
    }
}
