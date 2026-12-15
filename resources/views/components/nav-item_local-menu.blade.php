@php
    $expRouteName = request()->route()->getName() === $attributes->get('route-name');
@endphp

<a href="{{ route($attributes->get('route-name'), $attributes->get('route-params')) }}"
    class="mr-8 py-3 border-b-2 border-transparent
        {{ ($expRouteName) ?
        'font-semibold text-blue-700 dark:text-emerald-400 border-blue-700! dark:border-emerald-500!' :
        'text-slate-600 dark:text-dark-400 hover:text-blue-800 dark:hover:text-emerald-600 hover:border-blue-700 dark:hover:border-emerald-600 duration-300' }}"
>
    @svg($attributes->get('icon'), 'mr-1')
    {{ $slot }}
</a>
