@extends('WebSite.layouts.master')

@section('content')
{{-- include('WebSite.pages.header') --}}
  <section class="page-title" style="background-image: url('{{ asset('WebSite/images/main-slider/3.png') }}');">
        <div class="auto-container">
            <h1><span class="theme-dark theme-contrast p-3 flex-fill text-center rounded">الدكتور : </span>{{ $doctor->name }}</h1>
            <div class="text">ما نقوم به فعلاً؟</div>
            <ul class="bread-crumb clearfix">
                <li>
                    <a href="{{ route('website.home') }}">
                        <i class="fas fa-home"></i> الصفحة الرئيسية
                    </a>
                </li>
                <li>   <span class="theme-dark theme-contrast p-3 flex-fill text-center rounded">الأطباء⇦ </span> {{ $doctor->name }}</li>
            </ul>
        </div>
    </section>

@php
    $doctorImageFilename = $doctor->image
        ? basename($doctor->image->filename)
        : null;

    $doctorImagePath = $doctorImageFilename
        ? public_path('Dashboard/img/doctors/' . $doctorImageFilename)
        : null;
@endphp

<section class="py-5 bg-light">
    <div class="container">

        {{-- Back Button --}}
        <div class="mb-4">
            <a href="{{ route('website.doctors') }}"
               class="btn btn-primary">
                <i class="fa fa-arrow-right"></i>
                العودة إلى قائمة الأطباء
            </a>
        </div>

        <div class="row">

            {{-- Doctor Image & Contact --}}
            <div class="col-lg-4 col-md-5 mb-4">

                <div class="card shadow-sm border-0">

                    @if($doctorImagePath && is_file($doctorImagePath))
                        <img
                            src="{{ asset('Dashboard/img/doctors/' . rawurlencode($doctorImageFilename)) }}"
                            class="card-img-top img-fluid"
                            alt="{{ $doctor->name }}">
                    @else
                        <img
                            src="{{ asset('Dashboard/img/doctor_default.png') }}"
                            class="card-img-top img-fluid p-4"
                            alt="{{ $doctor->name }}">
                    @endif

                    <div class="card-body">

                        <h5 class="card-title mb-3">
                            بيانات التواصل
                        </h5>

                        <hr>

                        <p class="mb-3">
                            <i class="fa fa-envelope text-primary ml-2"></i>
                            <strong>البريد الإلكتروني:</strong>
                            <span>{{ $doctor->email ?: 'غير متوفر' }}</span>
                        </p>

                        <p class="mb-0">
                            <i class="fa fa-phone text-primary ml-2"></i>
                            <strong>رقم الهاتف:</strong>
                            <span>{{ $doctor->phone ?: 'غير متوفر' }}</span>
                        </p>

                    </div>
                </div>

            </div>

            {{-- Doctor Information --}}
            <div class="col-lg-8 col-md-7">

                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-body p-4">

                        <h2 class="font-weight-bold mb-3">
                            {{ $doctor->name }}
                        </h2>

                        <span class="badge badge-primary p-2">
                            <i class="fa fa-stethoscope"></i>
                            {{ $doctor->section?->name ?? 'التخصص غير محدد' }}
                        </span>

                        <hr>

                        {{-- Biography --}}
                        <h5 class="font-weight-bold text-dark mb-3">
                            <i class="fa fa-user-md text-primary"></i>
                            نبذة عن الطبيب
                        </h5>

                        <p class="text-muted" style="white-space: pre-line;">
                            {{ $doctor->bio ?: 'لا توجد نبذة تعريفية متاحة حاليًا.' }}
                        </p>

                        <hr>

                        {{-- Working Days --}}
                        <h5 class="font-weight-bold text-dark mb-3">
                            <i class="fa fa-calendar text-primary"></i>
                            مواعيد العمل
                        </h5>

                        @if($doctor->availability)
                            <p class="text-muted" style="white-space: pre-line;">
                                {{ $doctor->availability }}
                            </p>
                        @endif

                        @forelse($doctor->doctorappointments as $availability)

                            <span class="badge badge-success p-2 mb-2 ml-1">
                                {{ $availability->name }}
                            </span>

                        @empty

                            <p class="text-muted">
                                لم يتم تسجيل مواعيد العمل لهذا الطبيب بعد.
                            </p>

                        @endforelse

                    </div>
                </div>

                {{-- Confirmed Appointments --}}
                <div class="card shadow-sm border-0">

                    <div class="card-body p-4">

                        <h5 class="font-weight-bold mb-3">
                            <i class="fa fa-clock text-primary"></i>
                            المواعيد المؤكدة القادمة
                        </h5>

                        <p class="text-muted">
                            المواعيد القادمة للطبيب دون عرض بيانات المرضى.
                        </p>

                        <div class="table-responsive">

                            <table class="table table-bordered table-hover text-center">

                                <thead class="thead-light">
                                    <tr>
                                        <th>التاريخ</th>
                                        <th>الوقت</th>
                                        <th>الحالة</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    @forelse($bookedAppointments as $bookedAppointment)

                                        @php
                                            $appointmentDate = \Illuminate\Support\Carbon::parse(
                                                $bookedAppointment->appointment
                                            );
                                        @endphp

                                        <tr>
                                            <td>
                                                {{ $appointmentDate->format('Y-m-d') }}
                                            </td>

                                            <td>
                                                {{ $appointmentDate->format('h:i A') }}
                                            </td>

                                            <td>
                                                <span class="badge badge-success">
                                                    مؤكد
                                                </span>
                                            </td>
                                        </tr>

                                    @empty

                                        <tr>
                                            <td colspan="3" class="text-muted">
                                                لا توجد مواعيد مؤكدة قادمة حاليًا.
                                            </td>
                                        </tr>

                                    @endforelse

                                </tbody>

                            </table>

                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

@endsection
