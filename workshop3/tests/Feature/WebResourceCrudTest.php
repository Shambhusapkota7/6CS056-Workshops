<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WebResourceCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_students_can_be_created_viewed_updated_and_deleted_through_web_routes(): void
    {
        $this->actingAs(User::factory()->create());
        $studentData = [
            'name' => 'Asha Rai',
            'email' => 'asha@example.com',
            'phone' => '9841234567',
            'address' => 'Kathmandu',
            'date_of_birth' => '2000-05-10',
        ];

        $this->post(route('students.store'), $studentData)
            ->assertRedirect(route('students.index'))
            ->assertSessionHas('status', 'Student created successfully.');

        $student = Student::where('email', $studentData['email'])->firstOrFail();

        $this->get(route('students.index'))
            ->assertOk()
            ->assertSee('student-table-body', false)
            ->assertDontSee('Asha Rai');
        $this->get(route('students.show', $student))
            ->assertOk()
            ->assertSee('asha@example.com');
        $this->get(route('students.edit', $student))->assertOk();

        $this->put(route('students.update', $student), [
            ...$studentData,
            'name' => 'Asha K. Rai',
        ])->assertRedirect(route('students.index'))
            ->assertSessionHas('status', 'Student updated successfully.');

        $this->assertDatabaseHas('students', [
            'id' => $student->id,
            'name' => 'Asha K. Rai',
        ]);

        $this->delete(route('students.destroy', $student))
            ->assertRedirect(route('students.index'))
            ->assertSessionHas('status', 'Student deleted successfully.');

        $this->assertDatabaseMissing('students', ['id' => $student->id]);
    }

    public function test_courses_can_be_created_viewed_updated_and_deleted_through_web_routes(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        $courseData = [
            'name' => 'Laravel Development',
            'description' => 'Backend application development',
            'duration' => '12 weeks',
            'fee' => 1250,
        ];

        $this->post(route('courses.store'), $courseData)
            ->assertRedirect(route('courses.index'))
            ->assertSessionHas('status', 'Course created successfully.');

        $course = Course::where('name', $courseData['name'])->firstOrFail();

        $this->get(route('courses.index'))
            ->assertOk()
            ->assertSee('Laravel Development');
        $this->get(route('courses.show', $course))
            ->assertOk()
            ->assertSee('Backend application development');
        $this->get(route('courses.edit', $course))->assertOk();

        $this->put(route('courses.update', $course), [
            ...$courseData,
            'name' => 'Laravel Advanced',
        ])->assertRedirect(route('courses.index'))
            ->assertSessionHas('status', 'Course updated successfully.');

        $this->assertDatabaseHas('courses', [
            'id' => $course->id,
            'name' => 'Laravel Advanced',
            'user_id' => $user->id,
        ]);

        $this->delete(route('courses.destroy', $course))
            ->assertRedirect(route('courses.index'))
            ->assertSessionHas('status', 'Course deleted successfully.');

        $this->assertDatabaseMissing('courses', ['id' => $course->id]);
    }

    public function test_web_validation_returns_to_the_html_forms_and_displays_errors(): void
    {
        $this->actingAs(User::factory()->create());

        $this->from(route('students.create'))
            ->post(route('students.store'), [])
            ->assertRedirect(route('students.create'))
            ->assertSessionHasErrors(['name', 'email', 'phone']);

        $this->get(route('students.create'))
            ->assertOk()
            ->assertSeeText('The name field is required.');

        $this->from(route('courses.create'))
            ->post(route('courses.store'), [])
            ->assertRedirect(route('courses.create'))
            ->assertSessionHasErrors(['name', 'duration', 'fee']);

        $this->get(route('courses.create'))
            ->assertOk()
            ->assertSeeText('The name field is required.');
    }
}
