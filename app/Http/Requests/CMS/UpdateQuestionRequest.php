<?php

namespace App\Http\Requests\CMS;

use App\Support\AssessmentOptions;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateQuestionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('questions', 'name')->ignore($this->route('question')),
            ],
            'remarks' => ['required', 'string', 'max:255'],
            'category' => ['required', Rule::in(array_keys(AssessmentOptions::CATEGORIES))],
        ];
    }
}
