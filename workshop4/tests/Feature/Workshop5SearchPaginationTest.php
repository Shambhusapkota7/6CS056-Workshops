<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Workshop5SearchPaginationTest extends TestCase
{
    use RefreshDatabase;

    public function test_regular_user_can_only_search_owned_courses(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $owned = $owner->courses()->create([
            'name' => 'Laravel Basics',
            'description' => null,
            'duration' => '6 weeks',
            'fee' => 100,
        ]);
        $other->courses()->create([
            'name' => 'Laravel Advanced',
            'description' => null,
            'duration' => '8 weeks',
            'fee' => 200,
        ]);

        $this->actingAs($owner)
            ->getJson(route('courses.search', ['search' => 'Laravel']))
            ->assertOk()
            ->assertJsonCount(1)
            ->assertJsonFragment(['id' => $owned->id, 'name' => 'Laravel Basics']);
    }

    public function test_admin_can_search_all_courses(): void
    {
        $owner = User::factory()->create();
        $admin = User::factory()->create(['role' => 'admin']);
        $owner->courses()->create([
            'name' => 'Python Workshop',
            'description' => null,
            'duration' => '4 weeks',
            'fee' => 75,
        ]);

        $this->actingAs($admin)
            ->getJson(route('courses.search', ['search' => 'Python']))
            ->assertOk()
            ->assertJsonFragment(['name' => 'Python Workshop']);
    }

    public function test_student_index_does_not_return_students_and_data_endpoint_paginates(): void
    {
        $user = User::factory()->create();

        for ($i = 1; $i <= 12; $i++) {
            Student::create([
                'name' => "Student {$i}",
                'email' => "student{$i}@example.com",
                'phone' => "555-{$i}",
                'address' => 'Kathmandu',
                'date_of_birth' => '2001-01-01',
            ]);
        }

        $this->actingAs($user)
            ->get('/students')
            ->assertOk()
            ->assertSee('student-table-body', false)
            ->assertDontSee('Student 1');

        $this->actingAs($user)
            ->getJson(route('students.data', ['page' => 1]))
            ->assertOk()
            ->assertJsonPath('current_page', 1)
            ->assertJsonPath('last_page', 2)
            ->assertJsonCount(10, 'students')
            ->assertJsonPath('students.0.date_of_birth', '2001-01-01')
            ->assertJsonPath('students.0.age', now()->parse('2001-01-01')->age);

        $this->actingAs($user)
            ->getJson(route('students.data', ['page' => 2, 'search' => 'Student']))
            ->assertOk()
            ->assertJsonPath('current_page', 2)
            ->assertJsonCount(2, 'students');
    }
}
