@extends('layouts.general')

@section('title', 'Reset Password')
@section('css_class', 'auth')
@section('content')
<div class="flex flex-col items-center sm:justify-center min-h-screen pt-6 sm:pt-0">
    @include('partials.messages')

    <div class="auth-box card">
        <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
        @csrf
            <input type="hidden" name="token" value="{{ $token }}">

            <div>
                <label class="form-label">Email</label>
                <input type="email" name="email" required value="{{ old('email', $email) }}" class="form-input mt-1" autofocus>
            </div>

            <div>
                <label class="form-label">Password</label>
                <input type="password" name="password" required autocomplete="new_password" class="form-input mt-1">
            </div>

            <div>
                <label class="form-label">Confirm Password</label>
                <input type="password" name="password_confirmation" required autocomplete="new_password" class="form-input mt-1">
            </div>

            <button type="submit" class="flex items-center justify-center mt-6 w-full px-4 py-2.5 border border-black dark:border-white focus:outline-none rounded-lg bg-black hover:bg-neutral-800 dark:bg-white dark:hover:bg-neutral-200 shadow-xs focus:ring-2 focus:ring-black focus:ring-offset-2 transition font-medium text-sm text-white dark:text-black">
                Reset Password
            </button>
        </form>
    </div>
</div>
@endsection
