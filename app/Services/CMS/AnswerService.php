<?php

namespace App\Services\CMS;

use App\Models\Answer;
use App\Models\Recommendation;
use App\Models\Response;
use Illuminate\Support\Facades\Auth;

class AnswerService
{
    public function store(array $data): Answer
    {
        return Answer::create([
            'question_id' => $data['question_id'],
            'name' => $data['name'],
            'remarks' => $data['remarks'],
            'score' => $data['score'],
            'created_by' => Auth::user()->id,
            'updated_by' => Auth::user()->id,
        ]);
    }

    public function update(array $data, $answer): Answer
    {
        $answer->update([
            'question_id' => $data['question_id'],
            'name' => $data['name'],
            'remarks' => $data['remarks'],
            'score' => $data['score'],
            'updated_by' => Auth::user()->id,
        ]);

        return $answer;
    }

    public function destroy($answer): Answer
    {
        $responseIds = Response::where('answer_id', $answer->id)->pluck('id');
        Recommendation::whereIn('response_id', $responseIds)->delete();
        $answer->responses()->delete();
        $answer->delete();

        return $answer;
    }
}
