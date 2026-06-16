<?php

namespace Database\Seeders;

use App\Models\Question;
use App\Models\User;
use Illuminate\Database\Seeder;

class QuestionSeeder extends Seeder
{
    public function run()
    {
        $admin = User::where('role', 'superadmin')->firstOrFail();
        $questions = [
            [
                'name' => 'In the past two weeks, how often have you felt down, depressed, or hopeless?',
                'remarks' => 'Emotional state evaluation',
                'category' => 'depression',
            ],
            [
                'name' => 'How would you rate the quality of your sleep in the past week?',
                'remarks' => 'Sleep pattern evaluation',
                'category' => 'stress',
            ],
            [
                'name' => 'How often do you feel exhausted or lacking energy throughout the day?',
                'remarks' => 'Energy level evaluation',
                'category' => 'depression',
            ],
            [
                'name' => 'How comfortable do you feel in social settings?',
                'remarks' => 'Social interaction evaluation',
                'category' => 'anxiety',
            ],
            [
                'name' => 'How well are you able to manage stress in your daily life?',
                'remarks' => 'Stress management evaluation',
                'category' => 'stress',
            ],
            [
                'name' => 'Overall, how satisfied are you with your life right now?',
                'remarks' => 'General happiness evaluation',
                'category' => 'depression',
            ],
        ];

        foreach ($questions as $question) {
            Question::updateOrCreate(
                ['name' => $question['name']],
                array_merge($question, [
                    'created_by' => $admin->id,
                    'updated_by' => $admin->id,
                ])
            );
        }
    }
}
