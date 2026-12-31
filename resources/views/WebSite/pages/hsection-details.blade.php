@extends('WebSite.layouts.master')

@section('content')

<section class="page-title" style="background-image: url('{{ asset('WebSite/images/main-slider/3.png') }}');">
    <div class="auto-container">

        <h1>
            <span class="p-3 rounded theme-dark theme-contrast">
                القسم:
            </span>
            {{ $section->name }}
        </h1>

        <div class="text">
            معلومات القسم الطبي والأطباء التابعون له.
        </div>

        <ul class="clearfix bread-crumb">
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
    $imageUrl = $section->image?->filename
        ? Storage::disk('upload_image')->url(
            'section/' . $section->image->filename
        )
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
            <div class="mb-4 col-lg-4 col-md-5">

                <div class="border-0 shadow-sm card">
@if($imageUrl)
    <img
        src="{{ $imageUrl }}"
        class="card-img-top img-fluid"
        alt="{{ $section->name }}"
        style="max-height: 350px; object-fit: cover;">
@else
    <img
        src="{{ asset('Dashboard/img/section_default.png') }}"
        class="p-4 card-img-top img-fluid"
        alt="{{ $section->name }}">
@endif

                    <div class="card-body">

                        <h5 class="mb-3 card-title">
                            بيانات القسم
                        </h5>

                        <hr>

                        <p class="mb-0">
                            <i class="ml-2 fa fa-hospital text-primary"></i>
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

                <div class="mb-4 border-0 shadow-sm card">

                    <div class="p-4 card-body">

                        <h2 class="mb-3 font-weight-bold">
                            {{ $section->name }}
                        </h2>

                        <hr>

                        <h5 class="mb-3 font-weight-bold text-dark">
                            <i class="fa fa-info-circle text-primary"></i>
                            نبذة عن القسم
                        </h5>

                        <p class="text-muted" style="white-space: pre-line;">
                            {{ $section->description ?: 'لا يوجد وصف متاح لهذا القسم حاليًا.' }}
                        </p>

                        <hr>

                        {{-- أطباء القسم --}}
                        <h5 class="mb-3 font-weight-bold text-dark">
                            <i class="fa fa-user-md text-primary"></i>
                            الأطباء التابعون للقسم
                        </h5>

                        <div class="row">

                            @forelse($section->doctors as $doctor)

                                <div class="mb-3 col-md-6">

                                    <div class="p-3 border rounded h-100">

                                        <h6 class="font-weight-bold">
                                            {{ $doctor->name }}
                                        </h6>

                                        @if($doctor->bio)
                                            <p class="mb-0 text-muted">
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
