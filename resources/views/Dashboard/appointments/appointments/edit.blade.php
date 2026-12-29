<!-- Edit appointment modal -->
<div class="modal fade" id="editAppointment{{ $appointment->id }}" tabindex="-1" aria-labelledby="editAppointmentLabel{{ $appointment->id }}" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editAppointmentLabel{{ $appointment->id }}">تعديل بيانات الموعد: {{ $appointment->name }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('appointments.update', $appointment->id) }}" method="post">
                @method('PUT')
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label>اسم المريض</label>
                            <input type="text" name="name" value="{{ $appointment->name }}" class="form-control" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label>البريد الإلكتروني</label>
                            <input type="email" name="email" value="{{ $appointment->email }}" class="form-control" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label>رقم الهاتف</label>
                            <input type="text" name="phone" value="{{ $appointment->phone }}" class="form-control" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>المحافظة</label>
                            <select
                                name="governorate"
                                class="form-control js-governorate-hospital-source"
                                data-hospital-target="#edit-appointment-hospital-{{ $appointment->id }}"
                                data-section-target="#edit-appointment-section-{{ $appointment->id }}"
                                data-doctor-target="#edit-appointment-doctor-{{ $appointment->id }}">
                                <option value="">-- كل المحافظات --</option>
                                @foreach($governorates as $gov)
                                    <option value="{{ $gov }}" {{ $appointment->governorate === $gov ? 'selected' : '' }}>{{ $gov }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>المستشفى</label>
                            <select
                                name="hospital_id"
                                id="edit-appointment-hospital-{{ $appointment->id }}"
                                class="form-control js-hospital-section-source"
                                data-section-target="#edit-appointment-section-{{ $appointment->id }}"
                                data-doctor-target="#edit-appointment-doctor-{{ $appointment->id }}">
                                <option value="">-- اختر المستشفى --</option>
                                @foreach($hospitals as $hospitalOption)
                                    <option value="{{ $hospitalOption->id }}" {{ $appointment->hospital_id == $hospitalOption->id ? 'selected' : '' }}>{{ $hospitalOption->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>القسم</label>
                            <select
                                name="section_id"
                                id="edit-appointment-section-{{ $appointment->id }}"
                                class="form-control js-section-doctor-source"
                                data-target="#edit-appointment-doctor-{{ $appointment->id }}"
                                data-hospital-source="#edit-appointment-hospital-{{ $appointment->id }}"
                                required>
                                <option value="">-- اختر القسم --</option>
                                @foreach($sections as $section)
                                    <option value="{{ $section->id }}" {{ $appointment->section_id == $section->id ? 'selected' : '' }}>{{ $section->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>الطبيب</label>
                            @php
                                $currentSection = $sections->firstWhere('id', $appointment->section_id);
                                $sectionDoctors = $currentSection ? $currentSection->doctors->where('status', 1) : collect();
                            @endphp
                            <select name="doctor_id" id="edit-appointment-doctor-{{ $appointment->id }}" class="form-control" required>
                                <option value="">-- اختر الطبيب --</option>
                                @foreach($sectionDoctors as $doctorOption)
                                    <option value="{{ $doctorOption->id }}" {{ $appointment->doctor_id == $doctorOption->id ? 'selected' : '' }}>{{ $doctorOption->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <label>التاريخ</label>
                            <input type="date" name="appointment_patient" value="{{ $appointment->appointment_patient }}" class="form-control" required>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label>الميعاد</label>
                            <select name="appointment_time" class="form-control">
                                <option value="">-- اختر الميعاد --</option>
                                @foreach($timeSlots as $slotValue => $slotLabel)
                                    <option value="{{ $slotValue }}" {{ $appointment->appointment_time === $slotValue ? 'selected' : '' }}>{{ $slotLabel }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label>الحالة</label>
                            <select name="type" class="form-control" required>
                                <option value="غير مؤكد" {{ $appointment->type === 'غير مؤكد' ? 'selected' : '' }}>غير مؤكد</option>
                                <option value="مؤكد" {{ $appointment->type === 'مؤكد' ? 'selected' : '' }}>مؤكد</option>
                                <option value="منتهي" {{ $appointment->type === 'منتهي' ? 'selected' : '' }}>منتهي</option>
                            </select>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label>موعد الزيارة المؤكد</label>
                            <input type="datetime-local" name="appointment" value="{{ $appointment->appointment ? \Carbon\Carbon::parse($appointment->appointment)->format('Y-m-d\TH:i') : '' }}" class="form-control">
                        </div>
                    </div>

                    <div class="form-group mb-0">
                        <label>ملاحظات</label>
                        <textarea name="notes" rows="3" class="form-control">{{ $appointment->notes }}</textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">{{ trans('insurance.close') }}</button>
                    <button type="submit" class="btn btn-success">حفظ التعديلات</button>
                </div>
            </form>
        </div>
    </div>
</div>
