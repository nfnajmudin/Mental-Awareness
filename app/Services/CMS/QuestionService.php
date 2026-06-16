<?php

namespace App\Services\CMS;

use App\Models\Question;
use App\Models\Recommendation;
use Illuminate\Support\Facades\Auth;

class QuestionService
{
    public function store(array $data): Question
    {
        return Question::create([
            'name' => $data['name'],
            'remarks' => $data['remarks'],
            'category' => $data['category'],
            'created_by' => Auth::user()->id,
            'updated_by' => Auth::user()->id,
        ]);
    }

    public function update(array $data, $question): Question
    {
        $question->update([
            'name' => $data['name'],
            'remarks' => $data['remarks'],
            'category' => $data['category'],
            'updated_by' => Auth::user()->id,
        ]);

        return $question;
    }

    public function destroy($question): Question
    {
        $responseIds = $question->responses()->pluck('id');
        Recommendation::whereIn('response_id', $responseIds)->delete();
        $question->responses()->delete();
        $question->answers()->delete();
        $question->delete();

        return $question;
    }
}
