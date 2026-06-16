<?php

namespace Tests\Feature;

use App\Models\Answer;
use App\Models\Question;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AssessmentSubmissionValidationTest extends TestCase
{
    use RefreshDatabase;

    public function test_an_answer_cannot_be_submitted_for_a_different_question(): void
    {
        $user = User::create([
            'user_name' => 'response-user',
            'full_name' => 'Response User',
            'password' => 'password123',
            'role' => 'user',
        ]);

        $firstQuestion = $this->question($user, 'First question');
        $secondQuestion = $this->question($user, 'Second question');
        $firstAnswer = $this->answer($user, $firstQuestion);
        $secondAnswer = $this->answer($user, $secondQuestion);

        $response = $this->actingAs($user)->post(route('user.response.store'), [
            'responses' => [
                $firstQuestion->id => [
                    'question_id' => $firstQuestion->id,
                    'answer_id' => $secondAnswer->id,
                ],
                $secondQuestion->id => [
                    'question_id' => $secondQuestion->id,
                    'answer_id' => $firstAnswer->id,
                ],
            ],
        ]);

        $response->assertSessionHasErrors([
            "responses.{$firstQuestion->id}.answer_id",
            "responses.{$secondQuestion->id}.answer_id",
        ]);
        $this->assertDatabaseCount('responses', 0);
    }

    public function test_duplicate_question_entries_are_rejected(): void
    {
        $user = User::create([
            'user_name' => 'duplicate-user',
            'full_name' => 'Duplicate User',
            'password' => 'password123',
            'role' => 'user',
        ]);

        $question = $this->question($user, 'Only question');
        $answer = $this->answer($user, $question);

        $response = $this->actingAs($user)->post(route('user.response.store'), [
            'responses' => [
                [
                    'question_id' => $question->id,
                    'answer_id' => $answer->id,
                ],
                [
                    'question_id' => $question->id,
                    'answer_id' => $answer->id,
                ],
            ],
        ]);

        $response->assertSessionHasErrors('responses');
        $this->assertDatabaseCount('responses', 0);
    }

    private function question(User $user, string $name): Question
    {
        return Question::create([
            'name' => $name,
            'remarks' => 'Test question',
            'category' => 'depression',
            'created_by' => $user->id,
            'updated_by' => $user->id,
        ]);
    }

    private function answer(User $user, Question $question): Answer
    {
        return Answer::create([
            'question_id' => $question->id,
            'name' => 'Test answer',
            'remarks' => 'Test answer',
            'score' => 1,
            'created_by' => $user->id,
            'updated_by' => $user->id,
        ]);
    }
}
