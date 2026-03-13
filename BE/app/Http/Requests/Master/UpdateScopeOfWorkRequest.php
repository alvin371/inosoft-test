<?php

namespace App\Http\Requests\Master;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateScopeOfWorkRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'code' => ['nullable', 'string', 'max:100', Rule::unique('scope_of_works', 'code')->ignore($this->route('id'))],
            'name' => ['sometimes', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'service_type_id' => ['nullable', 'uuid', 'exists:service_types,id'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
