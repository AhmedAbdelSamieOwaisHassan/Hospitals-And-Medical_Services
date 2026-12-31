
@extends('WebSite.layouts.master')

@section('content')

<section class="page-title" style="background-image: url('{{ asset('WebSite/images/main-slider/3.png') }}');">
    <div class="auto-container">
        <h1>
            <span class="p-3 rounded theme-dark theme-contrast">المستشفى:</span>
            {{ $hospital->name }}
        </h1>

        <div class="text">معلومات المستشفى وخدماتها وأقسامها.</div>

        <ul class="clearfix bread-crumb">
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
    $imageUrl = $hospital->image?->filename
        ? Storage::disk('upload_image')->url(
            'hospitals/' . $hospital->image->filename
        )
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

            <div class="mb-4 col-lg-4 col-md-5">

                <div class="border-0 shadow-sm card">

                  @if($imageUrl)
    <img
        src="{{ $imageUrl }}"
        class="card-img-top img-fluid"
        alt="{{ $hospital->name }}"
        style="max-height: 350px; object-fit: cover;">
@else
    <img
        src="{{ asset('Dashboard/img/hospital_default.png') }}"
        class="p-4 card-img-top img-fluid"
        alt="{{ $hospital->name }}">
@endif

                    <div class="card-body">

                        <h5 class="mb-3 card-title">بيانات التواصل</h5>

                        <hr>

                        <p class="mb-3">
                            <i class="ml-2 fa fa-envelope text-primary"></i>
                            <strong>البريد الإلكتروني:</strong>
                            {{ $hospital->email ?: 'غير متوفر' }}
                        </p>

                        <p class="mb-3">
                            <i class="ml-2 fa fa-phone text-primary"></i>
                            <strong>رقم الهاتف:</strong>
                            {{ $hospital->phone ?: 'غير متوفر' }}
                        </p>

                        <p class="mb-0">
                            <i class="ml-2 fa fa-map-marker text-primary"></i>
                            <strong>العنوان:</strong>
                            {{ $hospital->address ?: 'غير متوفر' }}
                        </p>

                    </div>
                </div>

            </div>

            <div class="col-lg-8 col-md-7">

                <div class="mb-4 border-0 shadow-sm card">
                    <div class="p-4 card-body">

                        <h2 class="mb-3 font-weight-bold">
                            {{ $hospital->name }}
                        </h2>

                        <hr>

                        <h5 class="mb-3 font-weight-bold text-dark">
                            <i class="fa fa-hospital text-primary"></i>
                            نبذة عن المستشفى
                        </h5>

                        <p class="text-muted" style="white-space: pre-line;">
                            {{ $hospital->description ?: 'لا يوجد وصف متاح لهذه المستشفى حاليًا.' }}
                        </p>

                        <hr>

                        <h5 class="mb-3 font-weight-bold text-dark">
                            <i class="fa fa-stethoscope text-primary"></i>
                            أقسام المستشفى
                        </h5>

                        @forelse($hospital->sections as $section)

                            <span class="p-2 mb-2 ml-1 badge badge-primary">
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
