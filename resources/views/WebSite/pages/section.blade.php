
@extends('WebSite.layouts.master')

@section('content')

@include('WebSite.pages.header-hospitals')

<section class="section-directory-section" style="padding: 70px 0 100px;">
    <div class="auto-container">

        <div class="sec-title centered">
            <h2>الأقسام الطبية</h2>
            <div class="separator"></div>
            <div class="text">
                تعرّف على الأقسام والخدمات الطبية المتاحة.
            </div>
        </div>

        <div class="row">

            @forelse($sections as $section)

                @php
                    $imageFilename = $section->image
                        ? basename($section->image->filename)
                        : null;

                    $imagePath = $imageFilename
                        ? public_path('Dashboard/img/sections/' . $imageFilename)
                        : null;
                @endphp

                <div class="col-lg-4 col-md-6 mb-4">

                    <article style="height: 100%; overflow: hidden; border: 1px solid #e8edf2; border-radius: 12px; background: #fff; box-shadow: 0 8px 24px rgba(20, 45, 70, .08);">

                        <div style="height: 230px; overflow: hidden; background: #f5f8fb;">

                            @if($imagePath && is_file($imagePath))
                                <img
                                    src="{{ asset('Dashboard/img/sections/' . rawurlencode($imageFilename)) }}"
                                    alt="{{ $section->name }}"
                                    style="width: 100%; height: 100%; object-fit: cover;">
                            @else
                                <img
                                    src="{{ asset('Dashboard/img/section_default.png') }}"
                                    alt="{{ $section->name }}"
                                    style="width: 100%; height: 100%; object-fit: contain; padding: 18px;">
                            @endif

                        </div>

                        <div style="padding: 20px;">

                            <h3 style="margin-bottom: 12px;">
                                {{ $section->name }}
                            </h3>

                            <p style="color: #64748b; min-height: 65px;">
                                {{ $section->description
                                    ? \Illuminate\Support\Str::limit($section->description, 120)
                                    : 'لا يوجد وصف متاح لهذا القسم حاليًا.' }}
                            </p>

                            @if($section->hospital)
                                <p>
                                    <i class="fa fa-hospital text-primary"></i>
                                    {{ $section->hospital->name }}
                                </p>
                            @endif

                            <a href="{{ route('website.sections.show', $section) }}"
                               class="theme-btn btn-style-two">
                                <span class="txt">عرض التفاصيل</span>
                            </a>

                        </div>

                    </article>

                </div>

            @empty

                <div class="col-12 text-center">
                    <p>لا توجد أقسام متاحة حاليًا.</p>
                </div>

            @endforelse

        </div>

        @if($sections->hasPages())
            <div class="d-flex justify-content-center mt-4" dir="ltr">
                {{ $sections->onEachSide(1)->links('pagination::bootstrap-4') }}
            </div>
        @endif

    </div>
</section>

@endsection
