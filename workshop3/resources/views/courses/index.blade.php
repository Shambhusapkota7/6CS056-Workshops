@extends('layout')

@section('content')
    <h1>Courses</h1>
    <p><a href="{{ route('courses.create') }}">Create course</a></p>

    <div class="table-container">
        <table border="1" cellpadding="6" cellspacing="0">
            <thead>
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Name</th>
                    <th scope="col">Description</th>
                    <th scope="col">Duration</th>
                    <th scope="col">Fee</th>
                    <th scope="col">Owner</th>
                    <th scope="col">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($courses as $course)
                    <tr>
                        <td>{{ $course->id }}</td>
                        <td><a href="{{ route('courses.show', $course) }}">{{ $course->name }}</a></td>
                        <td>{{ $course->description ?: '-' }}</td>
                        <td>{{ $course->duration }}</td>
                        <td>${{ number_format((float) $course->fee, 2) }}</td>
                        <td>{{ $course->user?->name ?? 'Unknown' }}</td>
                        <td>
                            <div>
                                <a href="{{ route('courses.edit', $course) }}">Edit</a>
                                <form method="POST" action="{{ route('courses.destroy', $course) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">No courses yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
