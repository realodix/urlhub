@extends('layouts.general')

@section('title', 'Reset Password')
@section('css_class', 'auth')
@section('content')
<div class="flex flex-col min-h-screen sm:justify-center items-center pt-6 sm:pt-0">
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

            <button type="submit" class="mt-6 flex w-full items-center justify-center rounded-lg border border-black bg-black px-4 py-2.5 text-sm font-medium text-white shadow-xs transition hover:bg-neutral-800 focus:outline-none focus:ring-2 focus:ring-black focus:ring-offset-2 dark:border-white dark:bg-white dark:text-black dark:hover:bg-neutral-200">
                Reset Password
            </button>
        </form>
    </div>
</div>
@endsection
