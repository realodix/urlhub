<div class="mb-2">
    <a href="{{ $model->short_url }}" title="{{ $model->keyword }}" target="_blank"
        class="p-1 rounded font-medium text-sky-700 dark:text-emerald-500"
    >
        {{ mb_strimwidth($model->keyword, 0, 15, '...') }}
    </a>
</div>
