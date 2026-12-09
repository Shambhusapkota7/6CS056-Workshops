<?php

namespace App\Http\Controllers;

use App\Http\Requests\Student\StoreStudentRequest;
use App\Http\Requests\Student\UpdateStudentRequest;
use App\Models\Student;

class StudentController extends Controller
{
    public function index() { $students = Student::latest()->get(); return view('students.index', compact('students')); }
    public function create() { return view('students.form', ['student' => new Student]); }
    public function store(StoreStudentRequest $request) { Student::create($request->validated()); return redirect()->route('students.index')->with('status', 'Student created.'); }
    public function show(Student $student) { return view('students.show', compact('student')); }
    public function edit(Student $student) { return view('students.form', compact('student')); }
    public function update(UpdateStudentRequest $request, Student $student) { $student->update($request->validated()); return redirect()->route('students.index')->with('status', 'Student updated.'); }
    public function destroy(Student $student) { $student->delete(); return redirect()->route('students.index')->with('status', 'Student deleted.'); }
}
