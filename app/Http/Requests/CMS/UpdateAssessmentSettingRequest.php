<?php

namespace App\Http\Requests\CMS;

class UpdateAssessmentSettingRequest extends StoreAssessmentSettingRequest
{
    protected function validateNoOverlap(\Illuminate\Validation\Validator $validator): void
    {
        if ($validator->errors()->isNotEmpty()) {
            return;
        }

        $query = \App\Models\AssessmentSetting::query()
            ->where('id', '!=', $this->route('assessment_setting')->id)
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
