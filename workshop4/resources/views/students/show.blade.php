@extends('layout')

@section('content')
	<div class="mx-auto max-w-4xl">
		<div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
			<div>
				<p class="mb-2 text-sm font-semibold uppercase tracking-wide text-blue-700">Student details</p>
				<h1 class="text-2xl font-bold tracking-tight text-slate-950 sm:text-3xl">{{ $student->name }}</h1>
			</div>
			<div class="flex flex-col gap-3 sm:flex-row">
				<a href="{{ route('students.index') }}" class="inline-flex min-h-11 items-center justify-center rounded-md border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-slate-500">Back to students</a>
				<a href="{{ route('students.edit', $student) }}" class="inline-flex min-h-11 items-center justify-center rounded-md bg-blue-700 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-700">Edit student</a>
			</div>
		</div>
		<section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
			<dl class="grid grid-cols-1 gap-6 md:grid-cols-2">
				<div><dt class="text-sm font-medium text-slate-500">Email</dt><dd class="mt-1 break-words text-base font-semibold text-slate-900">{{ $student->email }}</dd></div>
				<div><dt class="text-sm font-medium text-slate-500">Phone</dt><dd class="mt-1 text-base font-semibold text-slate-900">{{ $student->phone }}</dd></div>
				<div><dt class="text-sm font-medium text-slate-500">Date of birth</dt><dd class="mt-1 text-base font-semibold text-slate-900">{{ $student->date_of_birth?->format('F j, Y') ?? 'Not provided' }}</dd></div>
				<div><dt class="text-sm font-medium text-slate-500">Age</dt><dd class="mt-1 text-base font-semibold text-slate-900">{{ $student->age ?? 'Not provided' }}</dd></div>
				<div class="md:col-span-2"><dt class="text-sm font-medium text-slate-500">Address</dt><dd class="mt-1 whitespace-pre-line text-base leading-7 text-slate-900">{{ $student->address ?: 'No address provided.' }}</dd></div>
			</dl>
		</section>
	</div>
@endsection
