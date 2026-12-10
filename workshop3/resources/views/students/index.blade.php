@extends('layout')

@section('content')
    <h1>Students</h1>
    <p><a href="{{ route('students.create') }}">Create student</a></p>

    <div class="table-container">
        <table border="1" cellpadding="6" cellspacing="0">
            <thead>
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Name</th>
                    <th scope="col">Email</th>
                    <th scope="col">Phone</th>
                    <th scope="col">Address</th>
                    <th scope="col">Date of birth</th>
                    <th scope="col">Age</th>
                    <th scope="col">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($students as $student)
                    <tr>
                        <td>{{ $student->id }}</td>
                        <td><a href="{{ route('students.show', $student) }}">{{ $student->name }}</a></td>
                        <td>{{ $student->email }}</td>
                        <td>{{ $student->phone }}</td>
                        <td>{{ $student->address ?: '-' }}</td>
                        <td>{{ $student->date_of_birth?->format('Y-m-d') ?? '-' }}</td>
                        <td>{{ $student->date_of_birth?->age ?? '-' }}</td>
                        <td>
                            <div>
                                <a href="{{ route('students.edit', $student) }}">Edit</a>
                                <form method="POST" action="{{ route('students.destroy', $student) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8">No students yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
