<!DOCTYPE html>
<html>
<head>
    <title>Create Student</title>
</head>
<body>
    <h1>Create Student</h1>

    @if($errors->any())
        @foreach($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    @endif

    <form action="/students" method="POST">
        @csrf

        <input type="text" name="name"
               value="{{ old('name') }}"
               placeholder="Name" required>

        <input type="email" name="email"
               value="{{ old('email') }}"
               placeholder="Email" required>

        <input type="text" name="phone"
               value="{{ old('phone') }}"
               placeholder="Phone" required>

        <textarea name="address"
                  placeholder="Address">{{ old('address') }}</textarea>

        <input type="date" name="date_of_birth"
               value="{{ old('date_of_birth') }}">

        <button type="submit">Save</button>
    </form>

    <a href="/students">Back</a>
</body>
</html>