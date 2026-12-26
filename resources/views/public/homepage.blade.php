@extends('layouts.public')

@section('css_class', 'public home')
@section('content')
<div class="relative overflow-hidden isolate pt-14 sm:pt-20 pb-24 sm:pb-32">
    {{-- Background --}}
    <div class="-z-10 absolute inset-0 overflow-hidden pointer-events-none">
        <div
            class="absolute inset-0 bg-[radial-gradient(#d4d4d4_1px,transparent_1px)] dark:bg-[radial-gradient(#262626_1px,transparent_1px)] bg-size-[24px_24px] mask-[radial-gradient(ellipse_70%_60%_at_50%_20%,black,transparent)]"
            aria-hidden="true"
        ></div>
        <div class="absolute -top-24 right-0 w-152 h-152 rounded-full bg-blue-500/10 dark:bg-blue-500/10 blur-3xl" aria-hidden="true"></div>
        <div class="absolute top-40 -left-24 w-md h-112 rounded-full bg-emerald-500/8 dark:bg-emerald-500/8 blur-3xl" aria-hidden="true"></div>
    </div>

    <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
        {{-- Split Hero Section --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
            {{-- Left Column --}}
            <div class="lg:col-span-6 text-left">
                <h1 class="font-black text-4xl sm:text-6xl leading-[0.98] tracking-[-0.055em] text-neutral-800 dark:text-white">
                    Long links out.
                    <span class="block text-indigo-500 dark:text-indigo-400">Good links in.</span>
                </h1>

                <p class="mt-5 max-w-lg text-base sm:text-lg leading-relaxed text-neutral-600 dark:text-neutral-400">
                    Make every URL easier to share. Create short, memorable links with your own alias—without the clutter.
                </p>

                {{-- Quick Highlights --}}
                <div class="mt-8 flex flex-wrap items-center gap-x-6 gap-y-3 text-sm text-neutral-600 dark:text-neutral-400">
                    <div class="inline-flex items-center gap-2">
                        <svg class="size-4 text-emerald-600 dark:text-emerald-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                        </svg>
                        <span>Instant redirects</span>
                    </div>
                    <div class="inline-flex items-center gap-2">
                        <svg class="size-4 text-emerald-600 dark:text-emerald-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                        </svg>
                        <span>Custom slugs</span>
                    </div>
                    <div class="inline-flex items-center gap-2">
                        <svg class="size-4 text-emerald-600 dark:text-emerald-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                        </svg>
                        <span>QR &amp; analytics</span>
                    </div>
                </div>
            </div>

            {{-- Right Column: Floating Shortener Panel --}}
            @if (auth()->check() || settings()->public_shortening)
                <div
                    class="lg:col-span-6 w-full"
                    x-data="{
                        showCustom: {{ old('custom_key') ? 'true' : 'false' }},
                        hasKeywordError: false,
                        checkKeywordError() {
                            if (!this.showCustom) {
                                this.hasKeywordError = false;
                                return;
                            }
                            const wrapper = this.$refs.keywordWrapper;
                            if (!wrapper) return;
                            const errorEl = wrapper.querySelector('span > span, p');
                            this.hasKeywordError = !!(errorEl && errorEl.textContent.trim().length > 0);
                        }
                    }"
                    x-init="
                        const observer = new MutationObserver(() => checkKeywordError());
                        observer.observe($refs.keywordWrapper, { childList: true, subtree: true, characterData: true });
                        $watch('showCustom', () => $nextTick(() => checkKeywordError()));
                    "
                >
                    <div class="overflow-hidden border border-neutral-200/90 dark:border-dark-800 rounded-3xl bg-white dark:bg-dark-900 shadow-[0_20px_60px_-15px_rgba(15,23,42,0.12)] dark:shadow-[0_20px_60px_-15px_rgba(0,0,0,0.6)]">
                        {{-- Subtle Card Header --}}
                        <div class="flex items-center justify-between px-5 py-3.5 border-b border-neutral-100 dark:border-dark-800 bg-neutral-50/80 dark:bg-dark-950/60">
                            <div class="flex items-center gap-2.5">
                                <span class="flex items-center justify-center size-7 rounded-lg bg-blue-600/10 text-blue-600 dark:bg-blue-500/15 dark:text-blue-400">
                                    <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 011.242 7.244l-4.5 4.5a4.5 4.5 0 01-6.364-6.364l1.757-1.757m13.35-.622l1.757-1.757a4.5 4.5 0 00-6.364-6.364l-4.5 4.5a4.5 4.5 0 001.242 7.244" />
                                    </svg>
                                </span>
                                <span class="font-semibold text-sm text-neutral-800 dark:text-neutral-100">Create a short link</span>
                            </div>
                            <span class="font-mono text-[11px] px-2 py-0.5 rounded-md bg-white dark:bg-dark-900 border border-neutral-200/80 dark:border-dark-700 text-neutral-500 dark:text-neutral-400">
                                {{ request()->getHttpHost() }}
                            </span>
                        </div>

                        {{-- Form Body --}}
                        <form method="post" action="{{ route('link.create') }}" x-on:submit="if (hasKeywordError) $event.preventDefault()" class="p-5 sm:p-6 space-y-4">
                            @csrf

                            <div>
                                <label for="long_url" class="block mb-1.5 text-xs font-medium text-neutral-600 dark:text-neutral-400">
                                    Destination URL
                                </label>
                                <input required type="url" name="long_url"
                                    value="{{ old('long_url') }}"
                                    placeholder="https://example.com/your/very/long/url"
                                    id="long_url"
                                    class="w-full h-12 px-4 border border-neutral-200 focus:border-blue-500 dark:border-dark-700 dark:focus:border-blue-500 focus:outline-none rounded-xl bg-neutral-50/50 focus:bg-white dark:bg-dark-950/70 dark:focus:bg-dark-950 focus:ring-4 focus:ring-blue-500/10 dark:focus:ring-blue-500/15 transition-all duration-200 text-sm sm:text-base text-neutral-900 dark:text-neutral-100 placeholder-neutral-400 dark:placeholder-dark-500"
                                >
                            </div>

                            {{-- Toggle Custom Alias --}}
                            <div>
                                <div class="flex items-center justify-between">
                                    <button
                                        type="button"
                                        x-on:click="showCustom = !showCustom"
                                        class="inline-flex items-center gap-1.5 text-xs font-medium text-neutral-600 hover:text-neutral-900 dark:text-neutral-300 dark:hover:text-white transition-colors cursor-pointer"
                                    >
                                        <svg class="size-3.5 text-emerald-600 dark:text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6z" />
                                        </svg>
                                        <span>Custom alias (optional)</span>
                                        <svg class="size-3.5 transition-transform duration-200 text-neutral-400" x-bind:class="{ 'rotate-180': showCustom }" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                                        </svg>
                                    </button>
                                </div>

                                <div
                                    x-show="showCustom"
                                    x-transition:enter="transition ease-out duration-200"
                                    x-transition:enter-start="opacity-0 -translate-y-1"
                                    x-transition:enter-end="opacity-100 translate-y-0"
                                    class="mt-2.5 flex flex-col sm:flex-row sm:items-start gap-2"
                                >
                                    <div class="inline-flex shrink-0 items-center h-11 px-3 border border-neutral-200 dark:border-dark-700 rounded-xl bg-neutral-50 dark:bg-dark-950 font-mono text-xs text-neutral-500 dark:text-neutral-400 select-none">
                                        {{ request()->getHttpHost() }}/
                                    </div>

                                    {{-- Livewire Wrapper --}}
                                    <div
                                        x-ref="keywordWrapper"
                                        x-bind:class="hasKeywordError
                                            ? '[&_input]:border-rose-400! focus-within:[&_input]:border-rose-500! focus-within:[&_input]:ring-rose-500/15! dark:[&_input]:border-rose-500/60!'
                                            : '[&_input]:border-neutral-200! focus-within:[&_input]:border-emerald-500! focus-within:[&_input]:ring-emerald-500/15! dark:[&_input]:border-dark-700!'"
                                        class="min-w-0 flex-1 [&>span]:block
                                            [&_input]:m-0! [&_input]:h-11! [&_input]:w-full! [&_input]:rounded-xl! [&_input]:border! [&_input]:bg-white! [&_input]:px-3.5! [&_input]:py-0! [&_input]:font-mono [&_input]:text-sm! [&_input]:font-semibold [&_input]:text-emerald-600 [&_input]:shadow-2xs [&_input]:transition-all
                                            focus-within:[&_input]:ring-4!
                                            dark:[&_input]:bg-dark-950! dark:[&_input]:text-emerald-400
                                            [&_span_span]:mt-1.5 [&_span_span]:block [&_span_span]:text-left [&_span_span]:text-xs [&_span_span]:font-medium [&_span_span]:text-rose-500 dark:[&_span_span]:text-rose-400
                                            [&_p]:mt-1.5 [&_p]:block [&_p]:text-left [&_p]:text-xs [&_p]:font-medium [&_p]:text-rose-500 dark:[&_p]:text-rose-400"
                                    >
                                        @livewire('validation.validate-custom-keyword')
                                    </div>
                                </div>
                            </div>

                            <button
                                type="submit"
                                x-bind:disabled="hasKeywordError"
                                x-bind:class="hasKeywordError
                                    ? 'cursor-not-allowed bg-neutral-100 text-neutral-400 dark:bg-dark-800 dark:text-neutral-500'
                                    : 'text-white bg-blue-600 hover:bg-blue-700 dark:bg-blue-600 dark:hover:bg-blue-500 shadow-sm shadow-blue-600/20 active:scale-[0.99] cursor-pointer'"
                                class="group inline-flex w-full items-center justify-center gap-2 h-12 px-6 rounded-xl transition-all duration-200 font-semibold text-sm sm:text-[0.9375rem]"
                            >
                                <span>Shorten URL</span>
                                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"
                                    class="size-4 transition-transform duration-200"
                                    x-bind:class="hasKeywordError ? '' : 'group-hover:translate-x-0.5'"
                                >
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                                </svg>
                            </button>
                        </form>
                    </div>

                    {{-- Flash / Result Messages --}}
                    <div class="mt-4">
                        @include('partials.messages')
                    </div>
                </div>
            @endif
        </div>

        {{-- Feature Highlights Section --}}
        <div class="mt-20 sm:mt-24 pt-12 border-t border-neutral-200/70 dark:border-dark-800/80">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                <div class="group p-6 rounded-2xl bg-white hover:bg-white dark:bg-dark-900/50 dark:hover:bg-dark-900 border border-neutral-200/70 hover:border-blue-500/30 dark:border-dark-800 dark:hover:border-blue-500/30 transition-all duration-200">
                    <div class="flex items-center gap-3 mb-3">
                        <span class="flex items-center justify-center size-8 rounded-lg bg-blue-500/10 text-blue-600 dark:text-blue-400">
                            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z" />
                            </svg>
                        </span>
                        <h3 class="font-semibold text-sm text-neutral-900 dark:text-neutral-100">Instant Redirects</h3>
                    </div>
                    <p class="text-[13px] leading-relaxed text-neutral-500 dark:text-neutral-400">
                        Quick, straightforward redirection that gets visitors to their destination without unnecessary steps.
                    </p>
                </div>

                <div class="group p-6 rounded-2xl bg-white hover:bg-white dark:bg-dark-900/50 dark:hover:bg-dark-900 border border-neutral-200/70 hover:border-emerald-500/30 dark:border-dark-800 dark:hover:border-emerald-500/30 transition-all duration-200">
                    <div class="flex items-center gap-3 mb-3">
                        <span class="flex items-center justify-center size-8 rounded-lg bg-emerald-500/10 text-emerald-600 dark:text-emerald-400">
                            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                            </svg>
                        </span>
                        <h3 class="font-semibold text-sm text-neutral-900 dark:text-neutral-100">Custom Aliases</h3>
                    </div>
                    <p class="text-[13px] leading-relaxed text-neutral-500 dark:text-neutral-400">
                        Turn random characters into a recognizable keyword that is easier to remember and share.
                    </p>
                </div>

                <div class="group p-6 rounded-2xl bg-white hover:bg-white dark:bg-dark-900/50 dark:hover:bg-dark-900 border border-neutral-200/70 hover:border-indigo-500/30 dark:border-dark-800 dark:hover:border-indigo-500/30 transition-all duration-200">
                    <div class="flex items-center gap-3 mb-3">
                        <span class="flex items-center justify-center size-8 rounded-lg bg-indigo-500/10 text-indigo-600 dark:text-indigo-400">
                            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z" />
                            </svg>
                        </span>
                        <h3 class="font-semibold text-sm text-neutral-900 dark:text-neutral-100">Click Analytics</h3>
                    </div>
                    <p class="text-[13px] leading-relaxed text-neutral-500 dark:text-neutral-400">
                        Monitor link performance and visitor insights effortlessly from your personal dashboard.
                    </p>
                </div>

                <div class="group p-6 rounded-2xl bg-white hover:bg-white dark:bg-dark-900/50 dark:hover:bg-dark-900 border border-neutral-200/70 hover:border-indigo-500/30 dark:border-dark-800 dark:hover:border-indigo-500/30 transition-all duration-200">
                    <div class="flex items-center gap-3 mb-3">
                        <span class="flex items-center justify-center size-8 rounded-lg bg-indigo-500/10 text-indigo-600 dark:text-indigo-400">
                            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 013.75 9.375v-4.5zM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 01-1.125-1.125v-4.5zM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0113.5 9.375v-4.5z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 6.75h.75v.75h-.75v-.75zM6.75 16.5h.75v.75h-.75v-.75zM16.5 6.75h.75v.75h-.75v-.75zM13.5 13.5h.75v.75h-.75v-.75zM13.5 19.5h.75v.75h-.75v-.75zM19.5 13.5h.75v.75h-.75v-.75zM19.5 19.5h.75v.75h-.75v-.75zM16.5 16.5h.75v.75h-.75v-.75z" />
                            </svg>
                        </span>
                        <h3 class="font-semibold text-sm text-neutral-900 dark:text-neutral-100">QR Codes</h3>
                    </div>
                    <p class="text-[13px] leading-relaxed text-neutral-500 dark:text-neutral-400">
                        Bring your short links into the real world with scannable QR codes for print and digital use.
                    </p>
                </div>

                <div class="group p-6 rounded-2xl bg-white hover:bg-white dark:bg-dark-900/50 dark:hover:bg-dark-900 border border-neutral-200/70 hover:border-blue-500/30 dark:border-dark-800 dark:hover:border-blue-500/30 transition-all duration-200">
                    <div class="flex items-center gap-3 mb-3">
                        <span class="flex items-center justify-center size-8 rounded-lg bg-blue-500/10 text-blue-600 dark:text-blue-400">
                            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                            </svg>
                        </span>
                        <h3 class="font-semibold text-sm text-neutral-900 dark:text-neutral-100">Password Protection</h3>
                    </div>
                    <p class="text-[13px] leading-relaxed text-neutral-500 dark:text-neutral-400">
                        Add a password to a link when you want to limit who can open its destination.
                    </p>
                </div>

                <div class="group p-6 rounded-2xl bg-white hover:bg-white dark:bg-dark-900/50 dark:hover:bg-dark-900 border border-neutral-200/70 hover:border-emerald-500/30 dark:border-dark-800 dark:hover:border-emerald-500/30 transition-all duration-200">
                    <div class="flex items-center gap-3 mb-3">
                        <span class="flex items-center justify-center size-8 rounded-lg bg-emerald-500/10 text-emerald-600 dark:text-emerald-400">
                            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                            </svg>
                        </span>
                        <h3 class="font-semibold text-sm text-neutral-900 dark:text-neutral-100">Custom Validity</h3>
                    </div>
                    <p class="text-[13px] leading-relaxed text-neutral-500 dark:text-neutral-400">
                        Set an expiration date and time to control how long a link remains available.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
