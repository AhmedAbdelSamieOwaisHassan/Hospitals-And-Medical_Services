@extends('Dashboard.layouts.master')
@section('title')
    مواعيدي
@stop
@section('css')
    <link href="{{URL::asset('Dashboard/plugins/notify/css/notifIt.css')}}" rel="stylesheet"/>
    <style>
        #bookPatientAppointment .modal-dialog {
            max-height: calc(100vh - 3.5rem);
        }

        #bookPatientAppointment .modal-content {
            display: flex;
            flex-direction: column;
            max-height: calc(100vh - 3.5rem);
        }

        #bookPatientAppointment .modal-body {
            min-height: 0;
            overflow-y: auto;
        }

        #bookPatientAppointment .booking-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 1rem;
            margin: 0;
        }

        #bookPatientAppointment .booking-grid > .booking-field {
            width: auto;
            max-width: none;
            margin: 0;
            padding: 0;
        }

        #bookPatientAppointment .booking-grid > .booking-field-wide {
            grid-column: 1 / -1;
        }

        #bookPatientAppointment .modal-header,
        #bookPatientAppointment .modal-footer {
            flex-shrink: 0;
        }

        #bookPatientAppointment .booking-control {
            box-sizing: border-box;
            height: 42px;
            min-height: 42px;
        }

        #bookPatientAppointment .booking-modal-actions {
            gap: 0.75rem;
        }

        #bookPatientAppointment .booking-modal-actions .btn {
            min-height: 42px;
            padding: 0.5rem 1.25rem;
        }

        .cancel-appointment-modal .modal-dialog {
            width: min(26rem, calc(100vw - 1rem));
            margin: 0.5rem auto;
        }

        .cancel-appointment-modal .modal-content {
            align-items: center;
            padding: 1.5rem;
            border: 0;
            border-radius: 1.25rem;
            background: #fff;
            box-shadow: 0 1.5rem 4rem rgba(15, 23, 42, 0.2);
            direction: rtl;
            text-align: center;
        }

        .cancel-appointment-warning-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 3.5rem;
            height: 3.5rem;
            margin-bottom: 1rem;
            border-radius: 50%;
            background: #ffedd5;
            color: #c2410c;
            font-size: 1.5rem;
        }

        .cancel-appointment-title {
            margin: 0 0 0.5rem;
            color: #111827;
            font-size: 1.3rem;
            font-weight: 700;
        }

        .cancel-appointment-question {
            margin: 0;
            color: #4b5563;
            font-weight: 400;
        }

        .cancel-appointment-modal form {
            width: 100%;
        }

        .cancel-appointment-actions {
            display: flex;
            width: 100%;
            gap: 0.75rem;
            margin-top: 1.5rem;
        }

        .cancel-appointment-actions .btn {
            display: inline-flex;
            flex: 1 1 0;
            align-items: center;
            justify-content: center;
            min-height: 46px;
            padding: 0.65rem 0.5rem;
            border-radius: 0.65rem;
            font-size: 0.9rem;
            font-weight: 600;
            white-space: nowrap;
        }

        .cancel-appointment-actions .btn-danger {
            box-shadow: 0 4px 10px rgba(220, 53, 69, 0.2);
        }

        @media (max-width: 767.98px) {
            #bookPatientAppointment .modal-dialog {
                margin: 0.5rem;
                max-height: calc(100vh - 1rem);
            }

            #bookPatientAppointment .modal-content {
                max-height: calc(100vh - 1rem);
            }

            #bookPatientAppointment .booking-grid {
                grid-template-columns: minmax(0, 1fr);
            }

            #bookPatientAppointment .booking-grid > .booking-field-wide {
                grid-column: auto;
            }
        }

        @media (max-width: 380px) {
            .cancel-appointment-modal .modal-content {
                padding: 1rem;
            }

            .cancel-appointment-actions {
                gap: 0.5rem;
            }

            .cancel-appointment-actions .btn {
                padding: 0.6rem 0.35rem;
                font-size: 0.82rem;
            }
        }
    </style>
@endsection
@section('page-header')
    <!-- breadcrumb -->
    <div class="breadcrumb-header justify-content-between">
        <div class="my-auto">
            <div class="d-flex">
                <h4 class="my-auto mb-0 content-title">خدمات المريض</h4><span class="mt-1 mb-0 mr-2 text-muted tx-13">/ المواعيد</span>
            </div>
        </div>
    </div>
    <!-- breadcrumb -->
@endsection
@section('content')
@include('Dashboard.messages_alert')
    <div class="row row-sm">
        <div class="col-xl-12">
            <div class="card">
                <div class="pb-0 card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 card-title">قائمة مواعيدي</h5>
                        <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#bookPatientAppointment">
                            <i class="ml-1 fas fa-plus"></i> حجز موعد جديد
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table style="text-align: center" class="table text-md-nowrap" id="example1">
                            <thead>
                            <tr>
                                <th>#</th>
                                <th>المحافظة</th>
                                <th>المستشفى</th>
                                <th>القسم</th>
                                <th>الطبيب</th>
                                <th>التاريخ</th>
                                <th>الميعاد</th>
                                <th>موعد الزيارة المؤكد</th>
                                <th>الحالة</th>
                                <th>ملاحظات</th>
                                <th>العمليات</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($appointments as $appointment)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $appointment->governorate ?: 'غير محدد' }}</td>
                                    <td>{{ $appointment->hospital?->name ?? 'غير محدد' }}</td>
                                    <td>{{ $appointment->section?->name ?? 'غير محدد' }}</td>
                                    <td>{{ $appointment->doctor?->name ?? 'غير محدد' }}</td>
                                    <td>{{ $appointment->appointment_patient ?: 'غير محدد' }}</td>
                                    <td>{{ $appointment->formatted_time }}</td>
                                    <td>{{ $appointment->appointment ? \Carbon\Carbon::parse($appointment->appointment)->format('Y-m-d h:i A') : 'بانتظار التأكيد' }}</td>
                                    <td>
                                        <span class="badge {{ $appointment->type === 'مؤكد' ? 'badge-success' : ($appointment->type === 'منتهي' ? 'badge-secondary' : 'badge-warning') }}">
                                            {{ $appointment->type }}
                                        </span>
                                    </td>
                                    <td>{{ $appointment->notes ?: 'لا توجد ملاحظات' }}</td>
                                    <td>
                                        @if($appointment->type === 'غير مؤكد')
                                            <button type="button" class="btn btn-sm btn-info" data-toggle="modal" data-target="#editPatientAppointment{{ $appointment->id }}" title="تعديل">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button type="button" class="btn btn-sm btn-danger" data-toggle="modal" data-target="#cancelPatientAppointment{{ $appointment->id }}" title="إلغاء الحجز">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        @else
                                            <span class="text-muted tx-12">مقفل</span>
                                        @endif
                                    </td>
                                </tr>

                                @if($appointment->type === 'غير مؤكد')
                                    <!-- Edit Patient Appointment Modal -->
                                    <div class="modal fade" id="editPatientAppointment{{ $appointment->id }}" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-lg">
                                            <div class="text-right modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">تعديل طلب الموعد</h5>
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <form action="{{ route('patient.appointments.update', $appointment->id) }}" method="post">
                                                    @method('PUT')
                                                    @csrf
                                                    <div class="modal-body">
                                                        <div class="row">
                                                            <div class="col-md-6 form-group">
                                                                <label>المحافظة</label>
                                                                <select
                                                                    name="governorate"
                                                                    class="form-control js-governorate-hospital-source"
                                                                    data-hospital-target="#patient-edit-hospital-{{ $appointment->id }}"
                                                                    data-section-target="#patient-edit-section-{{ $appointment->id }}"
                                                                    data-doctor-target="#patient-edit-doctor-{{ $appointment->id }}">
                                                                    <option value="">-- كل المحافظات --</option>
                                                                    @foreach($governorates as $gov)
                                                                        <option value="{{ $gov }}" {{ $appointment->governorate === $gov ? 'selected' : '' }}>{{ $gov }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                            <div class="col-md-6 form-group">
                                                                <label>المستشفى</label>
                                                                <select
                                                                    name="hospital_id"
                                                                    id="patient-edit-hospital-{{ $appointment->id }}"
                                                                    class="form-control js-hospital-section-source"
                                                                    data-section-target="#patient-edit-section-{{ $appointment->id }}"
                                                                    data-doctor-target="#patient-edit-doctor-{{ $appointment->id }}">
                                                                    <option value="">-- اختر المستشفى --</option>
                                                                    @foreach($hospitals as $hospitalOption)
                                                                        <option value="{{ $hospitalOption->id }}" {{ $appointment->hospital_id == $hospitalOption->id ? 'selected' : '' }}>{{ $hospitalOption->name }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-md-6 form-group">
                                                                <label>القسم</label>
                                                                <select
                                                                    name="section_id"
                                                                    id="patient-edit-section-{{ $appointment->id }}"
                                                                    class="form-control js-section-doctor-source"
                                                                    data-target="#patient-edit-doctor-{{ $appointment->id }}"
                                                                    data-hospital-source="#patient-edit-hospital-{{ $appointment->id }}"
                                                                    required>
                                                                    @foreach($sections as $section)
                                                                        <option value="{{ $section->id }}" {{ $appointment->section_id == $section->id ? 'selected' : '' }}>{{ $section->name }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                            <div class="col-md-6 form-group">
                                                                <label>الطبيب</label>
                                                                @php
                                                                    $currentSection = $sections->firstWhere('id', $appointment->section_id);
                                                                    $sectionDoctors = $currentSection ? $currentSection->doctors->where('status', 1) : collect();
                                                                @endphp
                                                                <select name="doctor_id" id="patient-edit-doctor-{{ $appointment->id }}" class="form-control" required>
                                                                    @foreach($sectionDoctors as $doctorOption)
                                                                        <option value="{{ $doctorOption->id }}" {{ $appointment->doctor_id == $doctorOption->id ? 'selected' : '' }}>{{ $doctorOption->name }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-md-6 form-group">
                                                                <label>التاريخ</label>
                                                                <input type="date" name="appointment_patient" value="{{ $appointment->appointment_patient }}" class="form-control" required>
                                                            </div>
                                                            <div class="col-md-6 form-group">
                                                                <label>الميعاد</label>
                                                                <select name="appointment_time" class="form-control">
                                                                    <option value="">-- اختر الميعاد --</option>
                                                                    @foreach($timeSlots as $slotValue => $slotLabel)
                                                                        <option value="{{ $slotValue }}" {{ $appointment->appointment_time === $slotValue ? 'selected' : '' }}>{{ $slotLabel }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="mb-0 form-group">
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

                                    <!-- Cancel Patient Appointment Modal -->
                                    <div class="modal fade cancel-appointment-modal" id="cancelPatientAppointment{{ $appointment->id }}" tabindex="-1" role="dialog" aria-labelledby="cancelPatientAppointmentTitle{{ $appointment->id }}" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">
                                                <span class="cancel-appointment-warning-icon" aria-hidden="true">
                                                    <i class="fas fa-exclamation-triangle"></i>
                                                </span>
                                                <h5 class="cancel-appointment-title" id="cancelPatientAppointmentTitle{{ $appointment->id }}">إلغاء حجز الموعد</h5>
                                                <p class="cancel-appointment-question">هل أنت متأكد من إلغاء وحذف هذا الموعد؟</p>
                                                <form action="{{ route('patient.appointments.destroy', $appointment->id) }}" method="post">
                                                    @method('DELETE')
                                                    @csrf
                                                    <div class="cancel-appointment-actions">
                                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">تراجع</button>
                                                        <button type="submit" class="btn btn-danger">نعم، إلغاء الموعد</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            @empty
                                <tr>
                                    <td colspan="11" class="text-muted">لا توجد مواعيد مسجلة لك حتى الآن.</td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Book New Appointment Modal -->
    <div class="modal fade" id="bookPatientAppointment" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">حجز موعد جديد</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <livewire:appointments.create :show-manage-tab="false" />
                </div>
                <div class="modal-footer booking-modal-actions">
                    <button type="submit" form="patient-appointment-booking-form" class="btn btn-primary booking-action-button">
                        تأكيد الحجز
                    </button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">إغلاق</button>
                </div>
            </div>
        </div>
    </div>

    </div>
    </div>
@endsection
@section('js')
    <script src="{{URL::asset('Dashboard/plugins/notify/js/notifIt.js')}}"></script>
    <script src="{{URL::asset('Dashboard/plugins/notify/js/notifit-custom.js')}}"></script>
    @include('Dashboard.partials.section_doctors_script')
@endsection
