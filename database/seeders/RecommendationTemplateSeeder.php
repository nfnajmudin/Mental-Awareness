<?php

namespace Database\Seeders;

use App\Models\RecommendationTemplate;
use Illuminate\Database\Seeder;
use RuntimeException;

class RecommendationTemplateSeeder extends Seeder
{
    public function run(): void
    {
        $path = database_path('data/recommendation_templates.json');
        $templates = json_decode(file_get_contents($path), true);

        if (! is_array($templates)) {
            throw new RuntimeException("Unable to read recommendation templates from {$path}.");
        }

        foreach ($templates as $template) {
            RecommendationTemplate::firstOrCreate(
                [
                    'category' => $template['category'],
                    'severity' => $template['severity'],
                ],
                ['recommendation' => $template['recommendation']]
            );
        }
    }
}
