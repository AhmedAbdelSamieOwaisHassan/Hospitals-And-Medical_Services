@extends('Dashboard.layouts.master')
@section('title')
    التشخيصات والسجل الطبي
@stop
@section('css')
    <link href="{{URL::asset('Dashboard/plugins/notify/css/notifIt.css')}}" rel="stylesheet"/>
@endsection
@section('page-header')
    <!-- breadcrumb -->
    <div class="breadcrumb-header justify-content-between">
        <div class="my-auto">
            <div class="d-flex">
                <h4 class="my-auto mb-0 content-title">خدمات المريض</h4><span class="mt-1 mb-0 mr-2 text-muted tx-13">/ التشخيصات والسجل الطبي</span>
            </div>
        </div>
    </div>
    <!-- breadcrumb -->
@endsection
@section('content')
@include('Dashboard.messages_alert')
    <div class="row row-sm">
        <div class="col-xl-12">
            <div class="card">
                <div class="pb-0 card-header">
                    <h5 class="mb-0 card-title">سجل التشخيصات والأدوية</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table style="text-align: center" class="table text-md-nowrap" id="example1">
                            <thead>
                            <tr>
                                <th>#</th>
                                <th>تاريخ الكشف</th>
                                <th>اسم الطبيب</th>
                                <th>التشخيص</th>
                                <th>الأدوية والعلاج</th>
                                <th>موعد المراجعة</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($diagnostics as $diagnostic)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $diagnostic->date }}</td>
                                    <td>{{ $diagnostic->Doctor?->name ?? 'غير محدد' }}</td>
                                    <td>{{ $diagnostic->diagnosis }}</td>
                                    <td>{{ $diagnostic->medicine }}</td>
                                    <td>{{ $diagnostic->review_date ?: 'غير محدد' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-muted">لا توجد تشخيصات طبية مسجلة حتى الآن.</td>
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
    </div>
@endsection
@section('js')
    <script src="{{URL::asset('Dashboard/plugins/notify/js/notifIt.js')}}"></script>
    <script src="{{URL::asset('Dashboard/plugins/notify/js/notifit-custom.js')}}"></script>
@endsection
