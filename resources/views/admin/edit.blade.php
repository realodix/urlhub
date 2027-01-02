@extends('layouts.admin')

@section('title', 'Edit "'.$url->keyword.'" ‹ '.str(auth()->user()->name)->title())
@section('content')
@php
    $urlAuthorName = $url->user_id ? $url->author->name : \App\Models\User::GUEST_NAME;
    $advOptSessionId = 'linkOpts-'.substr(session()->getId(), 0, 10).$url->keyword;
@endphp

<div class="container-alt max-w-5xl">
    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8 pb-6 border-b border-neutral-200 dark:border-dark-800">
        <div class="flex items-start sm:items-center gap-4 mx-4 sm:mx-0">
            <div class="flex shrink-0 items-center justify-center size-11 rounded-xl bg-sky-50 dark:bg-sky-500/10 ring-inset ring-1 ring-sky-500/20 dark:ring-sky-900 text-sky-600 dark:text-sky-400">
                @svg('icon-link', 'size-5!')
            </div>
            <div class="min-w-0">
                <div class="flex flex-wrap items-center gap-2.5">
                    <h1 class="font-bold text-xl sm:text-2xl tracking-tight truncate text-neutral-900 dark:text-white">
                        {{ $url->keyword }}
                    </h1>
                    @if ($url->isExpired())
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 border border-pink-200/80 dark:border-pink-500/30 rounded-full bg-pink-50 dark:bg-pink-500/10 font-semibold text-xs text-pink-700 dark:text-pink-400">
                            @svg('icon-link-expired')
                            Expired
                        </span>
                    @endif
                    @if ($url->isProtected())
                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 border border-amber-200/80 dark:border-amber-500/30 rounded-full bg-amber-50 dark:bg-amber-500/10 font-medium text-xs text-amber-700 dark:text-amber-400">
                            @svg('icon-key')
                            Protected
                        </span>
                    @endif
                </div>
                <p class="mt-1 text-sm text-neutral-500 dark:text-neutral-400">
                    Manage destination routing, device targeting, password protection, and expiration rules.
                </p>
            </div>
        </div>

        {{-- Quick Action Links --}}
        <div class="flex shrink-0 items-center justify-end gap-2 mx-4 sm:mx-0 mt-4 sm:mt-0">
            <a href="{{ $url->short_url }}" target="_blank"
                class="btn bg-white hover:bg-neutral-100 dark:bg-transparent dark:hover:bg-indigo-500/10 ring ring-neutral-300 dark:ring-dark-800 font-semibold text-xs text-neutral-700 dark:text-indigo-300 dark:hover:text-indigo-400 shadow">
                @svg('icon-link', 'size-3.5! text-blue-600 dark:text-indigo-500')
                <span>Visit Link</span>
            </a>
            <a href="{{ route('link_detail', $url) }}" target="_blank"
                class="btn bg-white hover:bg-neutral-100 dark:bg-transparent dark:hover:bg-indigo-500/10 ring ring-neutral-300 dark:ring-dark-800 font-semibold text-xs text-neutral-700 dark:text-indigo-300 dark:hover:text-indigo-400 shadow">
                @svg('icon-item-detail', 'size-3.5! text-blue-600 dark:text-indigo-500')
                <span>Stats &amp; QR</span>
            </a>
        </div>
    </div>

    {{-- Flash Messages & Expiration Alert --}}
    <div class="mb-6 space-y-4">
        @include('partials.messages')

        @if ($url->isExpired())
            <div role="alert" class="p-4 border border-rose-200/80 dark:border-rose-500/25 rounded-xl bg-rose-50/60 dark:bg-rose-500/10">
                <div class="flex items-start gap-3">
                    <div class="flex shrink-0 items-center justify-center mt-0.5 size-8 rounded-lg bg-rose-100 dark:bg-rose-500/15 ring-inset ring-1 ring-rose-500/20 text-rose-600 dark:text-rose-400">
                        @svg('icon-sign-warning', 'size-4.5!')
                    </div>
                    <div class="text-sm">
                        <p class="font-semibold text-rose-950 dark:text-rose-300">
                            This short link has expired
                        </p>
                        <p class="text-rose-800/90 dark:text-rose-200/80 mt-0.5">
                            @if ($url->expired_url)
                                Visitors are currently being redirected to
                                <a href="{{ $url->expired_url }}" class="font-mono font-semibold text-xs underline decoration-rose-500/50 hover:text-rose-950 dark:hover:text-white" target="_blank" rel="noopener noreferrer">{{ urlDisplay($url->expired_url, 90) }}</a>.
                            @else
                                Visitors can no longer access the destination URL until expiration rules are updated.
                            @endif
                        </p>
                    </div>
                </div>
            </div>
        @endif
    </div>

    {{-- Main Responsive Grid:
         Mobile: Metadata (1) -> Edit Form (2) -> Delete Short Link (3)
         Desktop (lg): Left Column [Metadata + Delete Short Link] | Right Column [Edit Form] --}}
    <div class="grid items-start grid-cols-1 lg:grid-cols-12 lg:grid-rows-[auto_1fr] lg:gap-x-8 lg:gap-y-6 gap-6">
        {{-- 1. Link Metadata Card --}}
        <div class="card card-master overflow-hidden lg:col-span-4 lg:col-start-1 lg:row-start-1">
            <div class="px-5 py-3.5 border-b border-neutral-200 dark:border-dark-800 bg-light-2 dark:bg-dark-950/60">
                <h2 class="font-semibold text-xs tracking-wider uppercase dark:text-neutral-400">
                    Metadata
                </h2>
            </div>
            <div class="divide-y divide-neutral-200/80 dark:divide-dark-800 text-sm">
                @if (auth()->user()->hasRole('admin'))
                    <div class="flex items-center justify-between px-5 py-3.5">
                        <span class="flex items-center gap-2 text-neutral-500 dark:text-neutral-400">
                            @svg('icon-person', 'size-4! text-neutral-700 dark:text-neutral-300')
                            <span>Author</span>
                        </span>
                        <a href="{{ route('dboard.allurl.u-user', $urlAuthorName) }}"
                            class="font-semibold hover:underline text-blue-800 dark:text-emerald-500"
                            title="View all links from this user">
                            {{ $url->author->name }}
                        </a>
                    </div>
                @endif

                <div class="flex items-center justify-between px-5 py-3.5">
                    <span class="flex items-center gap-2 text-neutral-500 dark:text-neutral-400">
                        @svg('icon-calendar', 'size-4! text-neutral-700 dark:text-neutral-300')
                        <span>Created</span>
                    </span>
                    <span class="font-medium text-neutral-700 dark:text-neutral-300" title="{{ $createdAt->toDayDateTimeString() }} ({{ $createdAt->getOffsetString() }})">
                        {{ $createdAt->diffForHumans() }}
                    </span>
                </div>

                @if ($createdAt != $updatedAt)
                    <div class="flex items-center justify-between px-5 py-3.5">
                        <span class="flex items-center gap-2 text-neutral-500 dark:text-neutral-400">
                            @svg('icon-updated', 'size-4! text-neutral-700 dark:text-neutral-300')
                            <span>Last Updated</span>
                        </span>
                        <span class="font-medium text-neutral-700 dark:text-neutral-300" title="{{ $updatedAt->toDayDateTimeString() }} ({{ $updatedAt->getOffsetString() }})">
                            {{ $updatedAt->diffForHumans() }}
                        </span>
                    </div>
                @endif
            </div>
        </div>

        {{-- 2. Main Edit Form --}}
        <div class="lg:col-span-8 lg:col-start-5 lg:row-span-2 lg:row-start-1">
            <form method="post" action="{{ route('link.update', $url) }}">
                @csrf
                <div class="card card-master overflow-hidden">
                    <div class="divide-y divide-neutral-200/80 dark:divide-dark-800">
                        {{-- Title & Destination URL --}}
                        <div class="space-y-5 p-6">
                            <div>
                                <label for="title" class="block font-semibold text-sm text-neutral-800 dark:text-neutral-200">
                                    Title
                                </label>
                                <input
                                    id="title"
                                    name="title"
                                    placeholder="e.g. Q4 Product Launch Campaign"
                                    value="{{ $url->title }}"
                                    class="form-input mt-2"
                                >
                            </div>

                            <div>
                                <label for="long_url" class="block font-semibold text-sm text-neutral-800 dark:text-neutral-200">
                                    Destination URL
                                </label>
                                <input
                                    id="long_url"
                                    name="long_url"
                                    required
                                    placeholder="https://example.com/your-long-url"
                                    value="{{ $url->destination }}"
                                    class="form-input mt-2"
                                >
                            </div>
                        </div>

                        {{-- Device Targeting (Android & iOS) --}}
                        <div class="space-y-5 p-6">
                            <div>
                                <div class="flex items-center gap-2">
                                    <h3 class="font-semibold text-sm text-neutral-800 dark:text-neutral-200">
                                        Device Targeting
                                    </h3>
                                </div>
                                <p class="mt-0.5 text-xs text-neutral-500 dark:text-neutral-400">
                                    Redirect mobile visitors automatically to platform-specific app store or deep links.
                                </p>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="dest_android" class="block font-semibold text-xs text-neutral-700 dark:text-neutral-300">
                                        <span class="inline-block size-2 rounded-full bg-emerald-500"></span>
                                        Android Link
                                    </label>
                                    <input
                                        id="dest_android"
                                        name="dest_android"
                                        placeholder="https://play.google.com/store/apps"
                                        value="{{ $url->dest_android }}"
                                        class="form-input mt-1.5"
                                    >
                                </div>

                                <div>
                                    <label for="dest_ios" class="block font-semibold text-xs text-neutral-700 dark:text-neutral-300">
                                        <span class="inline-block size-2 rounded-full bg-sky-500"></span>
                                        iOS Link
                                    </label>
                                    <input
                                        id="dest_ios"
                                        name="dest_ios"
                                        placeholder="https://apps.apple.com/us/charts/iphone"
                                        value="{{ $url->dest_ios }}"
                                        class="form-input mt-1.5"
                                    >
                                </div>
                            </div>
                        </div>

                        {{-- Advanced Options Accordion --}}
                        @if($url->user_id !== \App\Models\User::GUEST_ID)
                            <div
                                x-data="{ open: sessionStorage.getItem('{{ $advOptSessionId }}') === 'true' }"
                                x-init="$watch('open', val => sessionStorage.setItem('{{ $advOptSessionId }}', val))"
                                class="p-3"
                                x-bind:class="open ? 'bg-taupe-100 dark:bg-dark-950/70' : ''"
                            >
                                <button type="button"
                                    x-on:click="open = !open"
                                    class="flex items-center justify-between w-full px-4 py-3 border border-neutral-200 dark:border-dark-700/80 rounded-lg bg-light-1 hover:bg-light-2 dark:bg-dark-950/60 dark:hover:bg-neutral-950/20 transition-colors text-left cursor-pointer"
                                    x-bind:class="open ? 'bg-light-1! border-neutral-200/80! dark:bg-neutral-950/20! dark:border-neutral-500/30!' : ''"
                                >
                                    <div class="flex items-center gap-2.5">
                                        <span
                                            class="flex items-center justify-center size-7 rounded-lg bg-white dark:bg-dark-900 ring-inset ring-1 ring-neutral-200/80 dark:ring-dark-700 transition-colors text-neutral-600 dark:text-neutral-300"
                                            x-bind:class="open ? 'text-emerald-600! dark:text-emerald-400! ring-emerald-600/30 dark:ring-emerald-400' : ''"
                                        >
                                            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6h9.75M10.5 6a1.5 1.5 0 11-3 0m3 0a1.5 1.5 0 10-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-9.75 0h9.75" />
                                            </svg>
                                        </span>
                                        <div>
                                            <span class="block font-semibold text-sm text-neutral-800 dark:text-neutral-200">
                                                Advanced Options
                                            </span>
                                            <span class="block text-xs text-neutral-500 dark:text-neutral-400">
                                                Password protection, expiration limits, and query forwarding
                                            </span>
                                        </div>
                                    </div>
                                    <svg class="size-4 transition-transform duration-200 text-neutral-400" x-bind:class="{ 'rotate-180': open }" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </button>

                                {{-- Accordion Body --}}
                                <div x-show="open" x-collapse class="mt-3 space-y-3">
                                    {{-- Password Protection Sub-card --}}
                                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 rounded-lg border border-neutral-200 dark:border-dark-800 bg-white dark:bg-dark-900 p-4">
                                        <div>
                                            <h4 class="font-semibold text-sm text-neutral-800 dark:text-neutral-200">
                                                Password Protection
                                            </h4>
                                            <p class="mt-0.5 text-xs text-neutral-500 dark:text-neutral-400">
                                                Require visitors to enter a password before accessing this link.
                                            </p>
                                        </div>
                                        <div class="flex shrink-0 items-center justify-end gap-2">
                                            @if($url->isProtected())
                                                <button type="button" x-on:click="$dispatch('open-modal', 'remove-password-modal')"
                                                    class="btn-del text-xs!"
                                                >
                                                    Remove
                                                </button>

                                                <button type="button" x-on:click="$dispatch('open-modal', 'edit-password-modal')"
                                                    class="btn-sec text-xs!"
                                                >
                                                    <span>Edit Password</span>
                                                </button>
                                            @else
                                                <button type="button" x-on:click="$dispatch('open-modal', 'add-password-modal')"
                                                    class="btn-sec text-xs!"
                                                >
                                                    <span>Add Password</span>
                                                </button>
                                            @endif
                                        </div>
                                    </div>

                                    {{-- Expiration Sub-card --}}
                                    <div class="rounded-lg border border-neutral-200 dark:border-dark-800 bg-white dark:bg-dark-900 p-4 space-y-4">
                                        <div>
                                            <h4 class="font-semibold text-sm text-neutral-800 dark:text-neutral-200">
                                                Link Expiration
                                            </h4>
                                            <p class="mt-0.5 text-xs text-neutral-500 dark:text-neutral-400">
                                                Set an expiration date or click limit. Once either condition is reached, visitors will see an expiration notice or be redirected to your fallback URL.
                                            </p>
                                        </div>

                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                            <div>
                                                <label class="block font-semibold text-xs text-neutral-700 dark:text-neutral-300">
                                                    Expiration Date (UTC)
                                                </label>
                                                <x-flat-pickr name="expires_at" value="{{ $url->expires_at }}"
                                                    :options="['time_24hr' => true, 'disableMobile' => true]"
                                                    class="flatpickr-input form-input mt-1.5"
                                                />
                                            </div>

                                            <div>
                                                <label for="expired_clicks" class="block font-semibold text-xs text-neutral-700 dark:text-neutral-300">
                                                    Click Limit
                                                </label>
                                                <input
                                                    id="expired_clicks"
                                                    name="expired_clicks"
                                                    type="number"
                                                    placeholder="0 (unlimited)"
                                                    value="{{ $url->expired_clicks }}"
                                                    class="form-input mt-1.5"
                                                >
                                            </div>
                                        </div>

                                        <div>
                                            <label for="expired_url" class="block font-semibold text-xs text-neutral-700 dark:text-neutral-300">
                                                Expiration Fallback URL
                                            </label>
                                            <p class="mt-0.5 text-[11px] text-neutral-500 dark:text-neutral-400">
                                                Visitors will be redirected here after the link expires.
                                            </p>
                                            <input
                                                id="expired_url"
                                                name="expired_url"
                                                placeholder="https://example.com/"
                                                value="{{ $url->expired_url }}"
                                                class="form-input mt-1.5"
                                            >
                                        </div>

                                        <div x-data="{
                                                count: {{ strlen((string) $url->expired_notes) }},
                                                resize(e) { e.style.height = 'auto'; e.style.height = e.scrollHeight + 'px'; }
                                            }"
                                            x-effect="if (open) $nextTick(() => resize($refs.ta_expired_notes))"
                                        >
                                            <div class="flex items-center justify-between">
                                                <label for="expired_notes" class="block font-semibold text-xs text-neutral-700 dark:text-neutral-300">
                                                    Expiration Notes
                                                </label>
                                                <span class="font-mono text-[11px] text-neutral-400 dark:text-neutral-400">
                                                    <span x-text="count"></span> / 200
                                                </span>
                                            </div>
                                            <p class="mt-0.5 text-[11px] text-neutral-500 dark:text-neutral-400">
                                                Custom message displayed on the expired link page.
                                            </p>
                                            <textarea
                                                id="expired_notes"
                                                name="expired_notes"
                                                placeholder="Enter optional note for visitors..."
                                                maxlength="200"
                                                x-ref="ta_expired_notes"
                                                x-on:input="count = $event.target.value.length; resize($event.target)"
                                                class="form-input overflow-hidden mt-1.5 min-h-19 resize-none"
                                            >{{ $url->expired_notes }}</textarea>
                                        </div>
                                    </div>

                                    {{-- Forward Query Parameters Sub-card --}}
                                    @if (settings()->forward_query && $url->author->forward_query)
                                        <div class="rounded-lg border border-neutral-200 dark:border-dark-800 bg-white dark:bg-dark-900 p-4 flex items-start justify-between gap-4">
                                            <div class="space-y-2">
                                                <div class="flex items-center gap-2">
                                                    <span class="font-semibold text-sm text-neutral-800 dark:text-neutral-200">
                                                        Forward Query Parameters
                                                    </span>
                                                </div>
                                                <p class="text-xs leading-relaxed text-neutral-500 dark:text-neutral-400">
                                                    Forward query parameters from your short link to the destination URL. For example,
                                                    <code class="px-1.5 py-0.5 rounded bg-neutral-100 dark:bg-dark-800 font-mono text-[11px] text-neutral-700 dark:text-neutral-300">https://short.link/abc?utm_medium=social</code>
                                                    will redirect to
                                                    <code class="px-1.5 py-0.5 rounded bg-neutral-100 dark:bg-dark-800 font-mono text-[11px] text-neutral-700 dark:text-neutral-300">https://example.com?utm_medium=social</code>.
                                                </p>
                                            </div>

                                            <label class="switch shrink-0 mt-1">
                                                <input type="checkbox" name="forward_query" value="1" {{ $url->forward_query ? 'checked' : '' }}>
                                                <span class="slider"></span>
                                            </label>
                                        </div>
                                    @else
                                        <input type="hidden" name="forward_query" value="{{ $url->forward_query ? true : false }}">
                                    @endif
                                </div>
                            </div>
                        @endif
                    </div>

                    {{-- Card Footer Action Bar --}}
                    <div class="flex items-center justify-between px-6 py-4 border-t border-neutral-200 dark:border-dark-800 bg-white dark:bg-dark-900">
                        <span class="text-xs text-neutral-500 dark:text-neutral-400">
                            Changes take effect immediately upon saving.
                        </span>
                        <button type="submit" class="btn-prim">Save Changes</button>
                    </div>
                </div>
            </form>
        </div>

        {{-- 3. Danger Zone Card --}}
        <div class="card card-master overflow-hidden lg:col-span-4 lg:col-start-1 lg:row-start-2 border-pink-200/80! dark:border-red-500/25! dark:bg-dark-900!">
            <div class="p-5">
                <p class="mt-1 text-xs leading-relaxed text-neutral-500 dark:text-neutral-400">
                    Permanently remove this short link and all associated click analytics. This action cannot be undone.
                </p>
                <form method="post" action="{{ route('link.delete', $url) }}"
                    onsubmit="return confirm('Are you sure you want to delete this link?');"
                    class="mt-4">
                    @csrf @method('DELETE')
                    <input type="hidden" name="redirect_to" value="dashboard">
                    <button type="submit" class="btn-del w-full font-semibold! text-xs!">
                        @svg('icon-trash', 'size-3.5')
                        <span>Delete Link</span>
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- Password Modals (kept outside the main form) --}}
    @if(!$url->isProtected())
        @include('admin.linkpassword.create')
    @else
        @include('admin.linkpassword.edit')

        <x-modal name="remove-password-modal" maxWidth="md">
            <x-slot:title>Remove Password for <span class="font-semibold dark:text-emerald-500">{{ $url->keyword }}</span></x-slot:title>
            <form method="post" action="{{ route('link.password.delete', $url) }}" class="space-y-6">
                @csrf @method('DELETE')
                <p class="mt-2 mb-2 font-light text-sm dark:text-neutral-400">
                    Are you sure you want to remove the password for this link? This action cannot be undone.
                </p>

                <div class="flex items-center justify-end gap-2 mt-10">
                    <button type="submit" class="btn-del">
                        Remove Password
                    </button>
                </div>
            </form>
        </x-modal>
    @endif
</div>
@endsection
