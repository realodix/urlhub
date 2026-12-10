<div>
    @php
        $linkClasses = 'text-slate-700 dark:text-dark-400';
        if ($model->isExpired()) {
            $linkClasses .= ' line-through text-red-500! dark:text-red-400!';
        }
    @endphp

    <div class="flex items-center gap-1">
        <img src="{{ \App\Helpers\Helper::faviconUrl($model->destination) }}" class="link_icon inline h-4 rounded">
        <a href="{{ route('link.edit', $model) }}" class="{{ $linkClasses }}">
            {{ urlDisplay($destination, $limit) }}
        </a>
        <a href="{{ $destination }}" target="_blank" title="{{ $destination }}" rel="noopener noreferrer"
            class="dark:text-dark-400 text-slate-600 hover:text-emerald-700 dark:hover:text-emerald-400"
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
    <span class="px-1 rounded-sm bg-indigo-50 dark:bg-indigo-500/10 text-[11px] text-indigo-700 dark:text-indigo-300">
        @svg('icon-person')
        <a href="{{ route('dboard.allurl.u-user', $model->author) }}">
            {{ $model->author->name }}
        </a>
    </span>
    @endif

    @if ($model->isProtected())
    <a href="{{ route('dboard.links.user.restricted', $model->author) }}" title="Password protected"
        class="ml-1 first:ml-0 px-1 rounded-sm bg-sky-50 dark:bg-sky-500/10 text-[11px] text-sky-700 dark:text-sky-400">
        @svg('icon-key')
    </a>
    @endif

    @if ($model->isExpired())
    <a href="{{ route('dboard.links.user.restricted', $model->author) }}" title="Expired"
        class="ml-1 first:ml-0 px-1 rounded-sm bg-pink-50 dark:bg-pink-500/10 text-[11px] text-pink-700 dark:text-pink-400"
    >
        @svg('icon-link-expired')
    </a>
    @endif
</div>
