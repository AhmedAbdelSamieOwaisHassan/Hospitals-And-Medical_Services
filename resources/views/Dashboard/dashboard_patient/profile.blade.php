@extends('Dashboard.layouts.master')
@section('title')
    تفاصيل المريض
@stop
@section('css')
    <link href="{{URL::asset('Dashboard/plugins/notify/css/notifIt.css')}}" rel="stylesheet"/>
@endsection
@section('page-header')
    <!-- breadcrumb -->
    <div class="breadcrumb-header justify-content-between">
        <div class="my-auto">
            <div class="d-flex">
                <h4 class="my-auto mb-0 content-title">خدمات المريض</h4><span class="mt-1 mb-0 mr-2 text-muted tx-13">/ تفاصيل المريض</span>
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
                    <h5 class="mb-0 card-title">بطاقة بيانات المريض</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table mb-0 text-center table-bordered">
                            <thead>
                                <tr>
                                    <th>الاسم</th>
                                    <th>البريد الإلكتروني</th>
                                    <th>رقم الهاتف</th>
                                    <th>تاريخ الميلاد</th>
                                    <th>الجنس</th>
                                    <th>فصيلة الدم</th>
                                    <th>العنوان</th>
                                    <th>إجمالي المدفوعات</th>
                                    <th>الرصيد الحالي</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>{{ $patient?->name ?? $user?->name }}</td>
                                    <td>{{ $patient?->email ?? $user?->email }}</td>
                                    <td>{{ $patient?->Phone ?? 'غير مسجل' }}</td>
                                    <td>{{ $patient?->Date_Birth ?? 'غير مسجل' }}</td>
                                    <td>
                                        @if($patient)
                                            {{ $patient->Gender == 1 ? 'ذكر' : 'أنثى' }}
                                        @else
                                            غير مسجل
                                        @endif
                                    </td>
                                    <td>{{ $patient?->Blood_Group ?? 'غير مسجل' }}</td>
                                    <td>{{ $patient?->Address ?? 'غير مسجل' }}</td>
                                    <td>{{ number_format($credit, 2) }}</td>
                                    <td>
                                        <span class="badge {{ $balance > 0 ? 'badge-danger' : 'badge-success' }}">
                                            {{ number_format(abs($balance), 2) }} {{ $balance > 0 ? 'مدين' : ($balance < 0 ? 'دائن' : 'متزن') }}
                                        </span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-12">
            <div class="card">
                <div class="pb-0 card-header">
                    <h5 class="mb-0 card-title">تحديث بيانات التواصل وكلمة المرور</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('patient.profile.update') }}" method="post">
                        @method('PUT')
                        @csrf
                        <div class="row">
                            <div class="mb-3 col-md-6">
                                <label>الاسم</label>
                                <input type="text" name="name" value="{{ old('name', $patient?->name ?? $user?->name) }}" class="form-control @error('name') is-invalid @enderror" required>
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            @if($patient)
                                <div class="mb-3 col-md-6">
                                    <label>رقم الهاتف</label>
                                    <input type="text" name="Phone" value="{{ old('Phone', $patient->Phone) }}" class="form-control @error('Phone') is-invalid @enderror" required>
                                    @error('Phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                                <div class="mb-3 col-md-12">
                                    <label>العنوان</label>
                                    <input type="text" name="Address" value="{{ old('Address', $patient->Address) }}" class="form-control @error('Address') is-invalid @enderror" required>
                                    @error('Address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            @endif

                            <div class="mb-3 col-md-6">
                                <label>كلمة مرور جديدة <small class="text-muted">(اختياري)</small></label>
                                <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" autocomplete="new-password">
                                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="mb-3 col-md-6">
                                <label>تأكيد كلمة المرور</label>
                                <input type="password" name="password_confirmation" class="form-control" autocomplete="new-password">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary">حفظ التعديلات</button>
                    </form>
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
