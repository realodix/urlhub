<div {{ $attributes->merge(['class' => 'hidden sm:flex sm:items-center sm:ml-6']) }}>
@auth
    {{-- Settings Dropdown --}}
    <div class="relative ml-3">
        <div class="relative" x-data="{ open: false }" x-on:click.away="open = false">
            <div x-on:click="open = ! open">
                <button class="navbar-toggler items-center">
                    <div class="font-semibold text-base text-primary-800 dark:text-primary-500">
                        {{ str()->title(auth()->user()->name) }}
                    </div>
                    <svg class="ml-2 -mr-0.5 w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" clip-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"></path></svg>
                </button>
            </div>
            <div class="absolute right-0 z-50 mt-2 w-48 rounded-md shadow-lg origin-top-right"
                x-on:click="open = false" x-show="open"
                x-transition
                {{-- Prevent blinking --}}
                style="display: none;"
            >
                <div class="py-1 rounded-md bg-white dark:bg-dark-900 ring-1 ring-black/5 dark:ring-dark-700">
                    @if (Route::currentRouteName() != 'dashboard')
                        <a class="nav-item" href="{{ route('dashboard') }}">
                            @svg('icon-dashboard', 'mr-1')
                            Dashboard
                        </a>

                        <hr>
                    @endif

                    {{-- Account Management --}}
                    <div class="block px-4 py-2 text-xs text-slate-400 dark:text-dark-500">
                        Manage Account
                    </div>

                    @include('partials.header_nav-item_account')
                </div>
            </div>
        </div>
    </div>
@else
    <a href="{{ route('login') }}" class="btn-prim px-3! rounded-lg! text-xs! min-w-17.5">
        Log in
    </a>
@endauth
</div>
