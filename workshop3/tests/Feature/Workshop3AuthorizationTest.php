<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class Workshop3AuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_sets_user_role_and_hashes_password(): void
    {
        $response = $this->post('/register', [
            'name' => 'Staff Member',
            'email' => 'staff@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'role' => 'admin',
        ]);

        $response->assertRedirect('/courses');

        $user = User::where('email', 'staff@example.com')->firstOrFail();

        $this->assertSame('user', $user->role);
        $this->assertNotSame('Password123!', $user->password);
        $this->assertTrue(Hash::check('Password123!', $user->password));
    }

    public function test_login_logout_and_protected_routes(): void
    {
        $user = User::factory()->create([
            'password' => 'Password123!',
        ]);

        $this->get('/courses')->assertRedirect('/login');

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'Password123!',
        ])->assertRedirect('/courses');

        $this->get('/courses')->assertOk();

        $this->post('/logout')->assertRedirect('/');
        $this->get('/courses')->assertRedirect('/login');
    }

    public function test_course_owner_is_set_from_authenticated_user(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/courses', [
            'name' => 'Laravel',
            'description' => 'Laravel workshop',
            'duration' => '10 weeks',
            'fee' => 100,
        ]);

        $course = Course::where('name', 'Laravel')->firstOrFail();
        $this->assertSame($user->id, $course->user_id);
    }

    public function test_regular_user_cannot_manage_another_users_course_but_admin_can(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $admin = User::factory()->create(['role' => 'admin']);
        $course = $owner->courses()->create([
            'name' => 'Private course',
            'description' => null,
            'duration' => '8 weeks',
            'fee' => 50,
        ]);

        $this->actingAs($otherUser)
            ->get("/courses/{$course->id}")
            ->assertForbidden();

        $this->actingAs($admin)
            ->get("/courses/{$course->id}")
            ->assertOk();
    }
}
