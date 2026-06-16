<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call([
            AdminSeeder::class,
            NorfarhanSuperadminSeeder::class,
            QuestionSeeder::class,
            AnswerSeeder::class,
            AssessmentSettingSeeder::class,
            RecommendationTemplateSeeder::class,
        ]);
    }
}
