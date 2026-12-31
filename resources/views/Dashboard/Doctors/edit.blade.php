
@extends('Dashboard.layouts.master')

@section('css')
    <link rel="stylesheet" href="{{ URL::asset('Dashboard/plugins/sumoselect/sumoselect-rtl.css') }}">
    <link href="{{ URL::asset('Dashboard/plugins/notify/css/notifIt.css') }}" rel="stylesheet"/>
    <link href="{{ URL::asset('Dashboard/plugins/select2/css/select2.min.css') }}" rel="stylesheet">
    <link href="{{ URL::asset('Dashboard/plugins/amazeui-datetimepicker/css/amazeui.datetimepicker.css') }}" rel="stylesheet">
    <link href="{{ URL::asset('Dashboard/plugins/jquery-simple-datetimepicker/jquery.simple-dtpicker.css') }}" rel="stylesheet">
    <link href="{{ URL::asset('Dashboard/plugins/pickerjs/picker.min.css') }}" rel="stylesheet">
    <link href="{{ URL::asset('Dashboard/plugins/spectrum-colorpicker/spectrum.css') }}" rel="stylesheet">
@endsection

@section('title')
    {{ trans('doctors.add_doctor') }}
@endsection

@section('page-header')
    <div class="breadcrumb-header justify-content-between">
        <div class="my-auto">
            <div class="d-flex">
                <h4 class="my-auto mb-0 content-title">
                    {{ trans('main-sidebar_trans.doctors') }}
                </h4>
                <span class="mt-1 mb-0 mr-2 text-muted tx-13">
                    / تعديل بيانات الطبيب
                </span>
            </div>
        </div>
    </div>
@endsection

@section('content')

    @include('Dashboard.messages_alert')

    <div class="row">
        <div class="col-lg-12 col-md-12">
            <div class="card">
                <div class="card-body">

                    <form action="{{ route('Doctors.update', $doctor->id) }}"
                          method="post"
                          autocomplete="off"
                          enctype="multipart/form-data">

                        {{ method_field('patch') }}
                        {{ csrf_field() }}

                        <div class="bg-gray-200 pd-30 pd-sm-40">

                            {{-- صورة الطبيب الحالية --}}
                            <div>
                                @php
                                    $doctorImageFilename = $doctor->image
                                        ? basename($doctor->image->filename)
                                        : null;

                                    $doctorImagePath = $doctorImageFilename
                                        ? public_path('Dashboard/img/doctors/' . $doctorImageFilename)
                                        : null;
                                @endphp

                                @if($doctorImagePath && is_file($doctorImagePath))
                                    <img
                                        style="border-radius:20%"
                                        src="{{ asset('Dashboard/img/doctors/' . rawurlencode($doctorImageFilename)) }}"
                                        height="150px"
                                        width="150px"
                                        alt="{{ $doctor->name }}">
                                @else
                                    <img
                                        style="border-radius:50%"
                                        src="{{ URL::asset('Dashboard/img/doctor_default.png') }}"
                                        height="50px"
                                        width="50px"
                                        alt="{{ $doctor->name }}">
                                @endif
                            </div>

                            <br><br>

                            {{-- اسم الطبيب --}}
                            <div class="row row-xs align-items-center mg-b-20">
                                <div class="col-md-1">
                                    <label>{{ trans('doctors.name') }}</label>
                                </div>

                                <div class="col-md-11 mg-t-5 mg-md-t-0">
                                    <input
                                        class="form-control"
                                        name="name"
                                        value="{{ old('name', $doctor->name) }}"
                                        type="text"
                                        required>
                                </div>
                            </div>

                            {{-- نبذة الطبيب بالعربية --}}
                            <div class="row row-xs align-items-center mg-b-20">
                                <div class="col-md-1">
                                    <label for="bio_ar">نبذة الطبيب (العربية)</label>
                                </div>

                                <div class="col-md-11 mg-t-5 mg-md-t-0">
                                    <textarea
                                        class="form-control"
                                        id="bio_ar"
                                        name="bio_ar"
                                        rows="3">{{ old('bio_ar', $doctor->translate('ar')?->bio ?? '') }}</textarea>
                                </div>
                            </div>

                            {{-- نبذة الطبيب بالإنجليزية --}}
                            <div class="row row-xs align-items-center mg-b-20">
                                <div class="col-md-1">
                                    <label for="bio_en">Doctor bio (English)</label>
                                </div>

                                <div class="col-md-11 mg-t-5 mg-md-t-0">
                                    <textarea
                                        class="form-control"
                                        id="bio_en"
                                        name="bio_en"
                                        rows="3">{{ old('bio_en', $doctor->translate('en')?->bio ?? '') }}</textarea>
                                </div>
                            </div>

                            {{-- مواعيد العمل بالعربية --}}
                            <div class="row row-xs align-items-center mg-b-20">
                                <div class="col-md-1">
                                    <label for="availability_ar">مواعيد العمل (العربية)</label>
                                </div>

                                <div class="col-md-11 mg-t-5 mg-md-t-0">
                                    <textarea
                                        class="form-control"
                                        id="availability_ar"
                                        name="availability_ar"
                                        rows="2">{{ old('availability_ar', $doctor->translate('ar')?->availability ?? '') }}</textarea>
                                </div>
                            </div>

                            {{-- مواعيد العمل بالإنجليزية --}}
                            <div class="row row-xs align-items-center mg-b-20">
                                <div class="col-md-1">
                                    <label for="availability_en">Working hours (English)</label>
                                </div>

                                <div class="col-md-11 mg-t-5 mg-md-t-0">
                                    <textarea
                                        class="form-control"
                                        id="availability_en"
                                        name="availability_en"
                                        rows="2">{{ old('availability_en', $doctor->translate('en')?->availability ?? '') }}</textarea>
                                </div>
                            </div>

                            {{-- البريد الإلكتروني --}}
                            <div class="row row-xs align-items-center mg-b-20">
                                <div class="col-md-1">
                                    <label>{{ trans('doctors.email') }}</label>
                                </div>

                                <div class="col-md-11 mg-t-5 mg-md-t-0">
                                    <input
                                        class="form-control"
                                        value="{{ old('email', $doctor->email) }}"
                                        name="email"
                                        type="email"
                                        required>
                                </div>
                            </div>

                            {{-- الهاتف --}}
                            <div class="row row-xs align-items-center mg-b-20">
                                <div class="col-md-1">
                                    <label>{{ trans('doctors.phone') }}</label>
                                </div>

                                <div class="col-md-11 mg-t-5 mg-md-t-0">
                                    <input
                                        class="form-control"
                                        value="{{ old('phone', $doctor->phone) }}"
                                        name="phone"
                                        type="tel"
                                        required>

                                    <input
                                        value="{{ $doctor->id }}"
                                        name="id"
                                        type="hidden">
                                </div>
                            </div>

                            {{-- الحد الأقصى للحجوزات اليومية --}}
                            <div class="row row-xs align-items-center mg-b-20">
                                <div class="col-md-1">
                                    <label for="number_of_statements">
                                        الحد الأقصى للحجوزات اليومية
                                    </label>
                                </div>

                                <div class="col-md-11 mg-t-5 mg-md-t-0">
                                    <input
                                        class="form-control"
                                        id="number_of_statements"
                                        name="number_of_statements"
                                        type="number"
                                        min="1"
                                        value="{{ old('number_of_statements', $doctor->number_of_statements) }}"
                                        required>
                                </div>
                            </div>

                            {{-- اختيار المستشفى --}}
                            <div class="row row-xs align-items-center mg-b-20">
                                <div class="col-md-1">
                                    <label for="hospital_id">المستشفى</label>
                                </div>

                                <div class="col-md-11 mg-t-5 mg-md-t-0">
                                    <select
                                        name="hospital_id"
                                        id="hospital_id"
                                        class="form-control"
                                        required>

                                        <option value="">-- اختر المستشفى --</option>

                                        @foreach($hospitals as $hospital)
                                            <option
                                                value="{{ $hospital->id }}"
                                                {{ (string) old('hospital_id', $doctor->hospital_id) === (string) $hospital->id ? 'selected' : '' }}>
                                                {{ $hospital->name }}
                                            </option>
                                        @endforeach

                                    </select>
                                </div>
                            </div>

                            {{-- اختيار القسم --}}
                            <div class="row row-xs align-items-center mg-b-20">
                                <div class="col-md-1">
                                    <label for="section_id">
                                        {{ trans('doctors.section') }}
                                    </label>
                                </div>

                                <div class="col-md-11 mg-t-5 mg-md-t-0">
                                    <select
                                        name="section_id"
                                        id="section_id"
                                        class="form-control"
                                        required>

                                        <option value="">-- اختر المستشفى أولاً --</option>

                                        @foreach($sections as $section)
                                            <option
                                                value="{{ $section->id }}"
                                                data-hospital-id="{{ $section->hospital_id }}"
                                                {{ (string) old('section_id', $doctor->section_id) === (string) $section->id ? 'selected' : '' }}>
                                                {{ $section->name }}
                                            </option>
                                        @endforeach

                                    </select>
                                </div>
                            </div>

                            {{-- مواعيد الطبيب --}}
                            <div class="row row-xs align-items-center mg-b-20">
                                <div class="col-md-1">
                                    <label>
                                        {{ trans('doctors.appointments') }}
                                    </label>
                                </div>

                                <div class="col-md-11 mg-t-5 mg-md-t-0">
                                    <select
                                        multiple="multiple"
                                        class="testselect2"
                                        name="appointments[]">

                                        @php
                                            $selectedAppointments = old(
                                                'appointments',
                                                $doctor->doctorappointments->pluck('id')->toArray()
                                            );
                                        @endphp

                                        @foreach($appointments as $appointment)
                                            <option
                                                value="{{ $appointment->id }}"
                                                {{ in_array($appointment->id, $selectedAppointments) ? 'selected' : '' }}>
                                                {{ $appointment->appointment }}
                                            </option>
                                        @endforeach

                                    </select>
                                </div>
                            </div>

                            {{-- صورة جديدة للطبيب --}}
                            <div class="row row-xs align-items-center mg-b-20">
                                <div class="col-md-1">
                                    <label>
                                        {{ trans('Doctors.doctor_photo') }}
                                    </label>
                                </div>

                                <div class="col-md-11 mg-t-5 mg-md-t-0">
                                    <input
                                        type="file"
                                        accept="image/*"
                                        name="photo"
                                        onchange="loadFile(event)">

                                    <br><br>

                                    <img
                                        style="border-radius:50%"
                                        width="150px"
                                        height="150px"
                                        id="output"
                                        alt="معاينة الصورة الجديدة">
                                </div>
                            </div>

                            {{-- زر الحفظ --}}
                            <button
                                type="submit"
                                class="btn btn-main-primary pd-x-30 mg-r-5 mg-t-5">
                                {{ trans('Doctors.submit') }}
                            </button>

                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>

@endsection

@section('js')

    {{-- معاينة الصورة --}}
    <script>
        var loadFile = function (event) {
            var output = document.getElementById('output');

            if (event.target.files && event.target.files[0]) {
                output.src = URL.createObjectURL(event.target.files[0]);

                output.onload = function () {
                    URL.revokeObjectURL(output.src);
                };
            }
        };
    </script>

    {{-- ملفات JavaScript القديمة --}}
    <script src="{{ URL::asset('Dashboard/js/select2.js') }}"></script>
    <script src="{{ URL::asset('Dashboard/js/advanced-form-elements.js') }}"></script>

    <script src="{{ URL::asset('Dashboard/plugins/sumoselect/jquery.sumoselect.js') }}"></script>

    <script src="{{ URL::asset('Dashboard/plugins/notify/js/notifIt.js') }}"></script>
    <script src="{{ URL::asset('Dashboard/plugins/notify/js/notifit-custom.js') }}"></script>

    <script src="{{ URL::asset('Dashboard/plugins/jquery-ui/ui/widgets/datepicker.js') }}"></script>
    <script src="{{ URL::asset('Dashboard/plugins/jquery.maskedinput/jquery.maskedinput.js') }}"></script>
    <script src="{{ URL::asset('Dashboard/plugins/spectrum-colorpicker/spectrum.js') }}"></script>
    <script src="{{ URL::asset('Dashboard/plugins/select2/js/select2.min.js') }}"></script>
    <script src="{{ URL::asset('Dashboard/plugins/ion-rangeslider/js/ion.rangeSlider.min.js') }}"></script>
    <script src="{{ URL::asset('Dashboard/plugins/amazeui-datetimepicker/js/amazeui.datetimepicker.min.js') }}"></script>
    <script src="{{ URL::asset('Dashboard/plugins/jquery-simple-datetimepicker/jquery.simple-dtpicker.js') }}"></script>
    <script src="{{ URL::asset('Dashboard/plugins/pickerjs/picker.min.js') }}"></script>
    <script src="{{ URL::asset('Dashboard/js/form-elements.js') }}"></script>

    {{-- فلترة الأقسام حسب المستشفى --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const hospitalSelect = document.getElementById('hospital_id');
            const sectionSelect = document.getElementById('section_id');

            function filterSections() {

                const hospitalId = hospitalSelect.value;
                const selectedSectionId = sectionSelect.value;

                let selectedSectionExists = false;

                Array.from(sectionSelect.options).forEach(function (option, index) {

                    if (index === 0) {
                        option.hidden = false;
                        option.disabled = false;
                        return;
                    }

                    const matches =
                        hospitalId !== '' &&
                        option.dataset.hospitalId === hospitalId;

                    option.hidden = !matches;
                    option.disabled = !matches;

                    if (matches && option.value === selectedSectionId) {
                        selectedSectionExists = true;
                    }
                });

                if (!selectedSectionExists) {
                    sectionSelect.value = '';
                }

                sectionSelect.options[0].text = hospitalId
                    ? '-- اختر القسم --'
                    : '-- اختر المستشفى أولاً --';
            }

            hospitalSelect.addEventListener('change', filterSections);

            filterSections();
        });
    </script>

@endsection
