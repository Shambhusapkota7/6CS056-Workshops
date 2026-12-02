<h1>Edit Student</h1>

@if($errors->any())
    @foreach($errors->all() as $error)
        <p>{{ $error }}</p>
    @endforeach
@endif

<form action="/students/{{ $student->id }}" method="POST">
    @csrf
    @method('PUT')

    <input name="name"
           value="{{ old('name', $student->name) }}"
           required>

    <input type="email" name="email"
           value="{{ old('email', $student->email) }}"
           required>

    <input name="phone"
           value="{{ old('phone', $student->phone) }}"
           required>

    <textarea name="address">{{ old('address', $student->address) }}</textarea>

    <input type="date" name="date_of_birth"
           value="{{ old('date_of_birth', $student->date_of_birth) }}">

    <button type="submit">Update</button>
</form>

<a href="/students">Back</a>