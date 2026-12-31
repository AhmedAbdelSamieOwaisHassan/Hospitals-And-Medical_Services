@extends('Dashboard.layouts.master')
@section('css')
<!--  Owl-carousel css-->
<link href="{{URL::asset('Dashboard/plugins/owl-carousel/owl.carousel.css')}}" rel="stylesheet" />
<!-- Maps css -->
<link href="{{URL::asset('Dashboard/plugins/jqvmap/jqvmap.min.css')}}" rel="stylesheet">
@endsection
@section('title')
    لوحة تحكم المريض
@endsection
@section('page-header')
				<!-- breadcrumb -->
				<div class="breadcrumb-header justify-content-between">
					<div class="left-content">
						<div>
						  <h2 class="main-content-title tx-24 mg-b-1 mg-b-lg-1">لوحة تحكم المريض</h2><br>
						  <p class="mg-b-0">مرحباً بعودتك مرة أخرى {{ $patient?->name ?? $user?->name }}</p>
						</div>
					</div>
					<div class="main-dashboard-header-right">
						<div>
							<a href="{{ route('patient.appointments.index') }}" class="btn btn-primary btn-sm">
								<i class="ml-1 fas fa-calendar-plus"></i> حجز موعد جديد
							</a>
						</div>
						<div>
							<a href="{{ route('patient.profile') }}" class="btn btn-outline-primary btn-sm">
								<i class="ml-1 fas fa-user-circle"></i> تفاصيل المريض
							</a>
						</div>
					</div>
				</div>
				<!-- /breadcrumb -->
@endsection
@section('content')
				<!-- row: 4 KPI cards matching dashboard template -->
				<div class="row row-sm">
					<div class="col-xl-3 col-lg-6 col-md-6 col-xm-12">
						<div class="overflow-hidden card sales-card bg-primary-gradient">
							<div class="pt-0 pt-3 pb-2 pl-3 pr-3">
								<div>
									<h6 class="mb-3 text-white tx-12">إجمالي المواعيد</h6>
								</div>
								<div class="pb-0 mt-0">
									<div class="d-flex justify-content-between align-items-center">
										<div>
											<h4 class="mb-1 text-white tx-20 font-weight-bold">
												<a style="color: white" href="{{ route('patient.appointments.index') }}">{{ $appointmentsCount }}</a>
											</h4>
											<p class="mb-0 text-white tx-12 op-7">المؤكدة: {{ $confirmedAppointmentsCount }}</p>
										</div>
										<span class="my-auto"><i class="text-white fas fa-calendar-check tx-24 op-7"></i></span>
									</div>
								</div>
							</div>
							<span id="compositeline" class="pt-1">5,9,5,6,4,12,18,14,10,15,12,5,8,5,12,5,12,10,16,12</span>
						</div>
					</div>

					<div class="col-xl-3 col-lg-6 col-md-6 col-xm-12">
						<div class="overflow-hidden card sales-card bg-success-gradient">
							<div class="pt-0 pt-3 pb-2 pl-3 pr-3">
								<div>
									<h6 class="mb-3 text-white tx-12">إجمالي الفواتير</h6>
								</div>
								<div class="pb-0 mt-0">
									<div class="d-flex justify-content-between align-items-center">
										<div>
											<h4 class="mb-1 text-white tx-20 font-weight-bold">
												<a style="color: white" href="{{ route('invoices.patient') }}">{{ $invoicesCount }}</a>
											</h4>
											<p class="mb-0 text-white tx-12 op-7">اضغط لعرض التفاصيل</p>
										</div>
										<span class="my-auto"><i class="text-white fas fa-file-invoice tx-24 op-7"></i></span>
									</div>
								</div>
							</div>
							<span id="compositeline3" class="pt-1">5,10,5,20,22,12,15,18,20,15,8,12,22,5,10,12,22,15,16,10</span>
						</div>
					</div>

					<div class="col-xl-3 col-lg-6 col-md-6 col-xm-12">
						<div class="overflow-hidden card sales-card bg-danger-gradient">
							<div class="pt-0 pt-3 pb-2 pl-3 pr-3">
								<div>
									<h6 class="mb-3 text-white tx-12">إجمالي المدفوعات</h6>
								</div>
								<div class="pb-0 mt-0">
									<div class="d-flex justify-content-between align-items-center">
										<div>
											<h4 class="mb-1 text-white tx-20 font-weight-bold">
												<a style="color: white" href="{{ route('payments.patient') }}">{{ number_format($paymentsTotal, 2) }}</a>
											</h4>
											<p class="mb-0 text-white tx-12 op-7">الرصيد المتبقي: {{ number_format(max($accountBalance, 0), 2) }}</p>
										</div>
										<span class="my-auto"><i class="text-white fas fa-wallet tx-24 op-7"></i></span>
									</div>
								</div>
							</div>
							<span id="compositeline2" class="pt-1">3,2,4,6,12,14,8,7,14,16,12,7,8,4,3,2,2,5,6,7</span>
						</div>
					</div>

					<div class="col-xl-3 col-lg-6 col-md-6 col-xm-12">
						<div class="overflow-hidden card sales-card bg-warning-gradient">
							<div class="pt-0 pt-3 pb-2 pl-3 pr-3">
								<div>
									<h6 class="mb-3 text-white tx-12">الأشعة والتحاليل والتشخيصات</h6>
								</div>
								<div class="pb-0 mt-0">
									<div class="d-flex justify-content-between align-items-center">
										<div>
											<h4 class="mb-1 text-white tx-20 font-weight-bold">
												<a style="color: white" href="{{ route('rays.patient') }}">{{ $raysCount + $laboratoriesCount + $diagnosticsCount }}</a>
											</h4>
											<p class="mb-0 text-white tx-12 op-7">أشعة: {{ $raysCount }} | مختبر: {{ $laboratoriesCount }} | كشف: {{ $diagnosticsCount }}</p>
										</div>
										<span class="my-auto"><i class="text-white fas fa-notes-medical tx-24 op-7"></i></span>
									</div>
								</div>
							</div>
							<span id="compositeline4" class="pt-1">5,9,5,6,4,12,18,14,10,15,12,5,8,5,12,5,12,10,16,12</span>
						</div>
					</div>
				</div>
				<!-- row closed -->

				<!-- row opened: Latest Appointments -->
                <div class="row row-sm row-deck">
                    <div class="col-md-12 col-lg-12 col-xl-12">
                        <div class="card card-table-two">
                            <div class="mb-3 d-flex justify-content-between align-items-center">
                                <h2 class="mb-0 card-title">أحدث المواعيد الخاصة بك</h2>
                                <a href="{{ route('patient.appointments.index') }}" class="btn btn-sm btn-outline-primary">عرض وإدارة كل المواعيد</a>
                            </div>
                            <div class="table-responsive country-table">
                                <table class="table mb-0 text-center table-striped table-bordered text-sm-nowrap text-lg-nowrap text-xl-nowrap">
                                    <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>المحافظة</th>
                                        <th>المستشفى</th>
                                        <th>القسم</th>
                                        <th>اسم الطبيب</th>
                                        <th>التاريخ</th>
                                        <th>الميعاد</th>
                                        <th>موعد الزيارة المؤكد</th>
                                        <th>الحالة</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @forelse($latestAppointments as $appointment)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $appointment->governorate ?: 'غير محدد' }}</td>
                                            <td>{{ $appointment->hospital?->name ?? 'غير محدد' }}</td>
                                            <td>{{ $appointment->section?->name ?? 'غير محدد' }}</td>
                                            <td>{{ $appointment->doctor?->name ?? 'غير محدد' }}</td>
                                            <td>{{ $appointment->appointment_patient ?: 'غير محدد' }}</td>
                                            <td>{{ $appointment->formatted_time }}</td>
                                            <td>{{ $appointment->appointment ? \Carbon\Carbon::parse($appointment->appointment)->format('Y-m-d h:i A') : 'قيد المراجعة' }}</td>
                                            <td>
                                                <span class="badge {{ $appointment->type === 'مؤكد' ? 'badge-success' : ($appointment->type === 'منتهي' ? 'badge-secondary' : 'badge-warning') }}">
                                                    {{ $appointment->type }}
                                                </span>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="9" class="text-muted">لا توجد مواعيد مسجلة لك حتى الآن.</td>
                                        </tr>
                                    @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

				<!-- row opened: Latest Invoices -->
                <div class="row row-sm row-deck">
                    <div class="col-md-12 col-lg-12 col-xl-12">
                        <div class="card card-table-two">
                            <div class="mb-3 d-flex justify-content-between align-items-center">
                                <h2 class="mb-0 card-title">آخر 5 فواتير</h2>
                                <a href="{{ route('invoices.patient') }}" class="btn btn-sm btn-outline-success">عرض كل الفواتير</a>
                            </div>
                            <div class="table-responsive country-table">
                                <table class="table mb-0 text-center table-striped table-bordered text-sm-nowrap text-lg-nowrap text-xl-nowrap">
                                    <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>تاريخ الفاتورة</th>
                                        <th>الخدمة</th>
                                        <th>اسم الطبيب</th>
                                        <th>الإجمالي</th>
                                        <th>حالة الفاتورة</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @forelse($latestInvoices as $invoice)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $invoice->invoice_date ?? $invoice->created_at }}</td>
                                            <td>{{ $invoice->Service?->name ?? $invoice->Group?->name ?? 'غير محدد' }}</td>
                                            <td>{{ $invoice->Doctor?->name ?? 'غير محدد' }}</td>
                                            <td>{{ number_format((float) $invoice->total_with_tax, 2) }}</td>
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
                                            <td colspan="6" class="text-muted">لا توجد فواتير مسجلة حتى الآن.</td>
                                        </tr>
                                    @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
				<!-- /row -->
			</div>
		</div>
		<!-- Container closed -->
@endsection
@section('js')
<!--Internal  Chart.bundle js -->
<script src="{{URL::asset('Dashboard/plugins/chart.js/Chart.bundle.min.js')}}"></script>
<!-- Moment js -->
<script src="{{URL::asset('Dashboard/plugins/raphael/raphael.min.js')}}"></script>
<!--Internal  Flot js-->
<script src="{{URL::asset('Dashboard/plugins/jquery.flot/jquery.flot.js')}}"></script>
<script src="{{URL::asset('Dashboard/plugins/jquery.flot/jquery.flot.pie.js')}}"></script>
<script src="{{URL::asset('Dashboard/plugins/jquery.flot/jquery.flot.resize.js')}}"></script>
<script src="{{URL::asset('Dashboard/plugins/jquery.flot/jquery.flot.categories.js')}}"></script>
<script src="{{URL::asset('Dashboard/js/dashboard.sampledata.js')}}"></script>
<script src="{{URL::asset('Dashboard/js/chart.flot.sampledata.js')}}"></script>
<!--Internal Apexchart js-->
<script src="{{URL::asset('Dashboard/js/apexcharts.js')}}"></script>
<!-- Internal Map -->
<script src="{{URL::asset('Dashboard/plugins/jqvmap/jquery.vmap.min.js')}}"></script>
<script src="{{URL::asset('Dashboard/plugins/jqvmap/maps/jquery.vmap.usa.js')}}"></script>
<script src="{{URL::asset('Dashboard/js/modal-popup.js')}}"></script>
<!--Internal  index js -->
<script src="{{URL::asset('Dashboard/js/index.js')}}"></script>
<script src="{{URL::asset('Dashboard/js/jquery.vmap.sampledata.js')}}"></script>
@endsection
