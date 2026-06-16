<?php

namespace Database\Seeders;

use App\Models\AssessmentSetting;
use Illuminate\Database\Seeder;

class AssessmentSettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            ['depression', 'Normal', 0, 9],
            ['depression', 'Mild', 10, 13],
            ['depression', 'Moderate', 14, 20],
            ['depression', 'Severe', 21, 27],
            ['depression', 'Extremely Severe', 28, null],
            ['anxiety', 'Normal', 0, 7],
            ['anxiety', 'Mild', 8, 9],
            ['anxiety', 'Moderate', 10, 14],
            ['anxiety', 'Severe', 15, 19],
            ['anxiety', 'Extremely Severe', 20, null],
            ['stress', 'Normal', 0, 14],
            ['stress', 'Mild', 15, 18],
            ['stress', 'Moderate', 19, 25],
            ['stress', 'Severe', 26, 33],
            ['stress', 'Extremely Severe', 34, null],
        ];

        foreach ($settings as [$category, $severity, $minScore, $maxScore]) {
            AssessmentSetting::updateOrCreate(
                compact('category', 'severity'),
                ['min_score' => $minScore, 'max_score' => $maxScore]
            );
        }
    }
}
