@extends('layouts.frontend')

@section('css_class', 'frontend home')
@section('content')
<div class="relative flex overflow-hidden isolate items-center justify-center min-h-[calc(100vh-8rem)] px-4 sm:px-6 lg:px-8 py-14">
    {{-- Subtle Grid & Warm Ambient Glow --}}
    <div class="-z-10 absolute inset-0 overflow-hidden pointer-events-none">
        <div class="-translate-x-1/2 absolute -top-32 left-1/2 blur-3xl transform-gpu" aria-hidden="true">
            <div class="aspect-1155/678 w-248 bg-linear-to-tr from-amber-500/20 dark:from-amber-500/15 via-orange-500/15 dark:via-orange-500/10 to-rose-400/15 dark:to-rose-500/10 opacity-70"
                style="clip-path: polygon(74.1% 44.1%, 100% 61.6%, 97.5% 26.9%, 85.5% 0.1%, 80.7% 2%, 72.5% 32.5%, 60.2% 62.4%, 52.4% 68.1%, 47.5% 58.3%, 45.2% 34.5%, 27.5% 76.7%, 0.1% 64.9%, 17.9% 100%, 27.6% 76.8%, 76.1% 97.7%, 74.1% 44.1%)">
            </div>
        </div>
        <svg class="mask-[radial-gradient(85%_65%_at_center,white,transparent)] absolute inset-0 w-full h-full stroke-slate-200/75 dark:stroke-dark-800/50" aria-hidden="true">
            <defs>
                <pattern id="dub-grid-expired" width="32" height="32" x="50%" y="-1" patternUnits="userSpaceOnUse">
                    <path d="M.5 32V.5H32" fill="none" />
                </pattern>
            </defs>
            <rect width="100%" height="100%" stroke-width="0" fill="url(#dub-grid-expired)" />
        </svg>
    </div>

    {{-- Main Card --}}
    <div class="w-full max-w-lg p-8 sm:p-11 border border-slate-200/90 dark:border-dark-800 rounded-3xl bg-white/90 dark:bg-dark-900/90 shadow-2xl shadow-slate-900/6 dark:shadow-black/50 backdrop-blur-xl text-center">
        {{-- Icon Container --}}
        <div class="flex items-center justify-center mx-auto mb-6 size-20 border border-amber-200/70 dark:border-amber-500/20 rounded-3xl bg-linear-to-b from-amber-50 dark:from-amber-500/10 to-orange-50/60 dark:to-orange-500/5 shadow-xs">
            <x-icon-link-expired class="size-11! text-amber-600 dark:text-amber-400" />
        </div>

        {{-- Heading --}}
        <h1 class="mt-6 font-extrabold text-3xl sm:text-4xl tracking-tight text-slate-900 dark:text-white">
            This link has expired
        </h1>

        {{-- Expired URL Pill --}}
        <div class="inline-flex items-center gap-2 mt-10 max-w-full px-3.5 py-2 border border-slate-200/80 dark:border-dark-700 rounded-xl bg-slate-50 dark:bg-dark-950 font-mono font-semibold text-xs sm:text-sm text-amber-700 dark:text-amber-400">
            <svg class="shrink-0 size-4 text-slate-400 dark:text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 011.242 7.244l-4.5 4.5a4.5 4.5 0 01-6.364-6.364l1.757-1.757m13.35-.622l1.757-1.757a4.5 4.5 0 00-6.364-6.364l-4.5 4.5a4.5 4.5 0 001.242 7.244" />
            </svg>
            <span class="truncate">{{ urlDisplay($url->short_url, scheme: false) }}</span>
        </div>

        {{-- Notes / Description --}}
        @if ($url->expired_notes)
            <div class="mt-10 p-4 border border-slate-200/70 dark:border-dark-800 rounded-2xl bg-slate-50/70 dark:bg-dark-950/60 text-sm leading-relaxed text-slate-600 dark:text-slate-300">
                {{ $url->expired_notes }}
            </div>
        @else
            <p class="mx-auto mt-10 max-w-sm text-sm sm:text-base leading-relaxed text-slate-500 dark:text-slate-400">
                The creator of this short link set an expiration limit that has now passed. Please contact the link owner for an updated URL.
            </p>
        @endif
    </div>
</div>
@endsection
