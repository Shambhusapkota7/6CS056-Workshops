<nav class="bg-slate-950 text-white shadow-sm">
    <div class="mx-auto flex w-full max-w-7xl flex-col gap-4 px-4 py-4 sm:px-6 md:flex-row md:items-center md:justify-between lg:px-8 xl:px-10">
        <a href="/" class="text-lg font-bold tracking-tight text-white transition hover:text-blue-200 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-white">Training Institute</a>
        <div class="flex flex-col items-stretch gap-2 sm:flex-row sm:flex-wrap sm:items-center sm:gap-3 md:justify-end">
            @auth
                <a href="{{ route('courses.index') }}" class="rounded-md px-3 py-2 text-sm font-medium transition hover:bg-slate-800 hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-300 {{ request()->routeIs('courses.*') ? 'bg-slate-800 text-white' : 'text-slate-300' }}">Courses</a>
                <a href="{{ route('students.index') }}" class="rounded-md px-3 py-2 text-sm font-medium transition hover:bg-slate-800 hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-300 {{ request()->routeIs('students.*') ? 'bg-slate-800 text-white' : 'text-slate-300' }}">Students</a>
                <span class="px-3 py-2 text-sm text-slate-300">{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}" class="m-0">
                    @csrf
                    <button type="submit" class="w-full rounded-md px-3 py-2 text-left text-sm font-semibold text-slate-200 transition hover:bg-slate-800 hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-300 sm:w-auto">Log Out</button>
                </form>
            @else
                <a href="{{ route('register') }}" class="rounded-md px-3 py-2 text-sm font-medium transition hover:bg-slate-800 hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-300 {{ request()->routeIs('register*') ? 'bg-slate-800 text-white' : 'text-slate-300' }}">Register</a>
                <a href="{{ route('login') }}" class="rounded-md px-3 py-2 text-sm font-medium transition hover:bg-slate-800 hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-300 {{ request()->routeIs('login*') ? 'bg-slate-800 text-white' : 'text-slate-300' }}">Login</a>
            @endauth
        </div>
    </div>
</nav>
