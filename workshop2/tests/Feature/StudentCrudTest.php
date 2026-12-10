<?php

namespace Tests\Feature;

use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_resource_supports_crud_and_route_model_binding(): void
    {
        $this->get(route('students.index'))
            ->assertOk()
            ->assertSee('No students found.');
        $this->get(route('students.create'))->assertOk();

        $this->post(route('students.store'), [
            'name' => 'Avery Student',
            'email' => 'avery@example.test',
            'phone' => '555-0100',
            'address' => '10 Learning Way',
            'date_of_birth' => '2000-02-03',
        ])->assertRedirect(route('students.index'))
            ->assertSessionHas('success');

        $student = Student::firstOrFail();

        $this->get(route('students.show', $student))
            ->assertOk()
            ->assertSee('Avery Student')
            ->assertSee('Date of Birth:')
            ->assertSee('Age:');
        $this->get(route('students.edit', $student))->assertOk();

        $this->put(route('students.update', $student), [
            'name' => 'Avery Updated',
            'email' => 'avery@example.test',
            'phone' => '555-0101',
            'address' => '11 Learning Way',
            'date_of_birth' => '2000-02-03',
        ])->assertRedirect(route('students.show', $student));

        $this->assertDatabaseHas('students', [
            'id' => $student->id,
            'name' => 'Avery Updated',
            'email' => 'avery@example.test',
        ]);

        $this->delete(route('students.destroy', $student))
            ->assertRedirect(route('students.index'));
        $this->assertDatabaseMissing('students', ['id' => $student->id]);
        $this->get('/students/9999')->assertNotFound();
    }

    public function test_student_store_rejects_duplicate_emails(): void
    {
        Student::create([
            'name' => 'Existing Student',
            'email' => 'same@example.test',
            'phone' => '555-0100',
        ]);

        $this->post(route('students.store'), [
            'name' => 'Another Student',
            'email' => 'same@example.test',
            'phone' => '555-0101',
        ])->assertSessionHasErrors('email');
    }
}
