@extends('Dashboard.layouts.master')
@section('css')
    <!--Internal Sumoselect css-->
    <link rel="stylesheet" href="{{ URL::asset('Dashboard/plugins/sumoselect/sumoselect-rtl.css') }}">
    <link href="{{URL::asset('Dashboard/plugins/notify/css/notifIt.css')}}" rel="stylesheet"/>

    <!-- Internal Select2 css -->
    <link href="{{URL::asset('Dashboard/plugins/select2/css/select2.min.css')}}" rel="stylesheet">
    <!--Internal  Datetimepicker-slider css -->
    <link href="{{URL::asset('Dashboard/plugins/amazeui-datetimepicker/css/amazeui.datetimepicker.css')}}" rel="stylesheet">
    <link href="{{URL::asset('Dashboard/plugins/jquery-simple-datetimepicker/jquery.simple-dtpicker.css')}}" rel="stylesheet">
    <link href="{{URL::asset('Dashboard/plugins/pickerjs/picker.min.css')}}" rel="stylesheet">
    <!-- Internal Spectrum-colorpicker css -->
    <link href="{{URL::asset('Dashboard/plugins/spectrum-colorpicker/spectrum.css')}}" rel="stylesheet">

@section('title')
    {{trans('doctors.add_doctor')}}
@stop
@endsection
@section('page-header')
    <!-- breadcrumb -->
    <div class="breadcrumb-header justify-content-between">
        <div class="my-auto">
            <div class="d-flex">
                <h4 class="my-auto mb-0 content-title"> {{trans('main-sidebar_trans.doctors')}}</h4><span
                    class="mt-1 mb-0 mr-2 text-muted tx-13">/
               {{trans('doctors.add_doctor')}}</span>
            </div>
        </div>
    </div>
    <!-- breadcrumb -->
@endsection
@section('content')

    @include('Dashboard.messages_alert')

    <!-- row -->
    <div class="row">
        <div class="col-lg-12 col-md-12">
            <div class="card">
                <div class="card-body">
                    {{-- enctype="multipart/form-data" علشان اعرفو ان فية عندي مرفقات هتترفع معايا  --}}
                    <form action="{{ route('Doctors.store') }}" method="post" autocomplete="off" enctype="multipart/form-data">
                        {{ csrf_field() }}
                        <div class="bg-gray-200 pd-30 pd-sm-40">

                            <div class="row row-xs align-items-center mg-b-20">
                                <div class="col-md-1">
                                    <label for="exampleInputEmail1">
                                        {{trans('doctors.name')}}</label>
                                </div>
                                <div class="col-md-11 mg-t-5 mg-md-t-0">
                                    <input class="form-control" name="name" type="text" autofocus>
                                </div>
                            </div>

                            <div class="row row-xs align-items-center mg-b-20">
                                <div class="col-md-1">
                                    <label for="bio_ar">نبذة الطبيب (العربية)</label>
                                </div>
                                <div class="col-md-11 mg-t-5 mg-md-t-0">
                                    <textarea class="form-control" id="bio_ar" name="bio_ar" rows="3">{{ old('bio_ar') }}</textarea>
                                </div>
                            </div>

                            <div class="row row-xs align-items-center mg-b-20">
                                <div class="col-md-1">
                                    <label for="bio_en">Doctor bio (English)</label>
                                </div>
                                <div class="col-md-11 mg-t-5 mg-md-t-0">
                                    <textarea class="form-control" id="bio_en" name="bio_en" rows="3">{{ old('bio_en') }}</textarea>
                                </div>
                            </div>

                            <div class="row row-xs align-items-center mg-b-20">
                                <div class="col-md-1">
                                    <label for="availability_ar">مواعيد العمل (العربية)</label>
                                </div>
                                <div class="col-md-11 mg-t-5 mg-md-t-0">
                                    <textarea class="form-control" id="availability_ar" name="availability_ar" rows="2">{{ old('availability_ar') }}</textarea>
                                </div>
                            </div>

                            <div class="row row-xs align-items-center mg-b-20">
                                <div class="col-md-1">
                                    <label for="availability_en">Working hours (English)</label>
                                </div>
                                <div class="col-md-11 mg-t-5 mg-md-t-0">
                                    <textarea class="form-control" id="availability_en" name="availability_en" rows="2">{{ old('availability_en') }}</textarea>
                                </div>
                            </div>

                            <div class="row row-xs align-items-center mg-b-20">
                                <div class="col-md-1">
                                    <label for="exampleInputEmail1">
                                        {{trans('doctors.email')}}</label>
                                </div>
                                <div class="col-md-11 mg-t-5 mg-md-t-0">
                                    <input class="form-control" name="email" type="email">
                                </div>
                            </div>

                            <div class="row row-xs align-items-center mg-b-20">
                                <div class="col-md-1">
                                    <label for="exampleInputEmail1">
                                        {{ trans('doctors.password') }}</label>
                                </div>
                                <div class="col-md-11 mg-t-5 mg-md-t-0">
                                    <input class="form-control" name="password" type="password">
                                </div>
                            </div>

                            <div class="row row-xs align-items-center mg-b-20">
                                <div class="col-md-1">
                                    <label for="exampleInputEmail1">
                                        {{ trans('doctors.phone') }}</label>
                                </div>
                                <div class="col-md-11 mg-t-5 mg-md-t-0">
                                    <input class="form-control" name="phone" type="tel">
                                </div>
                            </div>

                            <div class="row row-xs align-items-center mg-b-20">
                                <div class="col-md-1">
                                    <label for="number_of_statements">الحد الأقصى للحجوزات اليومية</label>
                                </div>
                                <div class="col-md-11 mg-t-5 mg-md-t-0">
                                    <input class="form-control" id="number_of_statements" name="number_of_statements"
                                           type="number" min="1" value="{{ old('number_of_statements', 5) }}" required>
                                </div>
                            </div>


                            {{-- <div class="row row-xs align-items-center mg-b-20">
                                <div class="col-md-1">
                                    <label for="exampleInputEmail1">
                                        {{trans('doctors.section')}}</label>
                                </div>

                                <div class="col-md-11 mg-t-5 mg-md-t-0">
                                    <select name="section_id" class="form-control SlectBox">
                                        <option value="" selected disabled>{{ trans('Doctors.choose_section') }}</option>
                                        foreach($sections as $section)
                                            <option value="{{$section->id}}">{{$section->name}}</option>
                                        endforeach
                                    </select>
                                </div>

                            </div> --}}
                            {{-- اختيار المستشفى --}}
<div class="row row-xs align-items-center mg-b-20">
    <div class="col-md-1">
        <label for="hospital_id">المستشفى</label>
    </div>

    <div class="col-md-11 mg-t-5 mg-md-t-0">
        <select name="hospital_id" id="hospital_id" class="form-control" required>
            <option value="">-- اختر المستشفى --</option>

            @foreach($hospitals as $hospital)
                <option value="{{ $hospital->id }}"
                    {{ old('hospital_id') == $hospital->id ? 'selected' : '' }}>
                    {{ $hospital->name }}
                </option>
            @endforeach
        </select>
    </div>
</div>

{{-- اختيار القسم --}}
<div class="row row-xs align-items-center mg-b-20">
    <div class="col-md-1">
        <label for="section_id">{{ trans('doctors.section') }}</label>
    </div>

    <div class="col-md-11 mg-t-5 mg-md-t-0">
        <select name="section_id" id="section_id" class="form-control" required>
            <option value="">-- اختر المستشفى أولاً --</option>

            @foreach($sections as $section)
                <option
                    value="{{ $section->id }}"
                    data-hospital-id="{{ $section->hospital_id }}"
                    {{ old('section_id') == $section->id ? 'selected' : '' }}>
                    {{ $section->name }}
                </option>
            @endforeach
        </select>
    </div>
</div>

                            <div class="row row-xs align-items-center mg-b-20">
                                <div class="col-md-1">
                                    <label for="exampleInputEmail1">
                                        {{trans('doctors.appointments')}}</label>
                                </div>

                                <div class="col-md-11 mg-t-5 mg-md-t-0">
                                     {{-- <input class="form-control" name="appointments" type="text"
                                           placeholder="Saturday, Monday, Wednesday"> --}}
                                    <select multiple="multiple" class="testselect2" name="appointments[]">
                                        <option value="" disabled>-- حدد المواعيد --</option>
                                         @foreach($appointments as $appointment)
                                            <option value="{{$appointment->id}}">{{$appointment->appointment}}</option>
                                         @endforeach
                                    </select>

                                </div>



                            </div>

                                {{-- <div class="row row-xs align-items-center mg-b-20">
                                    <div class="col-md-1">
                                         <label for="exampleInputPrice">
                                        {{ trans('doctors.price') }}
                                    </label>
                                </div>
                                    <div class="col-md-11 mg-t-5 mg-md-t-0">
                                    <input class="form-control" name="price" value="0.00" type="text"/>
                                </div>
                                </div> --}}

                            <div class="row row-xs align-items-center mg-b-20">
                                <div class="col-md-1">
                                    <label for="exampleInputEmail1">
                                        {{ trans('Doctors.doctor_photo') }}</label>
                                </div>
                                <div class="col-md-11 mg-t-5 mg-md-t-0">
                                    {{-- accept="image/*"   يعني مثلا اول ماالمستحدم يضغط علي اضافة ملفات يفتحلو الصور بس علشان يختار منها  --}}
                                    <input type="file" accept="image/*" name="photo"  onchange="loadFile(event)">
                                    <img style="border-radius:50%" width="150px" height="150px" id="output"/>
                                </div>
                            </div>

                            <button type="submit"
                                    class="btn btn-main-primary pd-x-30 mg-r-5 mg-t-5">{{ trans('Doctors.submit') }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- /row -->
    </div>
    <!-- Container closed -->
    </div>
    <!-- main-content closed -->
@endsection
@section('js')
{{-- دة علشان لما اختار صورة يظهرلي الصورة في الفورم  --}}
{{-- ويعرضها في الصورة الي هنا <img style="border-radius:50%" width="150px" height="150px" id="output"/> --}}
    <script>
        var loadFile = function(event) {
            var output = document.getElementById('output');
            output.src = URL.createObjectURL(event.target.files[0]);
            output.onload = function() {
                URL.revokeObjectURL(output.src) // free memory
            }
        };
    </script>

    <!--Internal  Form-elements js-->
    <script src="{{ URL::asset('Dashboard/js/select2.js') }}"></script>
    <script src="{{ URL::asset('Dashboard/js/advanced-form-elements.js') }}"></script>

    <!--Internal Sumoselect js-->
    <script src="{{ URL::asset('Dashboard/plugins/sumoselect/jquery.sumoselect.js') }}"></script>
    <!--Internal  Notify js -->
    <script src="{{URL::asset('Dashboard/plugins/notify/js/notifIt.js')}}"></script>
    <script src="{{URL::asset('Dashboard/plugins/notify/js/notifit-custom.js')}}"></script>


    <!--Internal  Datepicker js -->
    <script src="{{URL::asset('Dashboard/plugins/jquery-ui/ui/widgets/datepicker.js')}}"></script>
    <!--Internal  jquery.maskedinput js -->
    <script src="{{URL::asset('Dashboard/plugins/jquery.maskedinput/jquery.maskedinput.js')}}"></script>
    <!--Internal  spectrum-colorpicker js -->
    <script src="{{URL::asset('Dashboard/plugins/spectrum-colorpicker/spectrum.js')}}"></script>
    <!-- Internal Select2.min js -->
    <script src="{{URL::asset('Dashboard/plugins/select2/js/select2.min.js')}}"></script>
    <!--Internal Ion.rangeSlider.min js -->
    <script src="{{URL::asset('Dashboard/plugins/ion-rangeslider/js/ion.rangeSlider.min.js')}}"></script>
    <!--Internal  jquery-simple-datetimepicker js -->
    <script src="{{URL::asset('Dashboard/plugins/amazeui-datetimepicker/js/amazeui.datetimepicker.min.js')}}"></script>
    <!-- Ionicons js -->
    <script src="{{URL::asset('Dashboard/plugins/jquery-simple-datetimepicker/jquery.simple-dtpicker.js')}}"></script>
    <!--Internal  pickerjs js -->
    <script src="{{URL::asset('Dashboard/plugins/pickerjs/picker.min.js')}}"></script>
    <!-- Internal form-elements js -->
    <script src="{{URL::asset('Dashboard/js/form-elements.js')}}"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const hospitalSelect = document.getElementById('hospital_id');
    const sectionSelect = document.getElementById('section_id');

    function filterSections() {
        const hospitalId = hospitalSelect.value;
        const oldSectionId = sectionSelect.value;

        let selectedSectionExists = false;

        Array.from(sectionSelect.options).forEach(function (option, index) {
            if (index === 0) {
                option.hidden = false;
                return;
            }

            const matches = option.dataset.hospitalId === hospitalId;

            option.hidden = !matches;
            option.disabled = !matches;

            if (matches && option.value === oldSectionId) {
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
