<?php

namespace App\Services;

use App\Models\AssessmentSetting;
use App\Models\RecommendationTemplate;
use Illuminate\Validation\ValidationException;

class RecommendationService
{
    public function classify(string $category, int $score): AssessmentSetting
    {
        $setting = AssessmentSetting::query()
            ->where('category', $category)
            ->where('min_score', '<=', $score)
            ->where(function ($query) use ($score) {
                $query->whereNull('max_score')
                    ->orWhere('max_score', '>=', $score);
            })
            ->orderByDesc('min_score')
            ->first();

        if (! $setting) {
            throw ValidationException::withMessages([
                'responses' => "No severity range is configured for {$category} at score {$score}.",
            ]);
        }

        return $setting;
    }

    public function recommendations(string $category, string $severity): array
    {
        return RecommendationTemplate::query()
            ->where('category', $category)
            ->where('severity', $severity)
            ->orderBy('id')
            ->pluck('recommendation')
            ->all();
    }
}
