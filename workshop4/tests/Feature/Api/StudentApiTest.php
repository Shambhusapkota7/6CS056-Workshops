<?php

namespace Tests\Feature\Api;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_api_supports_crud_and_returns_resource_json(): void
    {
        $this->actingAs(User::factory()->create());
        $studentData = [
            'name' => 'Asha Rai',
            'email' => 'asha@example.com',
            'phone' => '555-0101',
            'address' => 'Kathmandu',
            'date_of_birth' => '2000-05-10',
        ];

        $this->postJson('/api/students', $studentData)
            ->assertCreated()
            ->assertJsonPath('data.name', 'Asha Rai')
            ->assertJsonPath('data.date_of_birth', '2000-05-10')
            ->assertJsonPath('data.age', now()->parse('2000-05-10')->age);

        $studentId = $this->getJson('/api/students')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->json('data.0.id');

        $this->getJson("/api/students/{$studentId}")
            ->assertOk()
            ->assertJsonPath('data.email', 'asha@example.com');

        $this->patchJson("/api/students/{$studentId}", [
            ...$studentData,
            'name' => 'Asha K. Rai',
        ])
            ->assertOk()
            ->assertJsonPath('data.name', 'Asha K. Rai');

        $this->deleteJson("/api/students/{$studentId}")
            ->assertNoContent();

        $this->getJson("/api/students/{$studentId}")
            ->assertNotFound();
    }

    public function test_student_requests_validate_fields_and_allow_existing_email_on_update(): void
    {
        $this->actingAs(User::factory()->create());

        $this->postJson('/api/students', ['email' => 'not-an-email'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'email', 'phone']);

        $student = $this->postJson('/api/students', [
            'name' => 'Asha Rai',
            'email' => 'asha@example.com',
            'phone' => '555-0101',
        ])->assertCreated();

        $this->putJson('/api/students/'.$student->json('data.id'), [
            'name' => 'Asha Rai Updated',
            'email' => 'asha@example.com',
            'phone' => '555-0102',
        ])
            ->assertOk()
            ->assertJsonPath('data.email', 'asha@example.com');
    }

    public function test_student_api_requires_authentication_and_students_are_shared(): void
    {
        $this->getJson('/api/students')->assertUnauthorized();

        $student = $this->actingAs(User::factory()->create())
            ->postJson('/api/students', [
                'name' => 'Asha Rai',
                'email' => 'asha@example.com',
                'phone' => '555-0101',
            ])
            ->assertCreated();

        $this->actingAs(User::factory()->create())
            ->getJson('/api/students/'.$student->json('data.id'))
            ->assertOk()
            ->assertJsonPath('data.name', 'Asha Rai');
    }
}
