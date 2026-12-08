@extends('layouts.backend')

@section('title', 'Restricted Links')
@section('content')
    <div class="container-alt max-w-340">
        <div class="w-full md:max-w-md">
            @include('partials.messages')
        </div>

        <div class="card card-master overflow-hidden">
            <div class="flex flex-wrap items-center justify-between gap-4 px-6 py-4 border-b border-neutral-200/80 dark:border-dark-800 bg-neutral-50 dark:bg-dark-950/40">
                <div>
                    <h1 class="font-semibold text-lg sm:text-xl tracking-tight text-neutral-900 dark:text-white">
                        Restricted Links
                    </h1>
                </div>
            </div>

            <div class="p-6">
                @livewire('table.UrlTableByRestricted', ['author' => $author ?? null])
            </div>
        </div>
    </div>
@endsection
