@extends('Dashboard.layouts.master')
@section('title')
    المدفوعات وكشف الحساب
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
							<h4 class="my-auto mb-0 content-title">خدمات المريض</h4><span class="mt-1 mb-0 mr-2 text-muted tx-13">/ المدفوعات وكشف الحساب</span>
						</div>
					</div>
				</div>
				<!-- breadcrumb -->
@endsection
@section('content')
@include('Dashboard.messages_alert')
                    <div class="row row-sm">
                        <div class="mb-4 col-xl-12">
                            <div class="card">
                                <div class="pb-0 card-header">
                                    <h5 class="mb-0 card-title">سندات القبض والمدفوعات</h5>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table style="text-align: center" class="table text-md-nowrap" id="example1">
                                            <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>تاريخ الدفع</th>
                                                <th>المبلغ</th>
                                                <th>البيان</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                           @forelse($payments as $payment)
                                               <tr>
                                                   <td>{{ $loop->iteration }}</td>
                                                   <td>{{ $payment->date }}</td>
                                                   <td>{{ number_format((float) $payment->amount, 2) }}</td>
                                                   <td>{{ $payment->description }}</td>
                                               </tr>
                                           @empty
                                               <tr>
                                                   <td colspan="4" class="text-muted">لا توجد مدفوعات مسجلة حتى الآن.</td>
                                               </tr>
                                           @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-12">
                            <div class="card">
                                <div class="pb-0 card-header">
                                    <h5 class="mb-0 card-title">كشف الحساب التفصيلي</h5>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table style="text-align: center" class="table table-bordered text-md-nowrap">
                                            <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>التاريخ</th>
                                                <th>البيان</th>
                                                <th>مدين</th>
                                                <th>دائن</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            @forelse($patientAccounts as $account)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>{{ $account->date }}</td>
                                                    <td>
                                                        @if($account->invoice_id)
                                                            {{ $account->invoice?->Service?->name ?? $account->invoice?->Group?->name ?? 'فاتورة طبية' }}
                                                        @elseif($account->receipt_id)
                                                            {{ $account->ReceiptAccount?->description ?? 'سند قبض' }}
                                                        @elseif($account->Payment_id)
                                                            {{ $account->PaymentAccount?->description ?? 'سند صرف' }}
                                                        @else
                                                            حركة حساب
                                                        @endif
                                                    </td>
                                                    <td>{{ number_format((float) $account->Debit, 2) }}</td>
                                                    <td>{{ number_format((float) $account->credit, 2) }}</td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="5" class="text-muted">لا توجد حركات مالية مسجلة حتى الآن.</td>
                                                </tr>
                                            @endforelse
                                            @php
                                                $debitTotal = $patientAccounts->sum('Debit');
                                                $creditTotal = $patientAccounts->sum('credit');
                                                $netBalance = $debitTotal - $creditTotal;
                                            @endphp
                                            <tr>
                                                <th colspan="3" class="alert alert-success">الإجمالي</th>
                                                <td class="alert alert-primary">{{ number_format($debitTotal, 2) }}</td>
                                                <td class="alert alert-primary">{{ number_format($creditTotal, 2) }}</td>
                                            </tr>
                                            <tr>
                                                <th colspan="3" class="alert alert-secondary">الرصيد النهائي</th>
                                                <td colspan="2" class="alert {{ $netBalance > 0 ? 'alert-danger' : 'alert-success' }}">
                                                    {{ number_format(abs($netBalance), 2) }} {{ $netBalance > 0 ? 'مدين' : ($netBalance < 0 ? 'دائن' : 'متزن') }}
                                                </td>
                                            </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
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
