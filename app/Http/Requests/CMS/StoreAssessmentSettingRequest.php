<?php

namespace App\Http\Requests\CMS;

use App\Support\AssessmentOptions;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreAssessmentSettingRequest extends FormRequest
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
            'min_score' => ['required', 'integer', 'min:0'],
            'max_score' => ['nullable', 'integer', 'gte:min_score'],
        ];
    }

    public function after(): array
    {
        return [fn (Validator $validator) => $this->validateNoOverlap($validator)];
    }

    protected function validateNoOverlap(Validator $validator): void
    {
        if ($validator->errors()->isNotEmpty()) {
            return;
        }

        $query = \App\Models\AssessmentSetting::query()
            ->where('category', $this->input('category'))
            ->where('min_score', '<=', $this->input('max_score') ?? PHP_INT_MAX)
            ->where(function ($range) {
                $range->whereNull('max_score')
                    ->orWhere('max_score', '>=', $this->integer('min_score'));
            });

        if ($query->exists()) {
            $validator->errors()->add('min_score', 'This score range overlaps an existing range.');
        }
    }
}
