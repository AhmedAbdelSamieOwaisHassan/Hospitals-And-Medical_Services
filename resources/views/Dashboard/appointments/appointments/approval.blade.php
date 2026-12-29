<!-- Approve appointment modal -->
<div class="modal fade" id="approval{{ $appointment->id }}" tabindex="-1" aria-labelledby="approvalLabel{{ $appointment->id }}" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="approvalLabel{{ $appointment->id }}">تأكيد موعد المريض</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{ route('appointments.approval', $appointment->id) }}" method="post">
                    @method('PUT')
                    @csrf
                    <input type="hidden" name="id" value="{{ $appointment->id }}">
                    <p class="mg-b-10 font-weight-semibold">{{ $appointment->name }}</p>
                    <div class="alert alert-light border small text-right mb-3">
                        <div><strong>المحافظة:</strong> {{ $appointment->governorate ?: 'غير محدد' }} | <strong>المستشفى:</strong> {{ $appointment->hospital?->name ?? 'غير محدد' }}</div>
                        <div><strong>القسم:</strong> {{ $appointment->section?->name ?? 'غير محدد' }} | <strong>الطبيب:</strong> {{ $appointment->doctor?->name ?? 'غير محدد' }}</div>
                        <div><strong>التاريخ المطلوب:</strong> {{ $appointment->appointment_patient ?: 'غير محدد' }} | <strong>الميعاد:</strong> {{ $appointment->formatted_time }}</div>
                    </div>
                    @php
                        $defaultApprovalValue = $appointment->appointment
                            ? \Carbon\Carbon::parse($appointment->appointment)->format('Y-m-d H:i')
                            : (($appointment->appointment_patient ?: date('Y-m-d')) . ' ' . ($appointment->appointment_time ?: date('H:i')));
                    @endphp
                    <div class="form-group">
                        <label for="approval-datetime-{{ $appointment->id }}">تاريخ ووقت الموعد المؤكد</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <div class="input-group-text">
                                    <i class="typcn typcn-calendar-outline tx-24 lh--9 op-6"></i>
                                </div>
                            </div>
                            <input
                                class="form-control js-appointment-datetimepicker"
                                name="appointment"
                                id="approval-datetime-{{ $appointment->id }}"
                                type="text"
                                value="{{ $defaultApprovalValue }}"
                                required>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">{{ trans('insurance.close') }}</button>
                        <button type="submit" class="btn btn-success">{{ trans('insurance.save') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
