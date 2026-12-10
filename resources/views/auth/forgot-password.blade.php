@extends('layouts.general')

@section('title', 'Forgot Password')
@section('css_class', 'auth')
@section('content')
<div class="flex flex-col items-center sm:justify-center min-h-screen pt-6 sm:pt-0">
    <a href="{{ url('/') }}">
        <div class="absolute top-2 left-2 flex items-center justify-center hover:underline">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-left w-5 h-5"><path d="m15 18-6-6 6-6"></path></svg>
            <p class="">Back</p>
        </div>
    </a>

    @if (session('status'))
        <div>
            {{ session('status') }}
        </div>
    @endif
    @include('partials.messages')

    <div class="auth-box overflow-hidden border border-neutral-200 dark:border-dark-800 rounded-2xl bg-white dark:bg-dark-900 shadow-[0_8px_30px_rgb(0,0,0,0.04)]">
        <h1 class="mb-6 font-extrabold text-2xl lg:text-5xl tracking-tight">Forgot Password</h1>
        <p class="dark:text-dark-400 text-sm text-neutral-600">
            Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.
        </p>

        <br>

        <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf
            <div class="flex flex-col gap-1.5">
                <label class="form-label">Email</label>
                <input type="email" name="email" required value="{{ old('email') }}" class="form-input" autofocus>
            </div>

            <button type="submit" class="btn-prim mt-2 w-full py-2.5!">
                Email Password Reset Link
            </button>
        </form>

        <div class="mt-4 text-center">
            <p>Know your password? <a class="font-medium text-blue-700 hover:text-blue-800 dark:text-emerald-500 dark:hover:text-emerald-600" href="{{ route('login') }}">Login</a></p>
        </div>
    </div>
</div>
@endsection
