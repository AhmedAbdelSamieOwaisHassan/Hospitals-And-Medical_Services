@extends('Dashboard.layouts.master')
@section('title')
    فواتير المريض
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
							<h4 class="my-auto mb-0 content-title">خدمات المريض</h4><span class="mt-1 mb-0 mr-2 text-muted tx-13">/ الفواتير</span>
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
                                    <h5 class="mb-0 card-title">قائمة الفواتير</h5>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table style="text-align: center" class="table text-md-nowrap" id="example1">
                                            <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>تاريخ الفاتورة</th>
                                                <th>اسم الدكتور</th>
                                                <th>اسم الخدمة</th>
                                                <th>السعر</th>
                                                <th>الخصم</th>
                                                <th>الضريبة</th>
                                                <th>الإجمالي</th>
                                                <th>نوع الفاتورة</th>
                                                <th>الحالة</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                           @forelse($invoices as $invoice)
                                               <tr>
                                                   <td>{{ $loop->iteration }}</td>
                                                   <td>{{ $invoice->invoice_date }}</td>
                                                   <td>{{ $invoice->Doctor?->name ?? 'غير محدد' }}</td>
                                                   <td>{{ $invoice->Service?->name ?? $invoice->Group?->name ?? 'غير محددة' }}</td>
                                                   <td>{{ number_format((float) $invoice->price, 2) }}</td>
                                                   <td>{{ number_format((float) $invoice->discount_value, 2) }}</td>
                                                   <td>{{ $invoice->tax_rate }}% ({{ number_format((float) $invoice->tax_value, 2) }})</td>
                                                   <td>{{ number_format((float) $invoice->total_with_tax, 2) }}</td>
                                                   <td>{{ $invoice->type == 1 ? 'نقدي' : 'آجل' }}</td>
                                                   <td>
                                                       @if($invoice->invoice_status == 1)
                                                           <span class="badge badge-danger">تحت الإجراء</span>
                                                       @elseif($invoice->invoice_status == 2)
                                                           <span class="badge badge-warning">مراجعة</span>
                                                       @else
                                                           <span class="badge badge-success">مكتملة</span>
                                                       @endif
                                                   </td>
                                               </tr>
                                           @empty
                                               <tr>
                                                   <td colspan="10" class="text-muted">لا توجد فواتير مسجلة حتى الآن.</td>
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
