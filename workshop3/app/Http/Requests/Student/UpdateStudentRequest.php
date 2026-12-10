<?php

namespace App\Http\Requests\Student;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateStudentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $student = $this->route('student');

        return [
            'name' => ['required', 'string', 'max:255', 'regex:/^\p{L}[\p{L}\p{M} .’\x27-]*$/u'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('students', 'email')->ignore($student),
            ],
            'phone' => ['required', 'string', 'max:20', 'regex:/^\+?[0-9][0-9 ()-]*[0-9]$/', 'regex:/^(?:\D*\d){7,15}\D*$/'],
            'address' => 'nullable|string|max:500',
            'date_of_birth' => 'nullable|date|before:today',
        ];
    }
}
