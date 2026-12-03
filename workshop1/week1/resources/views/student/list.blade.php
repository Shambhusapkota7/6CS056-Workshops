<h1>Students</h1>

@if(session('success'))
    <p>{{ session('success') }}</p>
@endif

<a href="/students/create">Add Student</a>

<table border="1">
    <tr>
        <th>Name</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Actions</th>
    </tr>

    @forelse($students as $student)
        <tr>
            <td>{{ $student->name }}</td>
            <td>{{ $student->email }}</td>
            <td>{{ $student->phone }}</td>
            <td>
                <a href="/students/{{ $student->id }}">View</a>
                <a href="/students/{{ $student->id }}/edit">Edit</a>

                <form action="/students/{{ $student->id }}"
                      method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Delete</button>
                </form>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="4">No students found.</td>
        </tr>
    @endforelse
</table>