@extends('layouts.public')

@section('css_class', 'public view_short')
@section('content')
@php
    $canManage = auth()->check() && (auth()->user()->id === $url->user_id || auth()->user()->hasRole('admin'));
@endphp

<div class="mx-auto max-w-5xl px-4 sm:px-6 py-8 lg:py-12">
    <!-- Top Link Overview Card -->
    <div class="card card-master overflow-hidden">
        <!-- Card Header: Metadata & Action Buttons -->
        <div class="flex flex-wrap items-center justify-between gap-4 px-6 py-4 border-b border-neutral-200 dark:border-dark-800 dark:bg-dark-950/40">
            <div class="flex flex-wrap items-center gap-2.5 text-xs text-neutral-500 dark:text-dark-400">
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 border border-neutral-200 dark:border-dark-700 rounded-md bg-white dark:bg-dark-800 font-medium text-neutral-600 dark:text-dark-300">
                    @svg('icon-calendar', 'size-3.5 text-neutral-400 dark:text-dark-400')
                    <span>{{ $createdAt->toFormattedDateString() }}</span>
                </span>

                @if ($canManage)
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 border border-emerald-200/70 dark:border-emerald-800/40 rounded-md bg-emerald-50 dark:bg-emerald-950/60 font-medium tabular-nums text-emerald-700 dark:text-emerald-400" title="{{ number_format($visitsCount) }} total clicks">
                        @svg('icon-chart-line-alt', 'size-3.5')
                        <span>{{ n_abb($visitsCount) }} {{ Str::plural('click', $visitsCount) }}</span>
                    </span>
                @endif
            </div>

            <!-- Action Buttons -->
            @if ($canManage)
                <div class="flex items-center gap-2">
                    <a href="{{ route('link.edit', $url) }}" title="Edit link" class="btn-sec py-1.5! text-xs!">
                        @svg('icon-edit', 'size-3.5')
                        <span>Edit</span>
                    </a>

                    <form method="post" action="{{ route('link.delete', $url) }}"
                        onsubmit="return confirm('Are you sure you want to delete this link?');" class="inline"
                    >
                        @csrf @method('DELETE')
                        <input type="hidden" name="redirect_to" value="home">
                        <button type="submit" title="Delete link" class="btn-del py-1.5! text-xs!">
                            @svg('icon-trash', 'size-3.5')
                            <span class="sm:inline hidden">Delete</span>
                        </button>
                    </form>
                </div>
            @endif
        </div>

        <!-- Card Body: Link Info (Left) & QR Code (Right) -->
        <div class="grid md:items-center grid-cols-1 md:grid-cols-[1fr_auto] gap-6 p-6 md:p-8">
            <div class="space-y-4 min-w-0">
                <h1 class="font-semibold text-lg sm:text-xl leading-snug tracking-tight text-neutral-900 dark:text-white">
                    {{ $url->title }}
                </h1>

                <div class="flex items-start gap-3.5">
                    <!-- Favicon Badge -->
                    <div class="flex shrink-0 items-center justify-center w-11 h-11 p-2 border border-neutral-200 dark:border-dark-700 rounded-full bg-neutral-50 dark:bg-dark-800">
                        <img
                            src="{{ \App\Helpers\Helper::faviconUrl($url->destination) }}"
                            alt=""
                            class="object-contain w-6 h-6 rounded-full"
                        >
                    </div>

                    <div class="flex-1 min-w-0">
                        <!-- Short URL -->
                        <div class="flex items-center gap-2">
                            <a
                                href="{{ $url->short_url }}"
                                target="_blank"
                                id="copy"
                                class="transition font-bold text-xl sm:text-2xl tracking-tight truncate text-neutral-900 dark:text-white dark:hover:text-emerald-400"
                            >
                                {{ urlDisplay($url->short_url, scheme: false) }}
                            </a>

                            <button
                                id="clipboard_shortlink"
                                type="button"
                                title="Copy shortened URL"
                                data-clipboard-text="{{ $url->short_url }}"
                                class="inline-flex shrink-0 items-center justify-center w-8 h-8 border border-transparent hover:border-neutral-200 dark:hover:border-dark-700 rounded-lg hover:bg-neutral-100 dark:hover:bg-dark-800 active:scale-95 transition text-neutral-400 hover:text-neutral-700 dark:text-dark-400 dark:hover:text-dark-200"
                            >
                                @svg('icon-clone', 'size-4')
                                <span class="sr-only">Copy</span>
                            </button>
                        </div>

                        @if ((!$url->isExpired() && !$url->isProtected()) || $canManage)
                            <!-- Destination URL -->
                            <div class="flex items-start gap-1.5 mt-1.5 text-sm text-neutral-500 dark:text-dark-400">
                                <span class="shrink-0 mt-0.5 text-neutral-400 dark:text-dark-500">
                                    @svg('icon-arrow-turn-right', 'size-4')
                                </span>
                                <a
                                    href="{{ $url->destination }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="transition break-all hover:underline hover:text-neutral-800 dark:hover:text-dark-200"
                                >
                                    {{ $url->destination }}
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- QR Code Box -->
            <div class="flex flex-col self-center items-center justify-center p-2 border border-neutral-200 dark:border-dark-800 rounded-2xl bg-taupe-100 dark:bg-dark-950/50">
                <div class="overflow-hidden p-2.5 rounded-xl bg-white shadow-2xs ring-1 ring-neutral-200/60">
                    <img class="qrcode w-28 sm:w-32 h-28 sm:h-32" src="{{ $qrCode->getDataUri() }}" alt="QR Code">
                </div>
                <span class="mt-2 font-medium text-[11px] tracking-wide uppercase text-neutral-400 dark:text-dark-500">
                    QR Code
                </span>
            </div>
        </div>
    </div>

    <!-- Analytics Section -->
    @if ($url->user_type === \App\Enums\UserType::User || $canManage)
        <div class="mt-6">
            @if ($canManage)
                {{-- <div class="overflow-hidden p-5 sm:p-6 border border-neutral-200 dark:border-dark-800 rounded-lg bg-white dark:bg-dark-900 shadow-xs"> --}}
                    <x-tabs
                        :tabs="['day' => 'Day', 'week' => 'Week', 'month' => 'Month']"
                        activeTabClass="dark:bg-dark-800!"
                        contentClass="p-1"
                    >
                        <x-slot:day>
                            @livewire(\App\Livewire\Chart\LinkVisitChart::class, ['model' => $url])
                        </x-slot>
                        <x-slot:week>
                            @livewire(\App\Livewire\Chart\LinkVisitPerWeekChart::class, ['model' => $url])
                        </x-slot>
                        <x-slot:month>
                            @livewire(\App\Livewire\Chart\LinkVisitPerMonthChart::class, ['model' => $url])
                        </x-slot>
                    </x-tabs>

                    <br>

                    <x-tabs
                        :tabs="['a' => 'Referrers', 'b' => 'Browsers', 'c' => 'OS']"
                        activeTabClass="dark:bg-dark-800!"
                        contentClass="px-4 md:px-8 md:py-4"
                    >
                        {{-- Referrers --}}
                        <x-slot:a>
                            @php
                                $topReferrers = $visitService->topReferrers($url);
                            @endphp

                            @forelse ($topReferrers as $index => $referrerData)
                                @php
                                    $percentage = $visitsCount > 0
                                        ? round(($referrerData->total / $visitsCount) * 100, 2)
                                        : 0;
                                @endphp

                                <div class="py-3.5 border-b last:border-b-0 border-border-200 dark:border-dark-800">
                                    <div class="flex items-center justify-between gap-4 mb-2">
                                        {{-- Referrer --}}
                                        <div class="flex items-center gap-3 min-w-0">
                                            <span class="shrink-0 tabular-nums text-xs text-neutral-400 dark:text-dark-500">
                                                {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                                            </span>

                                            @if ($referrerData->referer)
                                                <a
                                                    href="{{ $referrerData->referer }}"
                                                    target="_blank"
                                                    rel="noopener noreferrer"
                                                    class="transition-colors font-medium text-sm truncate text-neutral-700 hover:text-blue-600 dark:text-dark-200 dark:hover:text-emerald-400"
                                                >
                                                    {{ Str::limit($referrerData->referer, 60) }}
                                                </a>
                                            @else
                                                <span class="font-medium text-sm text-neutral-500 dark:text-dark-400">
                                                    Direct / Unknown
                                                </span>
                                            @endif
                                        </div>

                                        {{-- Visits --}}
                                        <div class="flex shrink-0 items-center gap-2">
                                            <span class="font-semibold tabular-nums text-sm text-neutral-900 dark:text-white">
                                                {{ number_format($referrerData->total) }}
                                            </span>

                                            <span class="tabular-nums text-xs text-neutral-500 dark:text-dark-400">
                                                {{ $percentage }}%
                                            </span>
                                        </div>
                                    </div>

                                    {{-- Progress --}}
                                    <div class="overflow-hidden w-full h-1.5 rounded-full bg-neutral-100 dark:bg-dark-800">
                                        <div
                                            class="h-full rounded-full bg-blue-500 dark:bg-emerald-500 transition-all duration-500"
                                            style="width: {{ $percentage }}%"
                                        ></div>
                                    </div>
                                </div>
                            @empty
                                <p class="py-8 text-sm text-center text-neutral-500 dark:text-dark-400">
                                    Data is not yet available.
                                </p>
                            @endforelse
                        </x-slot:a>

                        {{-- Browsers --}}
                        <x-slot:b>
                            @php
                                $topBrowsers = $visitService->topBrowsers($url);
                            @endphp

                            @forelse ($topBrowsers as $index => $browserData)
                                @php
                                    $percentage = $visitsCount > 0
                                        ? round(($browserData->total / $visitsCount) * 100, 2)
                                        : 0;
                                @endphp

                                <div class="py-3.5 border-b last:border-b-0 border-border-200 dark:border-dark-800">
                                    <div class="flex items-center justify-between gap-4 mb-2">
                                        {{-- Browser --}}
                                        <div class="flex items-center gap-3 min-w-0">
                                            <span class="shrink-0 tabular-nums text-xs text-neutral-400 dark:text-dark-500">
                                                {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                                            </span>

                                            <span class="font-medium text-sm truncate text-neutral-700 dark:text-dark-200">
                                                {{ $browserData->browser ?: 'Unknown' }}
                                            </span>
                                        </div>

                                        {{-- Visits --}}
                                        <div class="flex shrink-0 items-center gap-2">
                                            <span class="font-semibold tabular-nums text-sm text-neutral-900 dark:text-white">
                                                {{ number_format($browserData->total) }}
                                            </span>

                                            <span class="tabular-nums text-xs text-neutral-500 dark:text-dark-400">
                                                {{ $percentage }}%
                                            </span>
                                        </div>
                                    </div>

                                    {{-- Progress --}}
                                    <div class="overflow-hidden w-full h-1.5 rounded-full bg-neutral-100 dark:bg-dark-800">
                                        <div
                                            class="h-full rounded-full bg-blue-500 dark:bg-emerald-500 transition-all duration-500"
                                            style="width: {{ $percentage }}%"
                                        ></div>
                                    </div>
                                </div>
                            @empty
                                <p class="py-8 text-sm text-center text-neutral-500 dark:text-dark-400">
                                    Data is not yet available.
                                </p>
                            @endforelse
                        </x-slot:b>

                        {{-- Operating Systems --}}
                        <x-slot:c>
                            @php
                                $topOS = $visitService->topOperatingSystems($url);
                            @endphp

                            @forelse ($topOS as $index => $osData)
                                @php
                                    $percentage = $visitsCount > 0
                                        ? round(($osData->total / $visitsCount) * 100, 2)
                                        : 0;
                                @endphp

                                <div class="py-3.5 border-b last:border-b-0 border-border-200 dark:border-dark-800">
                                    <div class="flex items-center justify-between gap-4 mb-2">
                                        {{-- OS --}}
                                        <div class="flex items-center gap-3 min-w-0">
                                            <span class="shrink-0 tabular-nums text-xs text-neutral-400 dark:text-dark-500">
                                                {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                                            </span>

                                            <span class="font-medium text-sm truncate text-neutral-700 dark:text-dark-200">
                                                {{ $osData->os ?: 'Unknown' }}
                                            </span>
                                        </div>

                                        {{-- Visits --}}
                                        <div class="flex shrink-0 items-center gap-2">
                                            <span class="font-semibold tabular-nums text-sm text-neutral-900 dark:text-white">
                                                {{ number_format($osData->total) }}
                                            </span>

                                            <span class="tabular-nums text-xs text-neutral-500 dark:text-dark-400">
                                                {{ $percentage }}%
                                            </span>
                                        </div>
                                    </div>

                                    {{-- Progress --}}
                                    <div class="overflow-hidden w-full h-1.5 rounded-full bg-neutral-100 dark:bg-dark-800">
                                        <div
                                            class="h-full rounded-full bg-blue-500 dark:bg-emerald-500 transition-all duration-500"
                                            style="width: {{ $percentage }}%"
                                        ></div>
                                    </div>
                                </div>
                            @empty
                                <p class="py-8 text-sm text-center text-neutral-500 dark:text-dark-400">
                                    Data is not yet available.
                                </p>
                            @endforelse
                        </x-slot:c>
                    </x-tabs>
                {{-- </div> --}}
            @else
                <!-- Guest / Unauthorized Notice -->
                <div class="flex flex-col items-center justify-center px-6 py-10 border border-neutral-200 dark:border-dark-800 rounded-2xl bg-white dark:bg-dark-900 shadow-xs text-center">
                    <div class="flex items-center justify-center w-11 h-11 border border-amber-200/70 dark:border-amber-800/40 rounded-xl bg-amber-50 dark:bg-amber-950/60 text-amber-600 dark:text-amber-400">
                        @svg('icon-chart-line-alt', 'size-5')
                    </div>
                    <h3 class="mt-3 font-semibold text-sm text-neutral-900 dark:text-white">
                        Link Analytics Restricted
                    </h3>
                    <p class="mt-1 max-w-md text-xs leading-relaxed text-neutral-500 dark:text-dark-400">
                        If this is a link you created from your account, please
                        <a href="{{ route('login') }}" class="font-medium underline underline-offset-4 text-neutral-900 hover:text-emerald-600 dark:text-white dark:hover:text-emerald-400">log in</a>
                        to view detailed click statistics.
                    </p>
                </div>
            @endif
        </div> <!-- End Analytics Section -->
    @endif
</div>
@endsection
