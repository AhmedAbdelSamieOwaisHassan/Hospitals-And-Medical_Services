
@extends('WebSite.layouts.master')

@section('content')

@include('WebSite.pages.header-hospitals')

<section class="section-directory-section" style="padding: 50px 0 100px;">

    <div class="auto-container">

        <div class="row" dir="rtl">

            {{-- Sidebar --}}
            <div class="mb-4 col-lg-3 col-md-4">

                {{-- Search --}}
                <div class="mb-4">

                    <h5 class="mb-4 font-weight-bold">
                        البحث عن الخدمة
                    </h5>

                    <form action="{{ route('website.services') }}" method="GET">

                        <div class="input-group">

                            <input
                                type="text"
                                name="search"
                                class="form-control"
                                value="{{ request('search') }}"
                                placeholder="بحث ..."
                            >

                            <div class="input-group-append">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fa fa-search"></i>
                                </button>
                            </div>

                        </div>

                    </form>

                </div>

                {{-- Statistics --}}
                <div class="mt-4">

                    <h5 class="mb-4 font-weight-bold">
                        إحصائيات
                    </h5>

                    <div class="d-flex justify-content-between align-items-center">

                        <span class="text-muted">
                            كل الخدمات الفردية
                        </span>

                        <span class="text-primary">
                            ({{ $totalServices }})
                        </span>

                    </div>

                </div>

            </div>

            {{-- Services --}}
            <div class="col-lg-9 col-md-8">

                <div class="row" dir="rtl">

                    @forelse($services as $service)

                        <div class="mb-4 col-lg-4 col-md-6">

                            <article class="h-100"
                                style="border: 1px solid #e5e5e5; background: #fff; padding: 15px;">

                                <h5 class="mb-2">

                                   <span class="text-primary">
                                        {{ $service->translate('ar')?->name ?? 'اسم الخدمة غير متوفر' }}
                                   </span>
                                </h5>

                                <p class="mb-2 text-muted">

                                    {{ $service->description
                                        ? \Illuminate\Support\Str::limit($service->description, 100)
                                        : 'لا يوجد وصف متاح لهذه الخدمة حاليًا.'
                                    }}

                                </p>

                                <div class="text-success small">

                                    {{ number_format($service->price, 2) }} جنيه

                                </div>

                            </article>

                        </div>

                    @empty

                        <div class="col-12">

                            <div class="text-center alert alert-info">
                                لا توجد خدمات متاحة حاليًا.
                            </div>

                        </div>

                    @endforelse

                </div>

                {{-- Pagination --}}
                @if($services->hasPages())

                    <div class="mt-3 d-flex justify-content-center" dir="ltr">

                        {{ $services->onEachSide(1)->links('pagination::bootstrap-4') }}

                    </div>

                @endif

            </div>

        </div>

    </div>

</section>

@endsection
