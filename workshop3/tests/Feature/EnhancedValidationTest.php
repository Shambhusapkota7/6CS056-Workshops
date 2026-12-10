<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EnhancedValidationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_rejects_numeric_name_and_weak_password(): void
    {
        $this->post('/register', [
            'name' => '123456',
            'email' => 'new@example.com',
            'password' => '12345678',
            'password_confirmation' => '12345678',
        ])->assertSessionHasErrors(['name', 'password']);
        $this->assertDatabaseMissing('users', ['email' => 'new@example.com']);
    }

    public function test_registration_accepts_strong_password(): void
    {
        $this->post('/register', [
            'name' => 'Asha Rai',
            'email' => 'new@example.com',
            'password' => 'Strong@123',
            'password_confirmation' => 'Strong@123',
        ])->assertRedirect('/courses');
        $this->assertDatabaseHas('users', ['email' => 'new@example.com', 'role' => 'user']);
    }

    public function test_login_rejects_invalid_fields(): void
    {
        $this->post('/login', ['email' => 'invalid', 'password' => ''])
            ->assertSessionHasErrors(['email', 'password']);
    }

    public function test_login_attempts_are_limited(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', ['email' => 'missing@example.com', 'password' => 'wrong'])
                ->assertSessionHasErrors('email');
        }

        $this->post('/login', ['email' => 'missing@example.com', 'password' => 'wrong'])
            ->assertStatus(429);
    }

    public function test_student_validation_applies_to_web_and_api(): void
    {
        $this->actingAs(User::factory()->create());
        $invalid = [
            'name' => '123456',
            'email' => 'student@example.com',
            'phone' => 'abcdefghij',
            'date_of_birth' => now()->addDay()->toDateString(),
        ];
        $this->post('/students', $invalid)->assertSessionHasErrors(['name', 'phone', 'date_of_birth']);
        $this->postJson('/api/students', $invalid)->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'phone', 'date_of_birth']);

        $valid = [
            'name' => 'Asha K. Rai',
            'email' => 'student@example.com',
            'phone' => '9841234567',
            'date_of_birth' => '2000-05-10',
        ];
        $this->post('/students', $valid)->assertRedirect(route('students.index'));
        $student = \App\Models\Student::where('email', $valid['email'])->firstOrFail();
        $this->put('/students/'.$student->id, $invalid)->assertSessionHasErrors(['name', 'phone', 'date_of_birth']);
        $this->putJson('/api/students/'.$student->id, $invalid)->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'phone', 'date_of_birth']);
    }
}
