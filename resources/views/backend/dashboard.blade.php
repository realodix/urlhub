@extends('layouts.backend')

@section('title', 'Dashboard')
@section('content')
<div class="container-alt max-w-340">
    <div class="w-full md:max-w-md">
        @include('partials.messages')
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-8">
        <!-- Card 1: Links -->
        <div class="group relative overflow-hidden p-4 border border-gray-200/80 hover:border-gray-300 dark:border-neutral-800 dark:hover:border-neutral-700 rounded-xl bg-white dark:bg-neutral-900 shadow-xs duration-200">
            <!-- Subtle decorative background glow -->
            <div class="absolute -top-7 -right-7 w-24 h-24 rounded-full bg-emerald-500/5 dark:bg-emerald-400/10 group-hover:scale-125 transition-transform duration-300 pointer-events-none"></div>

            <div class="flex items-start justify-between">
                <div>
                    <p class="font-medium text-sm text-gray-500 dark:text-neutral-400">
                        Total Links
                    </p>
                    <p class="mt-2 font-bold text-2xl tracking-tight text-gray-900 dark:text-white">
                        {{ n_abb(auth()->user()->urls()->count()) }}
                    </p>
                </div>
                <div class="flex shrink-0 items-center justify-center w-11 h-11 border border-emerald-200/60 dark:border-emerald-800/40 rounded-xl bg-emerald-50 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400">
                    @svg('icon-link', 'size-5')
                </div>
            </div>

            <div class="flex items-center gap-1.5 mt-4 pt-3 border-t border-gray-100 dark:border-neutral-800 text-xs text-gray-500 dark:text-neutral-400">
                <span class="inline-block w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                <span>Total shortened URLs</span>
            </div>
        </div>

        <!-- Card 2: Visits -->
        <div class="group relative overflow-hidden p-4 border border-gray-200/80 hover:border-gray-300 dark:border-neutral-800 dark:hover:border-neutral-700 rounded-xl bg-white dark:bg-neutral-900 shadow-xs duration-200">
            <!-- Subtle decorative background glow -->
            <div class="absolute -top-7 -right-7 w-24 h-24 rounded-full bg-amber-500/5 dark:bg-amber-400/10 group-hover:scale-125 transition-transform duration-300 pointer-events-none"></div>

            <div class="flex items-start justify-between">
                <div>
                    <p class="font-medium text-sm text-gray-500 dark:text-neutral-400">
                        Total Visits
                    </p>
                    <p class="mt-2 font-bold text-2xl tracking-tight text-gray-900 dark:text-white">
                        {{ n_abb(auth()->user()->visits()->count()) }}
                    </p>
                </div>
                <div class="flex shrink-0 items-center justify-center w-11 h-11 border border-amber-200/60 dark:border-amber-800/40 rounded-xl bg-amber-50 dark:bg-amber-950/60 text-amber-600 dark:text-amber-400">
                    @svg('icon-chart-line-alt', 'size-5')
                </div>
            </div>

            <div class="flex items-center gap-1.5 mt-4 pt-3 border-t border-gray-100 dark:border-neutral-800 text-xs text-gray-500 dark:text-neutral-400">
                <span class="inline-block w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                <span>All-time link clicks</span>
            </div>
        </div>

        <!-- Card 3: Visitors -->
        <div class="group relative overflow-hidden p-4 border border-gray-200/80 hover:border-gray-300 dark:border-neutral-800 dark:hover:border-neutral-700 rounded-xl bg-white dark:bg-neutral-900 shadow-xs duration-200">
            <!-- Subtle decorative background glow -->
            <div class="absolute -top-7 -right-7 w-24 h-24 rounded-full bg-blue-500/5 dark:bg-blue-400/10 group-hover:scale-125 transition-transform duration-300 pointer-events-none"></div>

            <div class="flex items-start justify-between">
                <div>
                    <p class="font-medium text-sm text-gray-500 dark:text-neutral-400">
                        Unique Visitors
                    </p>
                    <p class="mt-2 font-bold text-2xl tracking-tight text-gray-900 dark:text-white">
                        {{ n_abb(auth()->user()->visits()->distinct('visits.user_uid')->count()) }}
                    </p>
                </div>
                <div class="flex shrink-0 items-center justify-center w-11 h-11 border border-blue-200/60 dark:border-blue-800/40 rounded-xl bg-blue-50 dark:bg-blue-950/60 text-blue-600 dark:text-blue-400">
                    @svg('icon-people', 'size-5')
                </div>
            </div>

            <div class="flex items-center gap-1.5 mt-4 pt-3 border-t border-gray-100 dark:border-neutral-800 text-xs text-gray-500 dark:text-neutral-400">
                <span class="inline-block w-1.5 h-1.5 rounded-full bg-blue-500"></span>
                <span>Distinct audience reach</span>
            </div>
        </div>
    </div>

    <div class="card card-master overflow-hidden">
        <div class="flex flex-wrap items-center justify-between gap-4 px-6 py-4 border-b border-gray-200/80 dark:border-dark-800 bg-gray-50/60 dark:bg-dark-950/40">
            <div>
                <h1 class="font-semibold text-lg sm:text-xl tracking-tight text-gray-900 dark:text-white">
                    My URLs
                </h1>
            </div>

            <div class="flex items-center gap-2">
                <a
                    href="{{ route('user.overview', auth()->user()) }}"
                    title="Overview"
                    class="btn btn-secondary btn-sm"
                >
                    @svg('icon-overview', 'size-3.5')
                    <span class="sm:inline hidden">Overview</span>
                </a>
            </div>
        </div>

        <div class="p-6">
            @livewire('table.UrlTableByUser', ['user_id' => auth()->id()])
        </div>
    </div>
</div>
@endsection
