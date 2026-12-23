@extends('layout')

@section('content')
    <div class="mx-auto max-w-6xl space-y-8 xl:space-y-10">
        <section class="overflow-hidden rounded-2xl bg-slate-950 text-white shadow-sm">
            <div class="grid gap-8 px-6 py-10 sm:px-10 sm:py-12 lg:grid-cols-[1.3fr_0.7fr] lg:items-center lg:px-14 lg:py-16">
                <div class="max-w-2xl">
                    <p class="mb-4 text-sm font-semibold uppercase tracking-wide text-blue-300">Training Institute Management System</p>
                    <h1 class="text-3xl font-bold leading-tight tracking-tight sm:text-4xl lg:text-5xl">Learning starts with the right structure.</h1>
                    <p class="mt-5 max-w-xl text-base leading-7 text-slate-300">A central place to organise courses, support learners and keep institute records in order.</p>
                    <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                        @auth
                            <a href="{{ route('courses.index') }}" class="inline-flex min-h-11 items-center justify-center rounded-md bg-blue-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-500 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">Browse courses</a>
                            <a href="{{ route('students.index') }}" class="inline-flex min-h-11 items-center justify-center rounded-md border border-slate-600 px-5 py-3 text-sm font-semibold text-slate-100 transition hover:bg-slate-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">Manage students</a>
                        @else
                            <a href="{{ route('register') }}" class="inline-flex min-h-11 items-center justify-center rounded-md bg-blue-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-500 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">Create an account</a>
                            <a href="{{ route('login') }}" class="inline-flex min-h-11 items-center justify-center rounded-md border border-slate-600 px-5 py-3 text-sm font-semibold text-slate-100 transition hover:bg-slate-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">Log in</a>
                        @endauth
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3 sm:gap-4" aria-hidden="true">
                    <div class="flex min-h-32 flex-col justify-between rounded-lg border border-slate-700 bg-slate-900 p-4 sm:min-h-40 sm:p-5">
                        <span class="text-xs font-semibold uppercase tracking-wide text-blue-300">01 / Learn</span>
                        <span class="text-lg font-semibold text-white">Course catalogue</span>
                    </div>
                    <div class="mt-6 flex min-h-32 flex-col justify-between rounded-lg border border-slate-700 bg-slate-900 p-4 sm:mt-8 sm:min-h-40 sm:p-5">
                        <span class="text-xs font-semibold uppercase tracking-wide text-emerald-300">02 / Support</span>
                        <span class="text-lg font-semibold text-white">Student records</span>
                    </div>
                </div>
            </div>
        </section>

        <section class="grid gap-4 md:grid-cols-3">
            <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <p class="text-sm font-semibold text-blue-700">Courses</p>
                <h2 class="mt-2 text-lg font-semibold text-slate-950">Organised learning</h2>
                <p class="mt-2 text-sm leading-6 text-slate-600">Keep course descriptions, durations and fees easy to find.</p>
            </article>
            <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <p class="text-sm font-semibold text-emerald-700">Students</p>
                <h2 class="mt-2 text-lg font-semibold text-slate-950">People at the centre</h2>
                <p class="mt-2 text-sm leading-6 text-slate-600">Maintain essential learner details in one consistent record.</p>
            </article>
            <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <p class="text-sm font-semibold text-slate-600">Management</p>
                <h2 class="mt-2 text-lg font-semibold text-slate-950">Clear administration</h2>
                <p class="mt-2 text-sm leading-6 text-slate-600">Use secure access and responsive tools to manage daily work.</p>
            </article>
        </section>
    </div>
@endsection