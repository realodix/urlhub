<div>
    <a role="button" href="{{ $detail_link }}" target="_blank" title="Details"
        class="btn-tbl-act"
    >
        @svg('icon-item-detail')
    </a>

    <form method="post" action="{{ $delete_link }}"
        onsubmit="return confirm('Are you sure you want to delete this link?');"
        class="inline"
    >
        @csrf @method('DELETE')
        <button type="submit" title="Delete" class="btn-tbl-act-del">
            @svg('icon-trash')
        </button>
    </form>
</div>
