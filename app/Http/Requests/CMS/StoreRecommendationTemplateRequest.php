<?php

namespace App\Http\Requests\CMS;

use App\Support\AssessmentOptions;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreRecommendationTemplateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'category' => ['required', Rule::in(array_keys(AssessmentOptions::CATEGORIES))],
            'severity' => ['required', Rule::in(AssessmentOptions::SEVERITIES)],
            'recommendation' => ['required', 'string', 'max:5000'],
        ];
    }
}
