@extends('layouts.admin')

@section('title', 'URLs List')
@section('content')
<div class="container-alt max-w-340">
    <div class="w-full md:max-w-md">
        @include('partials.messages')
    </div>

    <div class="card card-master overflow-hidden">
        <div class="flex flex-wrap items-center justify-between gap-4 px-6 py-4 border-b border-neutral-200 dark:border-dark-800 dark:bg-dark-950/40">
            <div>
                <h1 class="font-semibold text-lg sm:text-xl text-neutral-900 dark:text-white">
                    List of All URLs
                </h1>
            </div>

            <div class="flex items-center gap-2">
                <a href="{{ route('dboard.allurl.u-user', \App\Models\User::GUEST_NAME) }}"
                    title="Shortened links by Guests"
                    class="btn bg-white hover:bg-neutral-100 dark:bg-transparent dark:hover:bg-indigo-500/10 ring ring-neutral-300 dark:ring-dark-700 font-semibold text-xs text-neutral-700 dark:text-indigo-300 dark:hover:text-indigo-400 shadow"
                >
                    <span>By Guest</span>
                </a>

                <a href="{{ route('dboard.links.restricted') }}"
                    title="Restricted links"
                    class="btn bg-white hover:bg-neutral-100 dark:bg-transparent dark:hover:bg-indigo-500/10 ring ring-neutral-300 dark:ring-dark-700 font-semibold text-xs text-neutral-700 dark:text-indigo-300 dark:hover:text-indigo-400 shadow"
                >
                    <span>Restricted</span>
                </a>
            </div>
        </div>

        <div class="p-6">
            @livewire('table.UrlTable')
        </div>
    </div>
</div>
@endsection
