@extends('layout')

@section('content')
	<div class="mx-auto max-w-3xl">
		<div class="mb-6">
			<p class="mb-2 text-sm font-semibold uppercase tracking-wide text-blue-700">Course management</p>
			<h1 class="text-2xl font-bold tracking-tight text-slate-950 sm:text-3xl">{{ $course->exists ? 'Edit course' : 'Create course' }}</h1>
			<p class="mt-2 text-sm text-slate-600">{{ $course->exists ? 'Update the course details below.' : 'Add a course to the institute catalogue.' }}</p>
		</div>

		<form method="POST" action="{{ $course->exists ? route('courses.update', $course) : route('courses.store') }}" class="grid gap-5 rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
			@csrf
			@if ($course->exists)
				@method('PUT')
			@endif
			<div class="grid gap-2">
				<label for="name" class="text-sm font-semibold text-slate-700">Name</label>
				<input id="name" name="name" value="{{ old('name', $course->name) }}" required class="w-full rounded-md border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
				@error('name')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
			</div>
			<div class="grid gap-2">
				<label for="description" class="text-sm font-semibold text-slate-700">Description</label>
				<textarea id="description" name="description" rows="4" class="w-full rounded-md border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">{{ old('description', $course->description) }}</textarea>
				@error('description')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
			</div>
			<div class="grid gap-5 sm:grid-cols-2">
				<div class="grid content-start gap-2">
					<label for="duration" class="text-sm font-semibold text-slate-700">Duration</label>
					<input id="duration" name="duration" value="{{ old('duration', $course->duration) }}" required class="w-full rounded-md border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
					@error('duration')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
				</div>
				<div class="grid content-start gap-2">
					<label for="fee" class="text-sm font-semibold text-slate-700">Fee</label>
					<input id="fee" type="number" min="0" step="0.01" name="fee" value="{{ old('fee', $course->fee) }}" required class="w-full rounded-md border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
					@error('fee')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
				</div>
			</div>
			<div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:justify-end">
				<a href="{{ route('courses.index') }}" class="inline-flex min-h-11 items-center justify-center rounded-md border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-slate-500">Cancel</a>
				<button type="submit" class="inline-flex min-h-11 items-center justify-center rounded-md bg-blue-700 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-700">Save course</button>
			</div>
		</form>
	</div>
@endsection
