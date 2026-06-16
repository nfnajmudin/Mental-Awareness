<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AssessmentCmsTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_access_assessment_settings_and_recommendations(): void
    {
        $admin = User::create([
            'user_name' => 'cms-admin',
            'full_name' => 'CMS Admin',
            'password' => 'password123',
            'role' => 'admin',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.assessment-setting.index'))
            ->assertOk()
            ->assertSee('Assessment Settings');

        $this->actingAs($admin)
            ->get(route('admin.recommendation-template.index'))
            ->assertOk()
            ->assertSee('Recommendations');
    }
}
