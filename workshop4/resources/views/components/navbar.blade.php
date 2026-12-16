<nav>
    <a href="/">Training Institute</a>
    @auth
        <a href="{{ route('courses.index') }}">Courses</a>
        <a href="{{ route('students.index') }}">Students</a>
        <span>{{ auth()->user()->name }}</span>
        <form method="POST" action="{{ route('logout') }}">@csrf<button>Log Out</button></form>
    @else
        <a href="{{ route('register') }}">Register</a>
        <a href="{{ route('login') }}">Login</a>
    @endauth
</nav>
