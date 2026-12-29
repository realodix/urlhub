<div>
    @php
        $linkClasses = 'text-slate-700 hover:text-sky-600 dark:text-dark-400 dark:hover:text-emerald-400';
        if ($model->isExpired()) {
            $linkClasses .= ' line-through text-pink-800! hover:text-pink-600!';
        }
    @endphp

    <div class="flex items-center gap-1">
        <img src="{{ \App\Helpers\Helper::faviconUrl($model->destination) }}" class="link_icon inline h-4 rounded">
        <a href="{{ route('link.edit', $model) }}" class="{{ $linkClasses }}">
            {{ urlDisplay($destination, $limit) }}
        </a>
        <a href="{{ $destination }}" target="_blank" title="{{ $destination }}" rel="noopener noreferrer"
            class="text-slate-600 hover:text-blue-600 dark:text-emerald-700 dark:hover:text-emerald-400"
        >
            @svg('icon-link-open-in-new')
        </a>
    </div>
</div>

<div>
    @if (
        Route::currentRouteName() == 'dboard.allurl'
        || Route::currentRouteName() == 'dboard.links.restricted'
        || Route::currentRouteName() == 'dboard.links.user.restricted'
    )
    <span class="px-1 rounded-sm bg-blue-50 hover:bg-blue-100 dark:bg-blue-500/10 dark:hover:bg-blue-500/20 text-[11px] text-blue-700 hover:text-blue-800 dark:text-blue-300 dark:hover:text-blue-200">
        @svg('icon-person')
        <a href="{{ route('dboard.allurl.u-user', $model->author) }}">
            {{ $model->author->name }}
        </a>
    </span>
    @endif

    @if ($model->isProtected())
    <a href="{{ route('dboard.links.user.restricted', $model->author) }}" title="Password protected"
        class="ml-1 first:ml-0 px-2 rounded-sm bg-amber-100 hover:bg-amber-200 dark:bg-amber-500/10 dark:hover:bg-amber-500/30 text-[11px] text-amber-700 hover:text-amber-900 dark:text-amber-400 dark:hover:text-amber-300">
        @svg('icon-key')
    </a>
    @endif

    @if ($model->isExpired())
    <a href="{{ route('dboard.links.user.restricted', $model->author) }}" title="Expired"
        class="ml-1 first:ml-0 px-2 rounded-sm bg-pink-100 hover:bg-pink-200 dark:bg-pink-500/10 dark:hover:bg-pink-500/30 text-[11px] text-pink-700 hover:text-pink-900 dark:text-pink-400 dark:hover:text-pink-300"
    >
        @svg('icon-link-expired')
    </a>
    @endif
</div>
