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
            class="text-slate-600 hover:text-emerald-700 dark:text-dark-400 dark:hover:text-emerald-400"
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
    <span class="px-1 rounded-sm bg-neutral-100 dark:bg-dark-800 text-[11px] text-neutral-800 dark:text-indigo-300">
        @svg('icon-person')
        <a href="{{ route('dboard.allurl.u-user', $model->author) }}">
            {{ $model->author->name }}
        </a>
    </span>
    @endif

    @if ($model->isProtected())
    <a href="{{ route('dboard.links.user.restricted', $model->author) }}" title="Password protected"
        class="ml-1 first:ml-0 px-1 rounded-sm bg-neutral-100 dark:bg-dark-800 text-[11px] text-neutral-800 dark:text-emerald-300">
        @svg('icon-key')
    </a>
    @endif

    @if ($model->isExpired())
    <a href="{{ route('dboard.links.user.restricted', $model->author) }}" title="Expired"
        class="ml-1 first:ml-0 px-1 rounded-sm bg-neutral-100 dark:bg-dark-800 text-[11px] text-neutral-800 dark:text-red-300"
    >
        @svg('icon-link-expired')
    </a>
    @endif
</div>
