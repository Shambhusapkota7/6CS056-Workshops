@extends('layout')

@section('content')
    <div class="space-y-6">
        <header class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="mb-2 text-sm font-semibold uppercase tracking-wide text-blue-700">Institute catalogue</p>
                <h1 class="text-2xl font-bold tracking-tight text-slate-950 sm:text-3xl">Courses</h1>
                <p class="mt-2 text-sm text-slate-600">Browse, search and maintain the courses offered by the institute.</p>
            </div>
            <a href="{{ route('courses.create') }}" class="inline-flex min-h-11 items-center justify-center rounded-md bg-blue-700 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-700">Add course</a>
        </header>

        <div class="max-w-xl">
            <label for="course-search" class="mb-2 block text-sm font-semibold text-slate-700">Search courses</label>
            <input type="search" id="course-search" placeholder="Search by course name..." class="w-full rounded-md border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
        </div>

        <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm">
            <table class="w-full min-w-[900px] border-collapse text-left text-sm">
                <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wide text-slate-600">
                    <tr class="border-b border-slate-200">
                        <th scope="col" class="px-4 py-3">ID</th>
                        <th scope="col" class="px-4 py-3">Name</th>
                        <th scope="col" class="px-4 py-3">Description</th>
                        <th scope="col" class="px-4 py-3">Duration</th>
                        <th scope="col" class="px-4 py-3">Fee</th>
                        <th scope="col" class="px-4 py-3">Owner</th>
                        <th scope="col" class="px-4 py-3">Actions</th>
                    </tr>
                </thead>
                <tbody id="course-results" class="divide-y divide-slate-100">
                    @forelse ($courses as $course)
                        <tr class="transition hover:bg-slate-50">
                            <td class="whitespace-nowrap px-4 py-3 text-slate-600">{{ $course->id }}</td>
                            <td class="whitespace-nowrap px-4 py-3"><a class="font-semibold text-blue-700 hover:text-blue-900 hover:underline" href="{{ route('courses.show', $course) }}">{{ $course->name }}</a></td>
                            <td class="max-w-sm px-4 py-3 text-slate-600">{{ $course->description ?: '-' }}</td>
                            <td class="whitespace-nowrap px-4 py-3 text-slate-700">{{ $course->duration }}</td>
                            <td class="whitespace-nowrap px-4 py-3 text-slate-700">${{ number_format((float) $course->fee, 2) }}</td>
                            <td class="whitespace-nowrap px-4 py-3 text-slate-600">{{ $course->user?->name ?? 'Unknown' }}</td>
                            <td class="whitespace-nowrap px-4 py-3">
                                <div class="flex items-center gap-3">
                                    <a class="font-semibold text-blue-700 hover:text-blue-900 hover:underline" href="{{ route('courses.edit', $course) }}">Edit</a>
                                    <form method="POST" action="{{ route('courses.destroy', $course) }}" class="m-0">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-md px-2.5 py-1.5 text-xs font-semibold text-red-700 transition hover:bg-red-50 hover:text-red-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td class="px-4 py-10 text-center text-slate-500" colspan="7">No courses yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <script>
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');
        let searchTimeout;
        let courseController = null;

        async function searchCourses(search) {
            if (courseController) {
                courseController.abort();
            }

            courseController = new AbortController();
            const params = new URLSearchParams({ search });

            try {
                const response = await fetch(`{{ route('courses.search') }}?${params}`, {
                    signal: courseController.signal,
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                });

                if (!response.ok) {
                    throw new Error(`Search failed with status ${response.status}`);
                }

                const courses = await response.json();
                courseResults.innerHTML = courses.length
                    ? courses.map(buildTableRow).join('')
                    : '<tr><td class="px-4 py-10 text-center text-slate-500" colspan="7">No courses found.</td></tr>';
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                courseResults.innerHTML = '<tr><td class="px-4 py-10 text-center text-red-700" colspan="7">Unable to load courses. Please try again.</td></tr>';
                console.error(error);
            }
        }

        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => searchCourses(this.value), 300);
        });

        function escapeHtml(value) {
            const element = document.createElement('div');
            element.textContent = value == null ? '' : String(value);
            return element.innerHTML;
        }

        function buildTableRow(course) {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

            return `
                <tr class="transition hover:bg-slate-50">
                    <td class="whitespace-nowrap px-4 py-3 text-slate-600">${escapeHtml(course.id)}</td>
                    <td class="whitespace-nowrap px-4 py-3"><a class="font-semibold text-blue-700 hover:text-blue-900 hover:underline" href="/courses/${encodeURIComponent(course.id)}">${escapeHtml(course.name)}</a></td>
                    <td class="max-w-sm px-4 py-3 text-slate-600">${escapeHtml(course.description || '-')}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-slate-700">${escapeHtml(course.duration)}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-slate-700">$${Number(course.fee).toFixed(2)}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-slate-600">${escapeHtml(course.user?.name || 'Unknown')}</td>
                    <td class="whitespace-nowrap px-4 py-3">
                        <div class="flex items-center gap-3">
                            <a class="font-semibold text-blue-700 hover:text-blue-900 hover:underline" href="/courses/${encodeURIComponent(course.id)}/edit">Edit</a>
                            <form method="POST" action="/courses/${encodeURIComponent(course.id)}" class="m-0" onsubmit="return confirm('Are you sure you want to delete this record?')">
                                <input type="hidden" name="_token" value="${csrfToken}">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="rounded-md px-2.5 py-1.5 text-xs font-semibold text-red-700 transition hover:bg-red-50 hover:text-red-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            `;
        }
    </script>
@endsection
