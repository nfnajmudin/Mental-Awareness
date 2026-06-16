<?php

namespace App\Services;

use App\Models\Response;
use App\Models\Summary;
use App\Support\AssessmentOptions;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ResponseService
{
    public function __construct(
        protected RecommendationService $recommendationService
    ) {}

    public function storeResponses($user, array $responses): array
    {
        return DB::transaction(function () use ($user, $responses) {
            $subtotals = array_fill_keys(array_keys(AssessmentOptions::CATEGORIES), 0);

            foreach ($responses as $response) {
                $storedResponse = Response::updateOrCreate(
                    [
                        'user_id' => $user->id,
                        'question_id' => $response['question_id'],
                    ],
                    ['answer_id' => $response['answer_id']]
                );

                $storedResponse->loadMissing('question', 'answer');
                $category = $storedResponse->question->category;

                if (! array_key_exists($category, $subtotals)) {
                    throw ValidationException::withMessages([
                        'responses' => "Question {$storedResponse->question_id} has an invalid category.",
                    ]);
                }

                $subtotals[$category] += $storedResponse->answer->score;
            }

            $results = [];

            foreach (AssessmentOptions::CATEGORIES as $category => $label) {
                $subtotal = $subtotals[$category];
                $score = $subtotal * 2;
                $setting = $this->recommendationService->classify($category, $score);

                $results[$category] = [
                    'category' => $label,
                    'subtotal' => $subtotal,
                    'score' => $score,
                    'severity' => $setting->severity,
                    'recommendations' => $this->recommendationService
                        ->recommendations($category, $setting->severity),
                ];
            }

            Summary::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'summary' => $this->buildSummary($results),
                    'results' => $results,
                ]
            );

            return $results;
        });
    }

    private function buildSummary(array $results): string
    {
        return collect($results)
            ->map(fn (array $result) => sprintf(
                '%s score: %d (%s).',
                $result['category'],
                $result['score'],
                $result['severity']
            ))
            ->implode(' ');
    }
}
