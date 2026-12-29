@extends('Dashboard.layouts.master')
@section('css')
    <link rel="stylesheet" href="{{ URL::asset('Dashboard/plugins/sumoselect/sumoselect-rtl.css') }}">
    <link href="{{ URL::asset('Dashboard/plugins/notify/css/notifIt.css') }}" rel="stylesheet"/>
    <link href="{{ URL::asset('Dashboard/plugins/select2/css/select2.min.css') }}" rel="stylesheet">
    <link href="{{ URL::asset('Dashboard/plugins/amazeui-datetimepicker/css/amazeui.datetimepicker.css') }}" rel="stylesheet">
    <link href="{{ URL::asset('Dashboard/plugins/jquery-simple-datetimepicker/jquery.simple-dtpicker.css') }}" rel="stylesheet">
@endsection
@section('title')
    المواعيد المؤكدة
@endsection
@section('page-header')
    <!-- breadcrumb -->
    <div class="breadcrumb-header justify-content-between">
        <div class="my-auto">
            <div class="d-flex">
                <h4 class="content-title mb-0 my-auto">المواعيد</h4><span
                    class="text-muted mt-1 tx-13 mr-2 mb-0">/ المواعيد المؤكدة</span>
            </div>
        </div>
    </div>
    <!-- breadcrumb -->
@endsection
@section('content')
    @include('Dashboard.messages_alert')
    <!-- row opened -->
    <div class="row row-sm">
        <!--div-->
        <div class="col-xl-12">
            <div class="card">
                @include('Dashboard.appointments.partials.header_nav')
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table text-md-nowrap" id="example1">
                            <thead>
                            <tr>
                                <th>#</th>
                                <th>اسم المريض</th>
                                <th>البريد الإلكتروني</th>
                                <th>المحافظة</th>
                                <th>المستشفى</th>
                                <th>القسم</th>
                                <th>الدكتور</th>
                                <th>تاريخ الموعد</th>
                                <th>الميعاد</th>
                                <th>موعد الزيارة المؤكد</th>
                                <th>الهاتف</th>
                                <th>ملاحظات</th>
                                <th>العمليات</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($appointments as $appointment)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $appointment->name }}</td>
                                    <td>{{ $appointment->email }}</td>
                                    <td>{{ $appointment->governorate ?: 'غير محدد' }}</td>
                                    <td>{{ $appointment->hospital?->name ?? 'غير محدد' }}</td>
                                    <td>{{ $appointment->section?->name ?? 'غير محدد' }}</td>
                                    <td>{{ $appointment->doctor?->name ?? 'غير محدد' }}</td>
                                    <td>{{ $appointment->appointment_patient ?: 'غير محدد' }}</td>
                                    <td>{{ $appointment->formatted_time }}</td>
                                    <td>{{ $appointment->appointment ? \Carbon\Carbon::parse($appointment->appointment)->format('Y-m-d h:i A') : 'غير محدد' }}</td>
                                    <td>{{ $appointment->phone }}</td>
                                    <td>{{ $appointment->notes ?: 'لا توجد ملاحظات' }}</td>
                                    <td>
                                        <form action="{{ route('appointments.finish', $appointment->id) }}" method="post" class="d-inline">
                                            @method('PUT')
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-secondary" title="إنهاء الموعد">
                                                <i class="fas fa-flag-checkered"></i>
                                            </button>
                                        </form>
                                        <button class="btn btn-sm btn-info" data-toggle="modal"
                                                data-target="#editAppointment{{ $appointment->id }}" title="تعديل"><i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn btn-sm btn-danger" data-toggle="modal"
                                                data-target="#deleted{{ $appointment->id }}" title="حذف"><i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                                @include('Dashboard.appointments.edit')
                                @include('Dashboard.appointments.deleted')
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div><!-- bd -->
            </div><!-- bd -->
        </div>
        <!--/div-->
    </div>
    <!-- /row -->
    @include('Dashboard.appointments.create')
    </div>
    <!-- Container closed -->
    </div>
    <!-- main-content closed -->
@endsection
@section('js')
    @include('Dashboard.appointments.partials.scripts')
@endsection
