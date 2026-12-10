<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Student;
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

    public function test_registration_rejects_duplicate_emails_and_mismatched_passwords(): void
    {
        User::factory()->create(['email' => 'existing@example.com']);

        $this->post('/register', [
            'name' => 'Another Member',
            'email' => 'existing@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Different123!',
        ])->assertSessionHasErrors(['email', 'password']);

        $this->assertSame(1, User::count());
    }

    public function test_login_regenerates_session_and_rejects_invalid_credentials(): void
    {
        $user = User::factory()->create([
            'password' => 'Password123!',
        ]);

        $this->post('/login', [
            'email' => 'missing@example.com',
            'password' => 'Password123!',
        ])->assertSessionHasErrors('email');

        $this->get('/login')->assertOk();
        $sessionId = session()->getId();

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'Password123!',
        ])->assertRedirect('/courses');

        $this->assertNotSame($sessionId, session()->getId());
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

    public function test_course_and_student_pages_require_authentication(): void
    {
        $this->get('/courses')->assertRedirect('/login');
        $this->get('/courses/create')->assertRedirect('/login');
        $this->get('/students')->assertRedirect('/login');
        $this->get('/students/create')->assertRedirect('/login');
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

    public function test_course_and_student_indexes_render_records_in_tables(): void
    {
        $user = User::factory()->create();
        $course = $user->courses()->create([
            'name' => 'Laravel',
            'description' => 'Web development',
            'duration' => '10 weeks',
            'fee' => 100,
        ]);
        Student::create([
            'name' => 'Student Example',
            'email' => 'student@example.com',
            'phone' => '555-0101',
            'address' => 'Kathmandu',
            'date_of_birth' => '2002-10-23',
        ]);

        $this->actingAs($user)
            ->get('/students')
            ->assertOk()
            ->assertSee('<table', false)
            ->assertSee('Student Example')
            ->assertSee('student@example.com')
            ->assertSee('Kathmandu')
            ->assertSee('2002-10-23')
            ->assertDontSee('<style', false)
            ->assertDontSee('style=', false);

        $this->actingAs($user)
            ->get('/courses')
            ->assertOk()
            ->assertSee('<table', false)
            ->assertSee('Laravel')
            ->assertSee('Web development')
            ->assertSee($user->name)
            ->assertDontSee('<style', false)
            ->assertDontSee('style=', false);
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
