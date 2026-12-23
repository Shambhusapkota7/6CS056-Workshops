@extends('layout')

@section('content')
	<div class="mx-auto max-w-3xl">
		<div class="mb-6">
			<p class="mb-2 text-sm font-semibold uppercase tracking-wide text-blue-700">Student management</p>
			<h1 class="text-2xl font-bold tracking-tight text-slate-950 sm:text-3xl">{{ $student->exists ? 'Edit student' : 'Create student' }}</h1>
			<p class="mt-2 text-sm text-slate-600">{{ $student->exists ? 'Update the student information below.' : 'Add a student to the institute records.' }}</p>
		</div>

		<form method="POST" action="{{ $student->exists ? route('students.update', $student) : route('students.store') }}" class="grid gap-5 rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
			@csrf
			@if ($student->exists)
				@method('PUT')
			@endif
			<div class="grid gap-5 sm:grid-cols-2">
				<div class="grid content-start gap-2">
					<label for="name" class="text-sm font-semibold text-slate-700">Name</label>
					<input id="name" name="name" value="{{ old('name', $student->name) }}" required class="w-full rounded-md border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
					@error('name')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
				</div>
				<div class="grid content-start gap-2">
					<label for="email" class="text-sm font-semibold text-slate-700">Email</label>
					<input id="email" type="email" name="email" value="{{ old('email', $student->email) }}" required class="w-full rounded-md border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
					@error('email')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
				</div>
				<div class="grid content-start gap-2">
					<label for="phone" class="text-sm font-semibold text-slate-700">Phone</label>
					<input id="phone" name="phone" value="{{ old('phone', $student->phone) }}" required class="w-full rounded-md border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
					@error('phone')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
				</div>
				<div class="grid content-start gap-2">
					<label for="date_of_birth" class="text-sm font-semibold text-slate-700">Date of birth</label>
					<input id="date_of_birth" type="date" name="date_of_birth" value="{{ old('date_of_birth', $student->date_of_birth?->format('Y-m-d')) }}" class="w-full rounded-md border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
					@error('date_of_birth')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
				</div>
			</div>
			<div class="grid gap-2">
				<label for="address" class="text-sm font-semibold text-slate-700">Address</label>
				<textarea id="address" name="address" rows="3" class="w-full rounded-md border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">{{ old('address', $student->address) }}</textarea>
				@error('address')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
			</div>
			<div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:justify-end">
				<a href="{{ route('students.index') }}" class="inline-flex min-h-11 items-center justify-center rounded-md border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-slate-500">Cancel</a>
				<button type="submit" class="inline-flex min-h-11 items-center justify-center rounded-md bg-blue-700 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-700">Save student</button>
			</div>
		</form>
	</div>
@endsection
