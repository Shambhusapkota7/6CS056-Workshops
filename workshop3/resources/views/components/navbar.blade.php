<nav style="display:flex;gap:1rem;padding:1rem;background:#172554;color:white">
    <a href="/" style="color:white">Training Institute</a>
    @auth
        <a href="{{ route('courses.index') }}" style="color:white">Courses</a>
        <a href="{{ route('students.index') }}" style="color:white">Students</a>
        <span style="margin-left:auto">{{ auth()->user()->name }}</span>
        <form method="POST" action="{{ route('logout') }}">@csrf<button>Log Out</button></form>
    @else
        <a href="{{ route('register') }}" style="color:white;margin-left:auto">Register</a>
        <a href="{{ route('login') }}" style="color:white">Login</a>
    @endauth
</nav>
