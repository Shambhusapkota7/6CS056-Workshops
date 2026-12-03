<?php

namespace Tests\Feature\Api;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourseApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_course_api_supports_crud_and_returns_resource_json(): void
    {
        $courseData = [
            'name' => 'Laravel Development',
            'description' => 'Backend application development',
            'duration' => '12 weeks',
            'fee' => 1250,
        ];

        $this->postJson('/api/courses', $courseData)
            ->assertCreated()
            ->assertJsonPath('data.name', 'Laravel Development')
            ->assertJsonPath('data.fee', 1250);

        $courseId = $this->getJson('/api/courses')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->json('data.0.id');

        $this->getJson("/api/courses/{$courseId}")
            ->assertOk()
            ->assertJsonPath('data.duration', '12 weeks');

        $this->patchJson("/api/courses/{$courseId}", [
            ...$courseData,
            'fee' => 1500,
        ])
            ->assertOk()
            ->assertJsonPath('data.fee', 1500);

        $this->deleteJson("/api/courses/{$courseId}")
            ->assertNoContent();

        $this->getJson("/api/courses/{$courseId}")
            ->assertNotFound();
    }

    public function test_course_requests_reject_invalid_fees(): void
    {
        $this->postJson('/api/courses', [
            'name' => 'Laravel Development',
            'duration' => '12 weeks',
            'fee' => -10,
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['fee']);
    }
}
