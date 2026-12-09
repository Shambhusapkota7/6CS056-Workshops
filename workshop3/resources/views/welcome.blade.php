@extends('layout')
@section('content')
<h1>Training Institute</h1>
<p>Manage institute courses and student records.</p>
@auth
    <p><a href="{{ route('courses.index') }}">Go to courses</a></p>
@else
    <p><a href="{{ route('register') }}">Register</a> or <a href="{{ route('login') }}">log in</a> to continue.</p>
@endauth
@endsection
