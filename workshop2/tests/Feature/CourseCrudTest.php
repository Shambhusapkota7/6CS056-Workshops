<?php

namespace Tests\Feature;

use App\Models\Course;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourseCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_course_resource_supports_crud(): void
    {
        $this->get(route('courses.index'))
            ->assertOk()
            ->assertSee('No courses found.');
        $this->get(route('courses.create'))->assertOk();

        $this->post(route('courses.store'), [
            'name' => 'Laravel Basics',
            'description' => 'Introduction to Laravel.',
            'duration' => '8 weeks',
            'fee' => '150.50',
            'difficulty' => 'Easy',
            'is_active' => '1',
        ])->assertRedirect(route('courses.index'))
            ->assertSessionHas('success');

        $course = Course::firstOrFail();

        $this->get(route('courses.show', $course))
            ->assertOk()
            ->assertSee('Laravel Basics')
            ->assertSee('150.50');
        $this->get(route('courses.edit', $course))->assertOk();

        $this->put(route('courses.update', $course), [
            'name' => 'Laravel Advanced',
            'description' => 'Updated description.',
            'duration' => '10 weeks',
            'fee' => '200.00',
            'difficulty' => 'Hard',
            'is_active' => '0',
        ])->assertRedirect(route('courses.show', $course));

        $this->assertDatabaseHas('courses', [
            'id' => $course->id,
            'name' => 'Laravel Advanced',
            'difficulty' => 'Hard',
            'is_active' => false,
        ]);

        $this->delete(route('courses.destroy', $course))
            ->assertRedirect(route('courses.index'));
        $this->assertDatabaseMissing('courses', ['id' => $course->id]);
        $this->get('/courses/9999')->assertNotFound();
    }

    public function test_course_store_rejects_unknown_difficulty(): void
    {
        $this->post(route('courses.store'), [
            'name' => 'Invalid Course',
            'duration' => '4 weeks',
            'fee' => '100',
            'difficulty' => 'Expert',
            'is_active' => '1',
        ])->assertSessionHasErrors('difficulty');
    }
}
