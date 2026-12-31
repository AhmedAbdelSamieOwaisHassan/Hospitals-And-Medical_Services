
<!-- Delete Section Modal -->
<div class="modal fade"
     id="delete{{ $section->id }}"
     tabindex="-1"
     role="dialog"
     aria-labelledby="deleteSectionModalLabel{{ $section->id }}"
     aria-hidden="true">

    <div class="modal-dialog" role="document">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title"
                    id="deleteSectionModalLabel{{ $section->id }}">
                    {{ trans('Dashboard/sections_trans.delete_sections') }}
                </h5>

                <button type="button"
                        class="close"
                        data-dismiss="modal"
                        aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form action="{{ route('Sections.destroy', $section->id) }}"
                  method="POST">

                @csrf
                @method('DELETE')

                <div class="modal-body">

                    <h5>
                        {{ trans('Dashboard/sections_trans.Warning') }}
                    </h5>

                    <p>
                        هل أنت متأكد من حذف القسم:
                        <strong>{{ $section->name }}</strong>؟
                    </p>

                    @if ($section->doctors_count > 0)
                        <div class="alert alert-warning">
                            هذا القسم مرتبط بأطباء، ولن يتم حذفه قبل مراجعة ارتباطاتهم.
                        </div>
                    @endif

                </div>

                <div class="modal-footer">

                    <button type="button"
                            class="btn btn-secondary"
                            data-dismiss="modal">
                        {{ trans('Dashboard/sections_trans.Close') }}
                    </button>

                    <button type="submit"
                            class="btn btn-danger">
                        {{ trans('Dashboard/sections_trans.submit') }}
                    </button>

                </div>

            </form>

        </div>
    </div>
</div>
