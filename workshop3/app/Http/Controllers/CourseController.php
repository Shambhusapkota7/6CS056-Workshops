<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCourseRequest;
use App\Http\Requests\UpdateCourseRequest;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $courses = $request->user()->role === 'admin'
            ? Course::with('user')->latest()->get()
            : $request->user()->courses()->with('user')->latest()->get();

        return view('courses.index', compact('courses'));
    }

    public function search(Request $request)
    {
        $search = trim((string) $request->query('search', ''));

        $courses = $request->user()->role === 'admin'
            ? Course::with('user')
            : $request->user()->courses()->with('user');

        if ($search !== '') {
            $courses->where('name', 'like', '%' . $search . '%');
        }

        return response()->json(
            $courses->latest()->get()
        );
    }

    public function create()
    {
        return view('courses.form', [
            'course' => new Course()
        ]);
    }

    public function store(StoreCourseRequest $request)
    {
        $request->user()->courses()->create(
            $request->validated()
        );

        return redirect()->route('courses.index')
            ->with('status', 'Course created successfully.');
    }

    public function show(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('courses.show', compact('course'));
    }

    public function edit(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('courses.form', compact('course'));
    }

    public function update(
        UpdateCourseRequest $request,
        Course $course
    ) {
        Gate::authorize('manage-course', $course);

        $course->update($request->validated());

        return redirect()->route('courses.index')
            ->with('status', 'Course updated successfully.');
    }

    public function destroy(Course $course)
    {
        Gate::authorize('manage-course', $course);

        $course->delete();

        return redirect()->route('courses.index')
            ->with('status', 'Course deleted successfully.');
    }
}