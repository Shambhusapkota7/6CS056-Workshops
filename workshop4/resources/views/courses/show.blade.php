@extends('layout')

@section('content')
	<div class="mx-auto max-w-4xl">
		<div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
			<div>
				<p class="mb-2 text-sm font-semibold uppercase tracking-wide text-blue-700">Course details</p>
				<h1 class="text-2xl font-bold tracking-tight text-slate-950 sm:text-3xl">{{ $course->name }}</h1>
			</div>
			<div class="flex flex-col gap-3 sm:flex-row">
				<a href="{{ route('courses.index') }}" class="inline-flex min-h-11 items-center justify-center rounded-md border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-slate-500">Back to courses</a>
				@can('manage-course', $course)
					<a href="{{ route('courses.edit', $course) }}" class="inline-flex min-h-11 items-center justify-center rounded-md bg-blue-700 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-700">Edit course</a>
				@endcan
			</div>
		</div>
		<section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
			<dl class="grid grid-cols-1 gap-6 md:grid-cols-2">
				<div class="md:col-span-2"><dt class="text-sm font-medium text-slate-500">Description</dt><dd class="mt-1 whitespace-pre-line text-base leading-7 text-slate-900">{{ $course->description ?: 'No description provided.' }}</dd></div>
				<div><dt class="text-sm font-medium text-slate-500">Duration</dt><dd class="mt-1 text-base font-semibold text-slate-900">{{ $course->duration }}</dd></div>
				<div><dt class="text-sm font-medium text-slate-500">Fee</dt><dd class="mt-1 text-base font-semibold text-slate-900">${{ number_format((float) $course->fee, 2) }}</dd></div>
				<div><dt class="text-sm font-medium text-slate-500">Course owner</dt><dd class="mt-1 text-base font-semibold text-slate-900">{{ $course->user?->name ?? 'Unknown' }}</dd></div>
			</dl>
		</section>
	</div>
@endsection
