@extends('WebSite.layouts.master')

@section('content')

@include('WebSite.pages.header')

    <section class="doctor-directory-section" style="padding: 70px 0 100px;">
        <div class="auto-container">
            <div class="sec-title centered">
                <h2>الأطباء</h2>
                <div class="separator"></div>
                <div class="text">تعرّف على أطبائنا وتخصصاتهم ومواعيد عملهم.</div>
            </div>

            <div class="row">
                @forelse($doctors as $doctor)
                    @php
                        $doctorImageFilename = $doctor->image ? basename($doctor->image->filename) : null;
                        $doctorImagePath = $doctorImageFilename
                            ? public_path('Dashboard/img/doctors/' . $doctorImageFilename)
                            : null;
                    @endphp
                    <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                        <article style="height: 100%; overflow: hidden; border: 1px solid #e8edf2; border-radius: 12px; background: #fff; box-shadow: 0 8px 24px rgba(20, 45, 70, .08);">
                            <div style="height: 220px; overflow: hidden; background: #f5f8fb;">
                                @if($doctorImagePath && is_file($doctorImagePath))
                                    <img src="{{ asset('Dashboard/img/doctors/' . rawurlencode($doctorImageFilename)) }}"
                                         alt="{{ $doctor->name }}"
                                         style="width: 100%; height: 100%; object-fit: cover;">
                                @else
                                    <img src="{{ asset('Dashboard/img/doctor_default.png') }}"
                                         alt="{{ $doctor->name }}"
                                         style="width: 100%; height: 100%; object-fit: contain; padding: 18px;">
                                @endif
                            </div>
                            <div style="padding: 20px;">
                                <h3 style="margin-bottom: 6px;">{{ $doctor->name }}</h3>
                                <p style="color: #1687d9; margin-bottom: 12px;">
                                    {{ $doctor->section?->name ?? 'التخصص غير محدد' }}
                                </p>
                                <p style="min-height: 48px; color: #64748b;">
                                    {{ $doctor->bio ? \Illuminate\Support\Str::limit($doctor->bio, 100) : 'تعرّف على الطبيب وتفاصيل مواعيده.' }}
                                </p>
                                <a href="{{ route('website.doctors.show', $doctor) }}"
                                   class="theme-btn btn-style-two">
                                    <span class="txt">عرض التفاصيل</span>
                                </a>
                            </div>
                        </article>
                    </div>
                @empty
                    <div class="col-12 text-center">
                        <p>لا يوجد أطباء متاحون حاليًا.</p>
                    </div>
                @endforelse
            </div>

            @if($doctors->hasPages())
                <div class="d-flex justify-content-center mt-4" dir="ltr">
                    {{ $doctors->onEachSide(1)->links('pagination::bootstrap-4') }}
                </div>
            @endif
        </div>
    </section>
@endsection
