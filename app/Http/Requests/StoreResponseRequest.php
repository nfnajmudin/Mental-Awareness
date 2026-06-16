<?php

namespace App\Http\Requests;

use App\Models\Answer;
use App\Models\Question;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreResponseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'responses' => ['required', 'array'],
            'responses.*.question_id' => ['required', 'exists:questions,id'],
            'responses.*.answer_id' => ['required', 'exists:answers,id'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {
                $responses = $this->input('responses', []);
                $activeQuestionIds = Question::query()
                    ->whereHas('answers')
                    ->pluck('id')
                    ->map(fn ($id) => (int) $id)
                    ->sort()
                    ->values();

                $submittedQuestionIds = collect($responses)
                    ->pluck('question_id')
                    ->map(fn ($id) => (int) $id)
                    ->unique()
                    ->sort()
                    ->values();

                if (
                    $activeQuestionIds->all() !== $submittedQuestionIds->all()
                    || count($responses) !== $submittedQuestionIds->count()
                ) {
                    $validator->errors()->add(
                        'responses',
                        'Please answer every available assessment question.'
                    );
                }

                foreach ($responses as $index => $response) {
                    $answerBelongsToQuestion = Answer::query()
                        ->whereKey($response['answer_id'] ?? null)
                        ->where('question_id', $response['question_id'] ?? null)
                        ->exists();

                    if (! $answerBelongsToQuestion) {
                        $validator->errors()->add(
                            "responses.{$index}.answer_id",
                            'The selected answer does not belong to the submitted question.'
                        );
                    }
                }
            },
        ];
    }
}
