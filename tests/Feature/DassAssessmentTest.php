<?php

namespace Tests\Feature;

use App\Models\Answer;
use App\Models\AssessmentSetting;
use App\Models\Question;
use App\Models\RecommendationTemplate;
use App\Models\Summary;
use App\Models\User;
use App\Services\ResponseService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DassAssessmentTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_scores_each_category_and_multiplies_subtotals_by_two(): void
    {
        $user = User::create([
            'user_name' => 'assessment-user',
            'full_name' => 'Assessment User',
            'password' => 'password123',
            'role' => 'user',
        ]);

        foreach (['depression', 'anxiety', 'stress'] as $category) {
            AssessmentSetting::create([
                'category' => $category,
                'severity' => 'Normal',
                'min_score' => 0,
                'max_score' => 100,
            ]);

            RecommendationTemplate::create([
                'category' => $category,
                'severity' => 'Normal',
                'recommendation' => "Configured {$category} recommendation.",
            ]);
        }

        $responses = [
            $this->responseData($user, 'depression', 1),
            $this->responseData($user, 'anxiety', 2),
            $this->responseData($user, 'stress', 3),
        ];

        $results = app(ResponseService::class)->storeResponses($user, $responses);

        $this->assertSame(2, $results['depression']['score']);
        $this->assertSame(4, $results['anxiety']['score']);
        $this->assertSame(6, $results['stress']['score']);
        $this->assertSame('Normal', $results['stress']['severity']);
        $this->assertSame(
            ['Configured stress recommendation.'],
            $results['stress']['recommendations']
        );
        $this->assertSame(6, Summary::whereBelongsTo($user)->first()->results['stress']['score']);
    }

    private function responseData(User $user, string $category, int $score): array
    {
        $question = Question::create([
            'name' => "Sample {$category} question",
            'remarks' => 'Test question',
            'category' => $category,
            'created_by' => $user->id,
            'updated_by' => $user->id,
        ]);

        $answer = Answer::create([
            'question_id' => $question->id,
            'name' => "Score {$score}",
            'remarks' => 'Test answer',
            'score' => $score,
            'created_by' => $user->id,
            'updated_by' => $user->id,
        ]);

        return [
            'question_id' => $question->id,
            'answer_id' => $answer->id,
        ];
    }
}
