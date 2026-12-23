@extends('layout')

@section('content')
    <div class="space-y-6">
        <header class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="mb-2 text-sm font-semibold uppercase tracking-wide text-blue-700">Institute records</p>
                <h1 class="text-2xl font-bold tracking-tight text-slate-950 sm:text-3xl">Students</h1>
                <p class="mt-2 text-sm text-slate-600">Search and maintain student information and contact details.</p>
            </div>
            <a href="{{ route('students.create') }}" class="inline-flex min-h-11 items-center justify-center rounded-md bg-blue-700 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-700">Add student</a>
        </header>

        <div class="max-w-xl">
            <label for="student-search" class="mb-2 block text-sm font-semibold text-slate-700">Search students</label>
            <input type="search" id="student-search" placeholder="Search students..." class="w-full rounded-md border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
        </div>

        <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm">
            <table class="w-full min-w-[1050px] border-collapse text-left text-sm">
                <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wide text-slate-600">
                    <tr class="border-b border-slate-200">
                        <th scope="col" class="px-4 py-3">ID</th>
                        <th scope="col" class="px-4 py-3">Name</th>
                        <th scope="col" class="px-4 py-3">Email</th>
                        <th scope="col" class="px-4 py-3">Phone</th>
                        <th scope="col" class="px-4 py-3">Address</th>
                        <th scope="col" class="px-4 py-3">Date of birth</th>
                        <th scope="col" class="px-4 py-3">Age</th>
                        <th scope="col" class="px-4 py-3">Actions</th>
                    </tr>
                </thead>
                <tbody id="student-table-body" class="divide-y divide-slate-100">
                    <tr><td class="px-4 py-10 text-center text-slate-500" colspan="8">Loading students...</td></tr>
                </tbody>
            </table>
        </div>

        <div id="student-pagination" class="flex flex-col gap-3 rounded-lg border border-slate-200 bg-white px-4 py-3 sm:flex-row sm:items-center sm:justify-between">
            <span id="student-page" class="text-sm font-medium text-slate-600">Page 1</span>
            <div class="flex gap-2">
                <button type="button" id="student-previous" disabled class="min-h-10 rounded-md border border-slate-300 bg-white px-3 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 disabled:cursor-not-allowed disabled:opacity-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-700">Previous</button>
                <button type="button" id="student-next" disabled class="min-h-10 rounded-md border border-slate-300 bg-white px-3 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 disabled:cursor-not-allowed disabled:opacity-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-700">Next</button>
            </div>
        </div>
    </div>

    <script>
        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;
        let studentSearchTimeout;

        async function loadStudents(page = 1) {
            if (studentController) {
                studentController.abort();
            }

            studentController = new AbortController();
            const search = document.querySelector('#student-search').value;
            const params = new URLSearchParams({ page });
            if (search) {
                params.set('search', search);
            }

            try {
                const response = await fetch(`{{ route('students.data') }}?${params}`, {
                    signal: studentController.signal,
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                });

                if (!response.ok) {
                    throw new Error(`Student request failed with status ${response.status}`);
                }

                const data = await response.json();
                document.querySelector('#student-table-body').innerHTML = renderStudents(data);
                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;
                updateStudentPagination(currentStudentPage, lastStudentPage);
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                document.querySelector('#student-table-body').innerHTML =
                    '<tr><td class="px-4 py-10 text-center text-red-700" colspan="8">Unable to load students. Please try again.</td></tr>';
                console.error(error);
            }
        }

        function escapeHtml(value) {
            const element = document.createElement('div');
            element.textContent = value == null ? '' : String(value);
            return element.innerHTML;
        }

        function renderStudents(data) {
            if (data.students.length === 0) {
                return '<tr><td class="px-4 py-10 text-center text-slate-500" colspan="8">No students found.</td></tr>';
            }

            return data.students.map(student => `
                <tr class="transition hover:bg-slate-50">
                    <td class="whitespace-nowrap px-4 py-3 text-slate-600">${escapeHtml(student.id)}</td>
                    <td class="whitespace-nowrap px-4 py-3"><a class="font-semibold text-blue-700 hover:text-blue-900 hover:underline" href="/students/${encodeURIComponent(student.id)}">${escapeHtml(student.name)}</a></td>
                    <td class="whitespace-nowrap px-4 py-3 text-slate-700">${escapeHtml(student.email)}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-slate-700">${escapeHtml(student.phone)}</td>
                    <td class="max-w-xs px-4 py-3 text-slate-600">${escapeHtml(student.address || '-')}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-slate-700">${escapeHtml(student.date_of_birth || '-')}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-slate-700">${escapeHtml(student.age ?? '-')}</td>
                    <td class="whitespace-nowrap px-4 py-3">
                        <div class="flex items-center gap-3">
                            <a class="font-semibold text-blue-700 hover:text-blue-900 hover:underline" href="/students/${encodeURIComponent(student.id)}/edit">Edit</a>
                            <form method="POST" action="/students/${encodeURIComponent(student.id)}" class="m-0">
                                <input type="hidden" name="_token" value="${document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')}">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="rounded-md px-2.5 py-1.5 text-xs font-semibold text-red-700 transition hover:bg-red-50 hover:text-red-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            `).join('');
        }

        function updateStudentPagination(currentPage, lastPage) {
            document.querySelector('#student-previous').disabled = currentPage === 1;
            document.querySelector('#student-next').disabled = currentPage === lastPage;
            document.querySelector('#student-page').textContent = `Page ${currentPage}`;
        }

        document.addEventListener('DOMContentLoaded', function () {
            loadStudents(1);

            document.querySelector('#student-next').addEventListener('click', function () {
                if (currentStudentPage < lastStudentPage) {
                    loadStudents(currentStudentPage + 1);
                }
            });

            document.querySelector('#student-previous').addEventListener('click', function () {
                if (currentStudentPage > 1) {
                    loadStudents(currentStudentPage - 1);
                }
            });

            document.querySelector('#student-search').addEventListener('input', function () {
                clearTimeout(studentSearchTimeout);
                studentSearchTimeout = setTimeout(() => loadStudents(1), 300);
            });
        });
    </script>
@endsection
