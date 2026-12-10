<?php

namespace Tests\Feature\Api;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourseApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_course_api_supports_crud_and_returns_resource_json(): void
    {
        $user = User::factory()->create();
        $courseData = [
            'name' => 'Laravel Development',
            'description' => 'Backend application development',
            'duration' => '12 weeks',
            'fee' => 1250,
            'user_id' => User::factory()->create()->id,
        ];

        $this->actingAs($user)->postJson('/api/courses', $courseData)
            ->assertCreated()
            ->assertJsonPath('data.name', 'Laravel Development')
            ->assertJsonPath('data.fee', 1250);

        $this->assertDatabaseHas('courses', [
            'name' => 'Laravel Development',
            'user_id' => $user->id,
        ]);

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
        $this->actingAs(User::factory()->create())->postJson('/api/courses', [
            'name' => 'Laravel Development',
            'duration' => '12 weeks',
            'fee' => -10,
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['fee']);
    }

    public function test_course_api_requires_authentication_and_enforces_ownership(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $course = $owner->courses()->create([
            'name' => 'Private course',
            'description' => null,
            'duration' => '8 weeks',
            'fee' => 50,
        ]);

        $this->getJson('/api/courses')->assertUnauthorized();

        $this->actingAs($otherUser)
            ->getJson("/api/courses/{$course->id}")
            ->assertForbidden();

        $this->actingAs($otherUser)
            ->patchJson("/api/courses/{$course->id}", [
                'name' => 'Changed course',
                'duration' => '8 weeks',
                'fee' => 50,
            ])
            ->assertForbidden();

        $this->actingAs($otherUser)
            ->deleteJson("/api/courses/{$course->id}")
            ->assertForbidden();

        $this->actingAs(User::factory()->create(['role' => 'admin']))
            ->getJson("/api/courses/{$course->id}")
            ->assertOk();
    }

    public function test_regular_users_only_receive_their_courses_from_api(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();

        $user->courses()->create([
            'name' => 'My course',
            'duration' => '4 weeks',
            'fee' => 25,
        ]);
        $otherUser->courses()->create([
            'name' => 'Other course',
            'duration' => '4 weeks',
            'fee' => 25,
        ]);

        $this->actingAs($user)
            ->getJson('/api/courses')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.name', 'My course');
    }
}
