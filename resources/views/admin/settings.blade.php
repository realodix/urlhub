@extends('layouts.admin')

@section('title', 'Settings')
@section('content')
@php
    $errFormInput = 'border-red-400! focus:border-red-500! focus:ring-red-500/10!'
@endphp
<div class="container-alt">
    <div class="mx-auto max-w-3xl pb-12">
        @include('partials.messages')

        <!-- Page Header -->
        <div class="p-[5px_10px] md:p-0">
            <h1 class="font-semibold text-2xl tracking-tight text-neutral-900 dark:text-white">
                Settings
            </h1>
            <p class="mt-1 text-sm text-neutral-500 dark:text-neutral-400">
                Manage general access, short URL generation rules, and redirection behavior.
            </p>
        </div>

        <form method="post" action="{{ route('dboard.settings.update') }}" class="mt-6 space-y-6">
            @csrf
            <!-- Card 1: General Access -->
            <div class="space-y-3">
                <div>
                    <h2 class="font-semibold text-base text-neutral-900 dark:text-white">
                        General Access
                    </h2>
                    <p class="mt-0.5 text-xs text-neutral-500 dark:text-neutral-400">
                        Control public permissions for creating links and registering accounts.
                    </p>
                </div>
                <div class="card card-master overflow-hidden">
                    <div class="px-6 divide-y divide-neutral-100 dark:divide-dark-800">
                        <!-- Guest Shortening -->
                        <div class="flex items-start justify-between gap-6 py-5">
                            <div class="space-y-1">
                                <label for="public_shortening" class="form-label">
                                    Guest Shortening
                                </label>
                                <p class="text-xs leading-relaxed text-neutral-500 dark:text-neutral-400">
                                    Allow visitors without an account to create short links. When disabled, users must sign in to shorten URLs.
                                </p>
                            </div>
                            <div class="shrink-0 pt-0.5">
                                <label class="switch">
                                    <input id="public_shortening" type="checkbox" name="public_shortening" value="1" @checked($settings->public_shortening)>
                                    <span class="slider"></span>
                                </label>
                            </div>
                        </div>

                        <!-- Account Registration -->
                        <div class="flex items-start justify-between gap-6 py-5">
                            <div class="space-y-1">
                                <label for="public_registration" class="form-label">
                                    Account Registration
                                </label>
                                <p class="text-xs leading-relaxed text-neutral-500 dark:text-neutral-400">
                                    Allow visitors to create a new account. When disabled, only administrators can add new users.
                                </p>
                            </div>
                            <div class="shrink-0 pt-0.5">
                                <label class="switch">
                                    <input id="public_registration" type="checkbox" name="public_registration" value="1" @checked($settings->public_registration)>
                                    <span class="slider"></span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 2: Short URL -->
            <div class="space-y-3">
                <div>
                    <h2 class="font-semibold text-base text-neutral-900 dark:text-white">
                    Short URL
                    </h2>
                    <p class="mt-0.5 text-xs text-neutral-500 dark:text-neutral-400">
                        Configure keyword character limits, metadata fetching, and favicon sources.
                    </p>
                </div>
                <div class="card card-master overflow-hidden">
                    <div class="px-6 divide-y divide-neutral-100 dark:divide-dark-800">
                        <!-- Keyword Length -->
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 py-5">
                            <div class="space-y-1 max-w-md">
                                <label for="keyword_length" class="form-label">
                                    Keyword Length
                                </label>
                                <p class="text-xs leading-relaxed text-neutral-500 dark:text-neutral-400">
                                    Number of characters used in generated short URL keywords.
                                </p>
                                <span class="inline-block px-2 py-0.5 rounded-md bg-neutral-100 dark:bg-dark-800 font-medium tabular-nums text-[11px] text-neutral-600 dark:text-emerald-300">
                                    Range: {{ $settings::KEY_LEN_LOW }} – {{ $settings::KEY_LEN_UP }}
                                </span>
                            </div>
                            <div class="shrink-0 w-full sm:w-36">
                                <input type="number" required name="keyword_length" value="{{ $settings->key_len }}" id="keyword_length"
                                    class="form-input @error('keyword_length') {{$errFormInput}} @enderror"
                                >
                            </div>
                        </div>

                        <!-- Min. Custom Keyword Length -->
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 py-5">
                            <div class="space-y-1 max-w-md">
                                <label for="custom_keyword_min_length" class="form-label">
                                    Min. Custom Keyword Length
                                </label>
                                <p class="text-xs leading-relaxed text-neutral-500 dark:text-neutral-400">
                                    Minimum number of characters allowed when creating a custom keyword.
                                </p>
                                <span class="inline-block px-2 py-0.5 rounded-md bg-neutral-100 dark:bg-dark-800 font-medium tabular-nums text-[11px] text-neutral-600 dark:text-emerald-300">
                                    Range: {{ $settings::CST_KEY_MIN_LEN_LOW }} – {{ $settings::CST_KEY_MIN_LEN_UP }}
                                </span>
                            </div>
                            <div class="shrink-0 w-full sm:w-36">
                                <input type="number" required name="custom_keyword_min_length" value="{{ $settings->cst_key_min_len }}" id="custom_keyword_min_length"
                                    class="form-input @error('custom_keyword_min_length') {{$errFormInput}} @enderror"
                                >
                            </div>
                        </div>

                        <!-- Max. Custom Keyword Length -->
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 py-5">
                            <div class="space-y-1 max-w-md">
                                <label for="custom_keyword_max_length" class="form-label">
                                    Max. Custom Keyword Length
                                </label>
                                <p class="text-xs leading-relaxed text-neutral-500 dark:text-neutral-400">
                                    Maximum number of characters allowed when creating a custom keyword.
                                </p>
                                <span class="inline-block px-2 py-0.5 rounded-md bg-neutral-100 dark:bg-dark-800 font-medium tabular-nums text-[11px] text-neutral-600 dark:text-emerald-300">
                                    Range: {{ $settings::CST_KEY_MAX_LEN_LOW }} – {{ $settings::CST_KEY_MAX_LEN_UP }}
                                </span>
                            </div>
                            <div class="shrink-0 w-full sm:w-36">
                                <input type="number" required name="custom_keyword_max_length" value="{{ $settings->cst_key_max_len }}" id="custom_keyword_max_length"
                                    class="form-input @error('custom_keyword_max_length') {{$errFormInput}} @enderror"
                                >
                            </div>
                        </div>

                        <!-- Favicon Provider -->
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 py-5">
                            <div class="space-y-1 max-w-md">
                                <label for="favicon_provider" class="form-label">
                                    Favicon Provider
                                </label>
                                <p class="text-xs leading-relaxed text-neutral-500 dark:text-neutral-400">
                                    Select the external service used to fetch website icons for your links.
                                </p>
                            </div>
                            <div class="shrink-0 w-full sm:w-44">
                                <select id="favicon_provider" name="favicon_provider" class="form-input">
                                    <option value="duckduckgo" @selected($settings->favicon_provider == 'duckduckgo')>DuckDuckGo</option>
                                    <option value="google" @selected($settings->favicon_provider == 'google')>Google</option>
                                </select>
                            </div>
                        </div>

                        <!-- Autofill Title -->
                        <div class="flex items-start justify-between gap-6 py-5">
                            <div class="space-y-1">
                                <label for="autofill_link_title" class="form-label">
                                    Auto-Fill Title
                                </label>
                                <p class="text-xs leading-relaxed text-neutral-500 dark:text-neutral-400">
                                    Retrieve the destination webpage's title and populate the link title field when creating a short link.
                                </p>

                                <div class="mt-4 p-1 bg-amber-50 dark:bg-dark-800 border-l-2 border-orange-500 dark:border-orange-700 rounded-lg">
                                    <div class="flex items-start gap-2">
                                        <svg class="shrink-0 mt-0.5 size-4 text-orange-500 dark:text-orange-600" viewBox="0 0 24 24" fill="currentColor"><path d="M12.8534 5.314C12.4635 4.67593 11.5368 4.67593 11.1468 5.314L3.71295 17.4785C3.30573 18.1449 3.7853 19 4.56623 19H19.434C20.2149 19 20.6945 18.1449 20.2873 17.4785L12.8534 5.314ZM9.44027 4.2711C10.6101 2.3569 13.3902 2.3569 14.56 4.2711L21.9938 16.4356C23.2155 18.4347 21.7768 21 19.434 21H4.56623C2.22344 21 0.784738 18.4347 2.00639 16.4356L9.44027 4.2711ZM12.0001 8.99999C12.5524 8.99999 13.0001 9.44771 13.0001 9.99999V13C13.0001 13.5523 12.5524 14 12.0001 14C11.4478 14 11.0001 13.5523 11.0001 13V9.99999C11.0001 9.44771 11.4478 8.99999 12.0001 8.99999ZM10.8517 16.5001C10.8517 15.865 11.3665 15.3501 12.0017 15.3501C12.6368 15.3501 13.1517 15.8649 13.1517 16.5001C13.1517 17.1352 12.6368 17.6501 12.0017 17.6501C11.3665 17.6501 10.8517 17.1352 10.8517 16.5001Z" fill="currentColor"></path></svg>

                                        <div class="flex-1 text-xs">
                                            <p class="leading-relaxed text-orange-800 dark:text-neutral-400">
                                                URLs pointing to internal network resources may expose information that is not publicly accessible.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="shrink-0 pt-0.5">
                                <label class="switch">
                                    <input id="autofill_link_title" type="checkbox" name="autofill_link_title" value="1" @checked($settings->autofill_link_title)>
                                    <span class="slider"></span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 3: Redirection -->
            <div class="space-y-3">
                <div>
                    <h2 class="font-semibold text-base text-neutral-900 dark:text-white">
                        Redirection
                    </h2>
                    <p class="mt-0.5 text-xs text-neutral-500 dark:text-neutral-400">
                        Customize URL parameter forwarding and visitor traffic filtering.
                    </p>
                </div>
                <div class="card card-master overflow-hidden">
                    <div class="px-6 divide-y divide-neutral-100 dark:divide-dark-800">
                        <!-- Forward Query Parameters -->
                        <div class="flex items-start justify-between gap-6 py-5">
                            <div class="space-y-1.5">
                                <label for="forward_query" class="form-label">
                                    Forward Query Parameters
                                </label>
                                <p class="text-xs leading-relaxed text-neutral-500 dark:text-neutral-400">
                                    Forward query parameters from your short link to the destination URL. For example,
                                    <code class="px-1.5 py-0.5 rounded bg-neutral-100 dark:bg-dark-800 font-mono text-[11px] text-neutral-700 dark:text-neutral-300">https://short.link/abc?utm_medium=social</code>
                                    will redirect to
                                    <code class="px-1.5 py-0.5 rounded bg-neutral-100 dark:bg-dark-800 font-mono text-[11px] text-neutral-700 dark:text-neutral-300">https://example.com?utm_medium=social</code>.
                                </p>
                            </div>
                            <div class="shrink-0 pt-0.5">
                                <label class="switch">
                                    <input id="forward_query" type="checkbox" name="forward_query" value="1" @checked($settings->forward_query)>
                                    <span class="slider"></span>
                                </label>
                            </div>
                        </div>

                        <!-- Track Bot Visits -->
                        <div class="flex items-start justify-between gap-6 py-5">
                            <div class="space-y-1">
                                <label for="track_bot_visits" class="form-label">
                                    Track Bot Visits
                                </label>
                                <p class="text-xs leading-relaxed text-neutral-500 dark:text-neutral-400">
                                    When enabled, visits from web crawlers and bots will be recorded in the database and included in your link statistics. If disabled, these visits will be ignored and not stored.
                                </p>
                            </div>
                            <div class="shrink-0 pt-0.5">
                                <label class="switch">
                                    <input id="track_bot_visits" type="checkbox" name="track_bot_visits" value="1" @checked($settings->track_bot_visits)>
                                    <span class="slider"></span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sticky Global Action Bar -->
            <div class="sticky bottom-4 z-20 flex items-center justify-between px-6 py-3.5 border border-neutral-200/90 dark:border-dark-800 rounded-lg bg-white/90 dark:bg-dark-950/80 shadow-lg backdrop-blur-md">
                <p class="text-xs text-neutral-500 dark:text-neutral-400">
                    Changes take effect immediately after saving.
                </p>
                <button type="submit" class="btn-prim">Save Changes</button>
            </div>
        </form>
    </div>
</div>
@endsection
