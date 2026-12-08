@extends('layouts.backend')

@section('title', $user->name)
@section('content')
<div class="container-alt">
    <div class="card ml-0 lg:ml-12 max-w-4xl p-8">
        <div class="mb-4 font-bold text-xl">Confirm User Deletion</div>
        <div class="card-body">
            <p>Are you sure you want to delete user: <strong class="text-primary-700 dark:text-emerald-500">{{ $user->name }}</strong> <span class="text-primary-700 dark:text-emerald-500">({{ $user->email }})</span>? All of the user's data will be permanently deleted. This action cannot be undone.</p>

            <br>
            <br>

            <div class="flex justify-end">
                <form action="{{ route('user.delete', $user) }}" method="POST">
                    @csrf @method('DELETE')
                    <button type="submit"
                        class="inline-flex items-center gap-1.5 h-8 px-3 border rounded-lg shadow-2xs transition font-medium text-xs
                            bg-white hover:bg-red-50 text-red-600 border-red-200/80 hover:border-red-300
                            dark:bg-dark-800 dark:hover:bg-red-950/40 dark:text-red-400 dark:hover:text-red-500 dark:border-red-900/50 dark:hover:border-red-500"
                    >
                        Confirm Deletion
                    </button>
                    <a href="{{ url()->previous() }}"
                        class="btn-sec text-xs! ml-4"
                    >
                        Cancel
                    </a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
