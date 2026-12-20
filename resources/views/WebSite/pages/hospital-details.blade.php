
@extends('WebSite.layouts.master')

@section('content')

<section class="page-title" style="background-image: url('{{ asset('WebSite/images/main-slider/3.png') }}');">
    <div class="auto-container">
        <h1>
            <span class="theme-dark theme-contrast p-3 rounded">المستشفى:</span>
            {{ $hospital->name }}
        </h1>

        <div class="text">معلومات المستشفى وخدماتها وأقسامها.</div>

        <ul class="bread-crumb clearfix">
            <li>
                <a href="{{ route('website.home') }}">
                    <i class="fas fa-home"></i> الصفحة الرئيسية
                </a>
            </li>
            <li>
                <a href="{{ route('website.hospitals') }}">المستشفيات</a>
            </li>
            <li>{{ $hospital->name }}</li>
        </ul>
    </div>
</section>

@php
    $imageFilename = $hospital->image
        ? basename($hospital->image->filename)
        : null;

    $imagePath = $imageFilename
        ? public_path('Dashboard/img/hospitals/' . $imageFilename)
        : null;
@endphp

<section class="py-5 bg-light">
    <div class="container">

        <div class="mb-4">
            <a href="{{ route('website.hospitals') }}" class="btn btn-primary">
                <i class="fa fa-arrow-right"></i>
                العودة إلى قائمة المستشفيات
            </a>
        </div>

        <div class="row">

            <div class="col-lg-4 col-md-5 mb-4">

                <div class="card shadow-sm border-0">

                    @if($imagePath && is_file($imagePath))
                        <img
                            src="{{ asset('Dashboard/img/hospitals/' . rawurlencode($imageFilename)) }}"
                            class="card-img-top img-fluid"
                            alt="{{ $hospital->name }}">
                    @else
                        <img
                            src="{{ asset('Dashboard/img/doctor_default.png') }}"
                            class="card-img-top img-fluid p-4"
                            alt="{{ $hospital->name }}">
                    @endif

                    <div class="card-body">

                        <h5 class="card-title mb-3">بيانات التواصل</h5>

                        <hr>

                        <p class="mb-3">
                            <i class="fa fa-envelope text-primary ml-2"></i>
                            <strong>البريد الإلكتروني:</strong>
                            {{ $hospital->email ?: 'غير متوفر' }}
                        </p>

                        <p class="mb-3">
                            <i class="fa fa-phone text-primary ml-2"></i>
                            <strong>رقم الهاتف:</strong>
                            {{ $hospital->phone ?: 'غير متوفر' }}
                        </p>

                        <p class="mb-0">
                            <i class="fa fa-map-marker text-primary ml-2"></i>
                            <strong>العنوان:</strong>
                            {{ $hospital->address ?: 'غير متوفر' }}
                        </p>

                    </div>
                </div>

            </div>

            <div class="col-lg-8 col-md-7">

                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-body p-4">

                        <h2 class="font-weight-bold mb-3">
                            {{ $hospital->name }}
                        </h2>

                        <hr>

                        <h5 class="font-weight-bold text-dark mb-3">
                            <i class="fa fa-hospital text-primary"></i>
                            نبذة عن المستشفى
                        </h5>

                        <p class="text-muted" style="white-space: pre-line;">
                            {{ $hospital->description ?: 'لا يوجد وصف متاح لهذه المستشفى حاليًا.' }}
                        </p>

                        <hr>

                        <h5 class="font-weight-bold text-dark mb-3">
                            <i class="fa fa-stethoscope text-primary"></i>
                            أقسام المستشفى
                        </h5>

                        @forelse($hospital->sections as $section)

                            <span class="badge badge-primary p-2 mb-2 ml-1">
                                {{ $section->name }}
                            </span>

                        @empty

                            <p class="text-muted">
                                لم يتم تسجيل أقسام لهذه المستشفى بعد.
                            </p>

                        @endforelse

                    </div>
                </div>

            </div>

        </div>

    </div>
</section>

@endsection
