@extends('layout')

@section('content')
	<section class="mx-auto w-full max-w-md rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">
		<p class="mb-2 text-sm font-semibold uppercase tracking-wide text-blue-700">Welcome back</p>
		<h1 class="text-2xl font-bold tracking-tight text-slate-950">Log in</h1>
		<p class="mt-2 text-sm text-slate-600">Access your training institute account.</p>
		<form method="POST" action="{{ route('login.store') }}" class="mt-6 grid gap-5">
			@csrf
			<div class="grid gap-2">
				<label for="email" class="text-sm font-semibold text-slate-700">Email</label>
				<input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus class="w-full rounded-md border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
				@error('email')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
			</div>
			<div class="grid gap-2">
				<label for="password" class="text-sm font-semibold text-slate-700">Password</label>
				<input id="password" type="password" name="password" required class="w-full rounded-md border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
				@error('password')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
			</div>
			<label for="remember" class="flex items-center gap-2 text-sm text-slate-700">
				<input id="remember" type="checkbox" name="remember" value="1" class="size-4 rounded border-slate-300 accent-blue-700 focus:ring-blue-500">
				Remember me
			</label>
			<button type="submit" class="inline-flex min-h-11 w-full items-center justify-center rounded-md bg-blue-700 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-700">Log in</button>
		</form>
		<p class="mt-6 border-t border-slate-100 pt-5 text-center text-sm text-slate-600">New to the institute? <a class="font-semibold text-blue-700 underline-offset-4 hover:text-blue-800 hover:underline" href="{{ route('register') }}">Create an account</a></p>
	</section>
@endsection
