@extends('layouts.backend')

@section('title', 'Edit Account "'.$user->name.'" ‹ '.str()->title(auth()->user()->name))
@section('content')
<div class="container-alt max-w-5xl">
    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8 pb-6 border-b border-neutral-200/80 dark:border-neutral-800">
        <div class="flex items-center gap-4 mx-4 sm:mx-0">
            {{-- Avatar Initials Badge --}}
            <div class="flex shrink-0 items-center justify-center size-12 border border-neutral-200/80 dark:border-neutral-700 rounded-2xl bg-white dark:bg-neutral-900 shadow-2xs font-bold text-lg uppercase text-neutral-700 dark:text-neutral-200">
                {{ mb_substr($user->name, 0, 2) }}
            </div>
            <div>
                <div class="flex items-center gap-2.5">
                    <h1 class="font-bold text-xl sm:text-2xl tracking-tight text-neutral-900 dark:text-white">
                        Account Settings
                    </h1>
                    <span class="inline-flex items-center px-2.5 py-0.5 border border-neutral-200 dark:border-emerald-500/30 rounded-full bg-neutral-100/80 dark:bg-emerald-500/10 font-mono font-medium text-xs text-neutral-600 dark:text-emerald-400">
                        {{ '@' . $user->name }}
                    </span>
                </div>
                <p class="mt-1 text-sm text-neutral-500 dark:text-neutral-400">
                    Manage your personal profile details, regional timezone, and link forwarding preferences.
                </p>
            </div>
        </div>

        {{-- Single Global Save Button --}}
        <div class="flex shrink-0 justify-end mx-4 sm:mx-0 mt-4 sm:mt-0">
            <button type="submit" form="account-settings-form" class="btn-prim">Save Changes</button>
        </div>
    </div>

    {{-- Flash / Validation Messages --}}
    <div class="mb-6">
        @include('partials.messages')
    </div>

    <form id="account-settings-form" method="post" action="{{ route('user.update', $user) }}" class="space-y-8">
        @csrf

        {{-- Section 1: Profile & Regional --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8">
            {{-- Left Column: Section Description --}}
            <div class="lg:col-span-4 mx-4 sm:mx-0">
                <h2 class="font-semibold text-base text-neutral-900 dark:text-white">
                    General Information
                </h2>
                <p class="mt-1 text-sm leading-relaxed text-neutral-500 dark:text-neutral-400">
                    Your account identity and regional preferences used across dashboard reports and timestamps.
                </p>
            </div>

            {{-- Right Column --}}
            <div class="lg:col-span-8">
                <div class="card card-master overflow-hidden">
                    <div class="divide-y divide-neutral-200/80 dark:divide-neutral-800">
                        {{-- Username Field --}}
                        <div class="p-6">
                            <div class="flex items-center justify-between">
                                <label for="username" class="block font-semibold text-sm text-neutral-800 dark:text-neutral-200">
                                    Username
                                </label>
                            </div>
                            <div class="mt-2.5 max-w-md">
                                <input disabled name="name" value="{{ $user->name }}" id="username" class="form-input text-neutral-500! dark:text-neutral-400! cursor-not-allowed">
                            </div>
                        </div>

                        {{-- Email Address Field --}}
                        <div class="p-6">
                            <label for="email" class="block font-semibold text-sm text-neutral-800 dark:text-neutral-200">
                                Email Address
                            </label>
                            <p class="mt-1 text-xs text-neutral-500 dark:text-neutral-400">
                                Used for account notifications and password recovery. Leave blank to keep <span class="font-medium text-neutral-700 dark:text-neutral-300">{{ $user->email }}</span>.
                            </p>
                            <div class="relative mt-3 max-w-md">
                                <div class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-neutral-400 dark:text-neutral-500 pointer-events-none">
                                    <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
                                    </svg>
                                </div>
                                <input type="email" name="email" value="{{ old('email') }}" placeholder="{{ $user->email }}"  id="email" class="form-input pr-3.5! pl-10!">
                            </div>
                        </div>

                        {{-- Timezone Field --}}
                        <div class="p-6">
                            <label class="block font-semibold text-sm text-neutral-800 dark:text-neutral-200">
                                Timezone
                            </label>
                            <p class="mt-1 text-xs text-neutral-500 dark:text-neutral-400">
                                Select the timezone offset that you want to use for your account analytics and link schedules.
                            </p>
                            <div class="mt-3 max-w-md
                                [&_select]:h-10! [&_select]:w-full! [&_select]:rounded-xl! [&_select]:border! [&_select]:border-neutral-200! [&_select]:bg-white! [&_select]:px-3.5! [&_select]:text-sm! [&_select]:text-neutral-900! [&_select]:shadow-2xs [&_select]:transition-all
                                focus-within:[&_select]:border-neutral-900! focus-within:[&_select]:ring-4! focus-within:[&_select]:ring-neutral-900/10!
                                dark:[&_select]:border-neutral-700! dark:[&_select]:bg-neutral-950! dark:[&_select]:text-white! dark:focus-within:[&_select]:border-neutral-400! dark:focus-within:[&_select]:ring-white/10!">
                                {!! $timezoneList !!}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Section 2: Link Behavior (Only shown if settings()->forward_query is enabled) --}}
        @if (settings()->forward_query)
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 pt-8 border-t border-neutral-200/80 dark:border-neutral-800">
                {{-- Left Column --}}
                <div class="lg:col-span-4 mx-4 sm:mx-0">
                    <h2 class="font-semibold text-base text-neutral-900 dark:text-white">
                        Link Behavior
                    </h2>
                    <p class="mt-1 text-sm leading-relaxed text-neutral-500 dark:text-neutral-400">
                        Configure default redirection rules and query parameter handling for your shortened URLs.
                    </p>
                </div>

                {{-- Right Column --}}
                <div class="lg:col-span-8">
                    <div class="card card-master overflow-hidden p-6">
                        <div class="flex items-start justify-between gap-4">
                            <div class="space-y-2">
                                <div class="flex items-center gap-2">
                                    <span class="font-semibold text-sm text-neutral-800 dark:text-neutral-200">
                                        Forward Query Parameters
                                    </span>
                                </div>
                                <p class="text-xs leading-relaxed text-neutral-500 dark:text-neutral-400">
                                    Forward query parameters from your short link to the destination URL. For example,
                                    <code class="px-1.5 py-0.5 rounded bg-neutral-100 dark:bg-neutral-800 font-mono text-[11px] text-neutral-700 dark:text-neutral-300">https://short.link/abc?utm_medium=social</code>
                                    will redirect to
                                    <code class="px-1.5 py-0.5 rounded bg-neutral-100 dark:bg-neutral-800 font-mono text-[11px] text-neutral-700 dark:text-neutral-300">https://example.com?utm_medium=social</code>.
                                </p>
                            </div>

                            <label class="switch shrink-0 mt-1">
                                <input type="checkbox" name="forward_query" value="1" {{ $user->forward_query ? 'checked' : '' }}>
                                <span class="slider"></span>
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <input type="hidden" name="forward_query" value="{{ $user->forward_query ? true : false }}">
        @endif
    </form>
</div>
@endsection
