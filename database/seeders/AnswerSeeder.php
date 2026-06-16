<?php

namespace Database\Seeders;

use App\Models\Answer;
use App\Models\Question;
use App\Models\User;
use Illuminate\Database\Seeder;

class AnswerSeeder extends Seeder
{
    public function run()
    {
        $options = [
            ['name' => 'Did not apply to me at all', 'score' => 0],
            ['name' => 'Applied to me to some degree', 'score' => 1],
            ['name' => 'Applied to me to a considerable degree', 'score' => 2],
            ['name' => 'Applied to me very much', 'score' => 3],
        ];

        $admin = User::where('role', 'superadmin')->firstOrFail();

        foreach (Question::all() as $question) {
            foreach ($options as $option) {
                Answer::updateOrCreate(
                    [
                        'question_id' => $question->id,
                        'name' => $option['name'],
                    ],
                    [
                        'question_id' => $question->id,
                        'name' => $option['name'],
                        'score' => $option['score'],
                        'remarks' => 'Seeder generated',
                        'created_by' => $admin->id,
                        'updated_by' => $admin->id,
                    ]
                );
            }
        }
    }
}
