<!-- Create appointment modal -->
<div class="modal fade" id="createAppointmentModal" tabindex="-1" aria-labelledby="createAppointmentLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="createAppointmentLabel">إضافة / حجز موعد جديد</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('appointments.store') }}" method="post">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label>اختيار مريض مسجل <small class="text-muted">(اختياري - يملأ البيانات تلقائياً)</small></label>
                        <select class="form-control js-patient-autofill" data-prefix="create">
                            <option value="">-- إدخال بيانات المريض يدوياً --</option>
                            @foreach($patients as $patient)
                                <option
                                    value="{{ $patient->id }}"
                                    data-name="{{ $patient->name }}"
                                    data-email="{{ $patient->email }}"
                                    data-phone="{{ $patient->Phone }}">
                                    {{ $patient->name }} ({{ $patient->Phone }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label>اسم المريض</label>
                            <input type="text" id="create-appointment-name" name="name" value="{{ old('name') }}" class="form-control" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label>البريد الإلكتروني</label>
                            <input type="email" id="create-appointment-email" name="email" value="{{ old('email') }}" class="form-control" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label>رقم الهاتف</label>
                            <input type="text" id="create-appointment-phone" name="phone" value="{{ old('phone') }}" class="form-control" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>المحافظة</label>
                            <select
                                name="governorate"
                                class="form-control js-governorate-hospital-source"
                                data-hospital-target="#create-appointment-hospital"
                                data-section-target="#create-appointment-section"
                                data-doctor-target="#create-appointment-doctor">
                                <option value="">-- كل المحافظات --</option>
                                @foreach($governorates as $gov)
                                    <option value="{{ $gov }}">{{ $gov }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>المستشفى</label>
                            <select
                                name="hospital_id"
                                id="create-appointment-hospital"
                                class="form-control js-hospital-section-source"
                                data-section-target="#create-appointment-section"
                                data-doctor-target="#create-appointment-doctor">
                                <option value="">-- اختر المستشفى --</option>
                                @foreach($hospitals as $hospital)
                                    <option value="{{ $hospital->id }}">{{ $hospital->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>القسم</label>
                            <select
                                name="section_id"
                                id="create-appointment-section"
                                class="form-control js-section-doctor-source"
                                data-target="#create-appointment-doctor"
                                data-hospital-source="#create-appointment-hospital"
                                required>
                                <option value="">-- اختر القسم --</option>
                                @foreach($sections as $section)
                                    <option value="{{ $section->id }}">{{ $section->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>الطبيب</label>
                            <select name="doctor_id" id="create-appointment-doctor" class="form-control" required>
                                <option value="">-- اختر القسم أولاً --</option>
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <label>التاريخ</label>
                            <input type="date" name="appointment_patient" value="{{ old('appointment_patient', date('Y-m-d')) }}" class="form-control" required>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label>الميعاد</label>
                            <select name="appointment_time" class="form-control">
                                <option value="">-- اختر الميعاد --</option>
                                @foreach($timeSlots as $slotValue => $slotLabel)
                                    <option value="{{ $slotValue }}">{{ $slotLabel }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label>الحالة</label>
                            <select name="type" class="form-control" required>
                                <option value="غير مؤكد">غير مؤكد</option>
                                <option value="مؤكد">مؤكد</option>
                                <option value="منتهي">منتهي</option>
                            </select>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label>موعد التأكيد</label>
                            <input type="datetime-local" name="appointment" class="form-control">
                        </div>
                    </div>

                    <div class="form-group mb-0">
                        <label>ملاحظات</label>
                        <textarea name="notes" rows="3" class="form-control" placeholder="ملاحظات إضافية حول الموعد">{{ old('notes') }}</textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">{{ trans('insurance.close') }}</button>
                    <button type="submit" class="btn btn-primary">حفظ الموعد</button>
                </div>
            </form>
        </div>
    </div>
</div>
