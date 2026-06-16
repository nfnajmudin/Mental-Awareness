<?php

namespace Tests\Feature;

use App\Models\AssessmentSetting;
use App\Services\RecommendationService;
use Database\Seeders\AssessmentSettingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RecommendationServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_default_severity_boundaries_are_loaded_from_the_database(): void
    {
        $this->seed(AssessmentSettingSeeder::class);
        $service = app(RecommendationService::class);

        $this->assertSame('Normal', $service->classify('depression', 9)->severity);
        $this->assertSame('Mild', $service->classify('depression', 10)->severity);
        $this->assertSame('Extremely Severe', $service->classify('anxiety', 20)->severity);
        $this->assertSame('Severe', $service->classify('stress', 33)->severity);
        $this->assertSame('Extremely Severe', $service->classify('stress', 34)->severity);
        $this->assertSame(15, AssessmentSetting::count());
    }
}
