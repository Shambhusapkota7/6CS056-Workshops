<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateStudentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255', 'regex:/^\p{L}[\p{L}\p{M} .’\x27-]*$/u'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('students', 'email')->ignore($this->route('student')),
            ],
            'phone' => ['required', 'string', 'max:20', 'regex:/^\+?[0-9][0-9 ()-]*[0-9]$/', 'regex:/^(?:\D*\d){7,15}\D*$/'],
            'address' => 'nullable|string|max:500',
            'date_of_birth' => 'nullable|date|before:today',
        ];
    }
}
