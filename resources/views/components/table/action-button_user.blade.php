<div>
    <a role="button" href="{{ $cp_link }}" title="Change Password"
        class="btn-tbl-act"
    >
        @svg('icon-key')
    </a>
    @if (auth()->user()->id !== $model->id )
        <a role="button" href="{{ $delete_link }}" title="Delete"
            class="btn-tbl-act-del"
        >
            @svg('icon-trash')
        </a>
    @endif
</div>
