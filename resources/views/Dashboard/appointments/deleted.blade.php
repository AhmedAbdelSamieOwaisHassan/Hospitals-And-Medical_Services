<!-- Delete appointment -->
<div class="modal fade" id="deleted{{ $appointment->id }}" tabindex="-1"
    aria-labelledby="deleteAppointmentLabel{{ $appointment->id }}" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteAppointmentLabel{{ $appointment->id }}">تأكيد حذف الموعد</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{ route('appointments.destroy', $appointment->id) }}" method="post">
                    @method('DELETE')
                    @csrf
                    <div class="row">
                        <div class="col">
                            <p class="h5 text-danger">هل أنت متأكد من حذف موعد {{ $appointment->name }}؟</p>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary"
                            data-dismiss="modal">{{ trans('insurance.close') }}</button>
                        <button type="submit" class="btn btn-danger">حذف الموعد</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
