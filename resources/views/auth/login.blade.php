@extends('layouts.app')
@section('title', 'Sign In')
@section('content')
<div class="max-w-md mx-auto mt-6">
    <div class="border border-hairline bg-white p-8 rounded-lg">
        <h1 class="font-serif text-3xl font-semibold text-ink">Sign in</h1>
        <p class="text-sm text-muted mt-1">Welcome back. Enter your details to write or comment.</p>
        <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-5">
            @csrf
            <div>
                <label for="email" class="block text-sm font-medium text-ink mb-1.5">Email address</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus class="w-full px-3.5 py-2.5 border border-hairline rounded-md bg-paper text-sm focus:outline-none focus:border-forest">
                @error('email') <p class="text-xs text-red-700 mt-1.5">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="password" class="block text-sm font-medium text-ink mb-1.5">Password</label>
                <input type="password" id="password" name="password" required class="w-full px-3.5 py-2.5 border border-hairline rounded-md bg-paper text-sm focus:outline-none focus:border-forest">
                @error('password') <p class="text-xs text-red-700 mt-1.5">{{ $message }}</p> @enderror
            </div>
            <label class="flex items-center gap-2 text-sm text-muted">
                <input type="checkbox" name="remember" class="rounded border-hairline text-forest focus:ring-forest"> Remember me
            </label>
            <button type="submit" class="w-full py-2.5 bg-forest text-white text-sm font-medium rounded-md hover:bg-forest-dark transition">Sign in</button>
        </form>
        <p class="text-xs text-muted text-center mt-6">New to CampusPress? <a href="{{ route('register') }}" class="text-forest font-medium hover:underline">Create an account</a></p>
    </div>
</div>
@endsection