@extends('layouts.app')
@section('title', 'Create Account')
@section('content')
<div class="max-w-md mx-auto mt-6">
    <div class="border border-hairline bg-white p-8 rounded-lg">
        <h1 class="font-serif text-3xl font-semibold text-ink">Join CampusPress</h1>
        <p class="text-sm text-muted mt-1">Create an account to publish articles and join discussions.</p>
        <form method="POST" action="{{ route('register') }}" class="mt-6 space-y-4">
            @csrf
            <div>
                <label for="name" class="block text-sm font-medium text-ink mb-1.5">Full name</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus class="w-full px-3.5 py-2.5 border border-hairline rounded-md bg-paper text-sm focus:outline-none focus:border-forest">
                @error('name') <p class="text-xs text-red-700 mt-1.5">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="email" class="block text-sm font-medium text-ink mb-1.5">Email address</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required class="w-full px-3.5 py-2.5 border border-hairline rounded-md bg-paper text-sm focus:outline-none focus:border-forest">
                @error('email') <p class="text-xs text-red-700 mt-1.5">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="password" class="block text-sm font-medium text-ink mb-1.5">Password</label>
                <input type="password" id="password" name="password" required class="w-full px-3.5 py-2.5 border border-hairline rounded-md bg-paper text-sm focus:outline-none focus:border-forest">
                @error('password') <p class="text-xs text-red-700 mt-1.5">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-ink mb-1.5">Confirm password</label>
                <input type="password" id="password_confirmation" name="password_confirmation" required class="w-full px-3.5 py-2.5 border border-hairline rounded-md bg-paper text-sm focus:outline-none focus:border-forest">
            </div>
            <button type="submit" class="w-full py-2.5 bg-forest text-white text-sm font-medium rounded-md hover:bg-forest-dark transition mt-2">Create account</button>
        </form>
        <p class="text-xs text-muted text-center mt-6">Already have an account? <a href="{{ route('login') }}" class="text-forest font-medium hover:underline">Sign in</a></p>
    </div>
</div>
@endsection