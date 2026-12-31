@extends('Dashboard.layouts.master')
@section('title')
    أشعة المريض
@stop
@section('css')
    <link href="{{URL::asset('Dashboard/plugins/select2/css/select2.min.css')}}" rel="stylesheet">
    <link href="{{URL::asset('Dashboard/plugins/notify/css/notifIt.css')}}" rel="stylesheet"/>
@endsection
@section('page-header')
				<!-- breadcrumb -->
				<div class="breadcrumb-header justify-content-between">
					<div class="my-auto">
						<div class="d-flex">
							<h4 class="my-auto mb-0 content-title">خدمات المريض</h4><span class="mt-1 mb-0 mr-2 text-muted tx-13">/ الأشعة</span>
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
                                    <h5 class="mb-0 card-title">تقارير وطلبات الأشعة</h5>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table style="text-align: center" class="table text-md-nowrap" id="example1">
                                            <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>المطلوب</th>
                                                <th>اسم الدكتور</th>
                                                <th>اسم دكتور الأشعة</th>
                                                <th>ملاحظة دكتور الأشعة</th>
                                                <th>الحالة</th>
                                                <th>العمليات</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                           @forelse($rays as $ray)
                                               <tr>
                                                   <td>{{ $loop->iteration }}</td>
                                                   <td>{{ $ray->description }}</td>
                                                   <td>{{ $ray->doctor?->name ?? 'غير محدد' }}</td>
                                                   <td>{{ $ray->employee?->name ?? 'غير محدد' }}</td>
                                                   <td>{{ $ray->description_employee ?: 'لا توجد ملاحظات' }}</td>
                                                   <td>
                                                       @if($ray->case == 0)
                                                           <span class="badge badge-danger">غير مكتملة</span>
                                                       @else
                                                           <span class="badge badge-success">مكتملة</span>
                                                       @endif
                                                   </td>
                                                   <td>
                                                       @if($ray->employee_id !== null)
                                                           <a class="btn btn-primary btn-sm" href="{{ route('rays.view', $ray->id) }}" role="button">عرض الأشعة</a>
                                                       @else
                                                           <span class="text-muted tx-12">قيد التنفيذ</span>
                                                       @endif
                                                   </td>
                                               </tr>
                                           @empty
                                               <tr>
                                                   <td colspan="7" class="text-muted">لا توجد طلبات أشعة مسجلة حتى الآن.</td>
                                               </tr>
                                           @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </div><!-- bd -->
                            </div><!-- bd -->
                        </div>
				</div>
				<!-- row closed -->
			</div>
			<!-- Container closed -->
		</div>
		<!-- main-content closed -->
@endsection
@section('js')
    <script src="{{URL::asset('Dashboard/plugins/notify/js/notifIt.js')}}"></script>
    <script src="{{URL::asset('Dashboard/plugins/notify/js/notifit-custom.js')}}"></script>
@endsection
