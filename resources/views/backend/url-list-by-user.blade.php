@extends('layouts.backend')

@section('title', 'Links > '. $author)
@section('content')
<div class="container-alt max-w-340">
    <div class="card card-master overflow-hidden">
        <div class="flex flex-wrap items-center justify-between gap-4 px-6 py-4 border-b border-neutral-200/80 dark:border-dark-800 bg-neutral-50 dark:bg-dark-950/40">
            <div>
                <h1 class="font-semibold text-lg sm:text-xl tracking-tight text-neutral-900 dark:text-white">
                    Links created by {{ $author }}
                </h1>
            </div>
        </div>

        <div class="p-6">
            @livewire('table.UrlTableByUser', ['user_id' => \App\Models\User::findIdByName($author)])
        </div>
    </div>
</div>
@endsection
