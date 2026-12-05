@extends('layouts.general')

@section('title', 'Sign in to ' . config('app.name'))
@section('css_class', 'auth')

@section('content')
<div class="relative flex flex-col items-center justify-center min-h-screen px-4 sm:px-6 lg:px-8 py-12 bg-[#FAFAFA] dark:bg-neutral-950">
    <!-- Subtle radial background accent -->
    <div class="mask-[radial-gradient(ellipse_50%_50%_at_50%_50%,#000_70%,transparent_100%)] absolute inset-0 bg-[radial-gradient(#e5e7eb_1px,transparent_1px)] bg-size-[16px_16px] dark:bg-[radial-gradient(#262626_1px,transparent_1px)] pointer-events-none"></div>

    <div class="relative z-10 w-full max-w-100">
        <!-- Card Container -->
        <div class="overflow-hidden border border-gray-200/80 dark:border-neutral-800 rounded-2xl bg-white dark:bg-neutral-900 shadow-[0_8px_30px_rgb(0,0,0,0.04)]">

            <!-- Header Section -->
            <div class="flex flex-col items-center justify-center px-6 pt-8 pb-6 border-b border-gray-100 dark:border-neutral-800 bg-white dark:bg-neutral-900 text-center">
                <h1 class="font-semibold text-xl tracking-tight text-gray-900 dark:text-white">
                    Sign in to {{ config('app.name') }}
                </h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-neutral-400">
                    Start managing your links and analytics
                </p>
            </div>

            <!-- Form Body -->
            <div class="px-6 sm:px-8 py-7 bg-gray-50/50 dark:bg-neutral-900/50">
                @if(session()->has('login_error'))
                    <div class="flex items-center gap-2.5 mb-5 px-3.5 py-2.5 border border-red-200 dark:border-red-900/50 rounded-lg bg-red-50 dark:bg-red-950/50 text-sm text-red-600 dark:text-red-400" role="alert">
                        <svg class="shrink-0 w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                        </svg>
                        <span>{{ session()->get('login_error') }}</span>
                    </div>
                    {{ session()->forget('login_error') }}
                @endif

                <form method="POST" action="{{ route('login') }}" aria-label="Login" class="space-y-4">
                    @csrf
                    <div>
                        <label for="identity" class="block font-medium text-sm text-gray-700 dark:text-neutral-300">
                            Email or Username
                        </label>
                        <input name="identity" type="text" required autofocus value="{{ old('identity') }}"
                            id="identity"
                            class="block mt-1.5 w-full px-3.5 py-2 border border-gray-300 focus:border-black dark:border-neutral-700 dark:focus:border-white focus:outline-none rounded-lg bg-white dark:bg-neutral-800 shadow-xs focus:ring-2 focus:ring-black/10 dark:focus:ring-white/10 transition text-sm text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-neutral-500"
                        >
                    </div>

                    <div>
                        <label for="password" class="block font-medium text-sm text-gray-700 dark:text-neutral-300">
                            Password
                        </label>
                        <input type="password" name="password" required autocomplete="current-password" placeholder="••••••••"
                            id="password"
                            class="block mt-1.5 w-full px-3.5 py-2 border border-gray-300 focus:border-black dark:border-neutral-700 dark:focus:border-white focus:outline-none rounded-lg bg-white dark:bg-neutral-800 shadow-xs focus:ring-2 focus:ring-black/10 dark:focus:ring-white/10 transition text-sm text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-neutral-500"
                        >

                        <div class="flex items-center justify-end mt-4 mb-4">
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="transition font-medium text-xs text-gray-500 hover:text-gray-900 dark:text-neutral-400 dark:hover:text-white">
                                Forgot password?
                            </a>
                        @endif
                        </div>
                    </div>

                    <button type="submit" class="btn-prim mt-2 w-full py-2.5!">
                        Sign in
                    </button>
                </form>
            </div>
        </div>

        <!-- Bottom Link -->
        @if (Route::has('register') && settings()->public_registration)
            <p class="mt-6 text-sm text-center text-gray-500 dark:text-neutral-400">
                Don't have an account?
                <a href="{{ route('register') }}" class="font-medium hover:underline underline-offset-4 text-gray-900 dark:text-white">
                    Sign up
                </a>
            </p>
        @endif
    </div>
</div>
@endsection
