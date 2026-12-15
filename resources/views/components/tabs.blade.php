@props([
    'tabs' => [],
    'tabsClass' => '',
    'activeTabClass' => '',
    'inactiveTabClass' => '',
    'contentClass' => '',
])

<div x-data="{ activeTab: '{{ $defaultTab ?? array_key_first($tabs) }}' }">
    <div class="flex ml-2 -mb-px space-x-2">
        @foreach ($tabs as $key => $label)
            <button
                x-on:click="activeTab = '{{ $key }}'"
                x-bind:class="{
                    'bg-white dark:bg-dark-800 text-neutral-800 dark:text-emerald-500 border-x border-t border-neutral-300 dark:border-dark-800 {{$activeTabClass}}': activeTab === '{{ $key }}',
                    'text-dark-500 dark:hover:text-emerald-700 {{ $inactiveTabClass }}': activeTab !== '{{ $key }}'
                }"
                class="px-4 py-2 rounded-t-lg font-medium focus:outline-none cursor-pointer {{ $tabsClass }}"
            >
                {{ $label }}
            </button>
        @endforeach
    </div>
    <div class="bg-white dark:bg-dark-900 border border-neutral-300 dark:border-dark-800 rounded-lg shadow-xs {{ $contentClass }}">
        <div class="">
            @foreach ($tabs as $key => $label)
            <div x-show="activeTab === '{{ $key }}'">
                {{-- Use the variable whose name matches the slot key --}}
                {{ ${$key} }}
            </div>
            @endforeach
        </div>
    </div>
</div>
