@extends('WebSite.layouts.master')

@section('content')

<section class="page-title" style="background-image: url('{{ asset('WebSite/images/main-slider/3.png') }}');">
    <div class="auto-container">

        <h1>
            <span class="theme-dark theme-contrast p-3 rounded">
                القسم:
            </span>
            {{ $section->name }}
        </h1>

        <div class="text">
            معلومات القسم الطبي والأطباء التابعون له.
        </div>

        <ul class="bread-crumb clearfix">
            <li>
                <a href="{{ route('website.home') }}">
                    <i class="fas fa-home"></i> الصفحة الرئيسية
                </a>
            </li>

            <li>
                <a href="{{ route('website.sections') }}">الأقسام</a>
            </li>

            <li>{{ $section->name }}</li>
        </ul>

    </div>
</section>

@php
    $imageFilename = $section->image
        ? basename($section->image->filename)
        : null;

    $imagePath = $imageFilename
        ? public_path('Dashboard/img/sections/' . $imageFilename)
        : null;
@endphp

<section class="py-5 bg-light">
    <div class="container">

        <div class="mb-4">
            <a href="{{ route('website.sections') }}" class="btn btn-primary">
                <i class="fa fa-arrow-right"></i>
                العودة إلى قائمة الأقسام
            </a>
        </div>

        <div class="row">

            {{-- صورة القسم والمستشفى --}}
            <div class="col-lg-4 col-md-5 mb-4">

                <div class="card shadow-sm border-0">

                    @if($imagePath && is_file($imagePath))
                        <img
                            src="{{ asset('Dashboard/img/sections/' . rawurlencode($imageFilename)) }}"
                            class="card-img-top img-fluid"
                            alt="{{ $section->name }}">
                    @else
                        <img
                            src="{{ asset('Dashboard/img/section_default.png') }}"
                            class="card-img-top img-fluid p-4"
                            alt="{{ $section->name }}">
                    @endif

                    <div class="card-body">

                        <h5 class="card-title mb-3">
                            بيانات القسم
                        </h5>

                        <hr>

                        <p class="mb-0">
                            <i class="fa fa-hospital text-primary ml-2"></i>
                            <strong>المستشفى:</strong>

                            @if($section->hospital)
                                {{ $section->hospital->name }}
                            @else
                                غير مرتبط بمستشفى
                            @endif
                        </p>

                    </div>

                </div>

            </div>

            {{-- تفاصيل القسم --}}
            <div class="col-lg-8 col-md-7">

                <div class="card shadow-sm border-0 mb-4">

                    <div class="card-body p-4">

                        <h2 class="font-weight-bold mb-3">
                            {{ $section->name }}
                        </h2>

                        <hr>

                        <h5 class="font-weight-bold text-dark mb-3">
                            <i class="fa fa-info-circle text-primary"></i>
                            نبذة عن القسم
                        </h5>

                        <p class="text-muted" style="white-space: pre-line;">
                            {{ $section->description ?: 'لا يوجد وصف متاح لهذا القسم حاليًا.' }}
                        </p>

                        <hr>

                        {{-- أطباء القسم --}}
                        <h5 class="font-weight-bold text-dark mb-3">
                            <i class="fa fa-user-md text-primary"></i>
                            الأطباء التابعون للقسم
                        </h5>

                        <div class="row">

                            @forelse($section->doctors as $doctor)

                                <div class="col-md-6 mb-3">

                                    <div class="border rounded p-3 h-100">

                                        <h6 class="font-weight-bold">
                                            {{ $doctor->name }}
                                        </h6>

                                        @if($doctor->bio)
                                            <p class="text-muted mb-0">
                                                {{ \Illuminate\Support\Str::limit($doctor->bio, 100) }}
                                            </p>
                                        @endif

                                    </div>

                                </div>

                            @empty

                                <div class="col-12">
                                    <p class="text-muted">
                                        لا يوجد أطباء مسجلون بهذا القسم حاليًا.
                                    </p>
                                </div>

                            @endforelse

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>
</section>

@endsection
