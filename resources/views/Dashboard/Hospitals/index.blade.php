
@extends('Dashboard.layouts.master')

@section('title')
    المستشفيات
@stop

@section('css')
    <link href="{{ URL::asset('Dashboard/plugins/notify/css/notifIt.css') }}" rel="stylesheet"/>
@endsection

@section('page-header')
    <div class="breadcrumb-header justify-content-between">
        <div class="my-auto">
            <div class="d-flex">
                <h4 class="my-auto mb-0 content-title">المستشفيات</h4>
                <span class="mt-1 mb-0 mr-2 text-muted tx-13">/ عرض الكل</span>
            </div>
        </div>
    </div>
@endsection

@section('content')

    @include('Dashboard.messages_alert')

    <div class="row row-sm">
        <div class="col-xl-12">
            <div class="card mg-b-20">

                <div class="pb-0 card-header">
                    <a href="{{ route('hospitals.create') }}"
                       class="btn btn-primary"
                       role="button">
                        إضافة مستشفى جديدة
                    </a>
                </div>

                <div class="card-body">
                    <div class="table-responsive">

                        <table class="table key-buttons text-md-nowrap">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>الصورة</th>
                                    <th>اسم المستشفى</th>
                                    <th>البريد الإلكتروني</th>
                                    <th>رقم الهاتف</th>
                                    <th>العنوان</th>
                                    <th>الحالة</th>
                                    <th>تاريخ الإضافة</th>
                                    <th>العمليات</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($hospitals as $hospital)
                                    <tr>
                                        <td>{{ $loop->iteration + ($hospitals->currentPage() - 1) * $hospitals->perPage() }}</td>

                                        <td>
                                            @php
                                                $imageFilename = $hospital->image
                                                    ? basename($hospital->image->filename)
                                                    : null;

                                                $imagePath = $imageFilename
                                                    ? public_path('Dashboard/img/hospitals/' . $imageFilename)
                                                    : null;
                                            @endphp

                                            @if($imagePath && is_file($imagePath))
                                                <img
                                                    src="{{ asset('Dashboard/img/hospitals/' . rawurlencode($imageFilename)) }}"
                                                    height="55"
                                                    width="55"
                                                    style="object-fit: cover; border-radius: 8px;"
                                                    alt="{{ $hospital->name }}">
                                            @else
                                                <img
                                                    src="{{ URL::asset('Dashboard/img/doctor_default.png') }}"
                                                    height="55"
                                                    width="55"
                                                    style="object-fit: cover; border-radius: 8px;"
                                                    alt="{{ $hospital->name }}">
                                            @endif
                                        </td>

                                        <td>{{ $hospital->name }}</td>
                                        <td>{{ $hospital->email ?? '—' }}</td>
                                        <td>{{ $hospital->phone ?? '—' }}</td>
                                        <td>{{ $hospital->address ?? '—' }}</td>

                                        <td>
                                            <div class="dot-label bg-{{ $hospital->status == 1 ? 'success' : 'danger' }} ml-1"></div>

                                            {{ $hospital->status == 1 ? 'مفعلة' : 'غير مفعلة' }}
                                        </td>

                                        <td>
                                            {{ $hospital->created_at?->diffForHumans() ?? '—' }}
                                        </td>

                                        <td>
                                            <div class="dropdown">
                                                <button
                                                    aria-expanded="false"
                                                    aria-haspopup="true"
                                                    class="btn ripple btn-outline-primary btn-sm"
                                                    data-toggle="dropdown"
                                                    type="button">
                                                    العمليات
                                                    <i class="mr-1 fas fa-caret-down"></i>
                                                </button>

                                                <div class="dropdown-menu tx-13">

                                                    <a class="dropdown-item"
                                                       href="{{ route('hospitals.edit', $hospital->id) }}">
                                                        <i class="text-success ti-pencil"></i>
                                                        تعديل البيانات
                                                    </a>

                                                    <a class="dropdown-item"
                                                       href="#"
                                                       data-toggle="modal"
                                                       data-target="#delete{{ $hospital->id }}">
                                                        <i class="text-danger ti-trash"></i>
                                                        حذف المستشفى
                                                    </a>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>

                                    <!-- Delete Modal -->
                                    <div class="modal fade"
                                         id="delete{{ $hospital->id }}"
                                         tabindex="-1"
                                         role="dialog"
                                         aria-hidden="true">

                                        <div class="modal-dialog" role="document">
                                            <div class="modal-content">

                                                <div class="modal-header">
                                                    <h5 class="modal-title">
                                                        تأكيد حذف المستشفى
                                                    </h5>

                                                    <button type="button"
                                                            class="close"
                                                            data-dismiss="modal"
                                                            aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>

                                                <form action="{{ route('hospitals.destroy', $hospital->id) }}"
                                                      method="POST">

                                                    @csrf
                                                    @method('DELETE')

                                                    <div class="modal-body">
                                                        هل أنت متأكد من حذف المستشفى:
                                                        <strong>{{ $hospital->name }}</strong>؟
                                                    </div>

                                                    <div class="modal-footer">
                                                        <button type="button"
                                                                class="btn btn-secondary"
                                                                data-dismiss="modal">
                                                            إلغاء
                                                        </button>

                                                        <button type="submit"
                                                                class="btn btn-danger">
                                                            تأكيد الحذف
                                                        </button>
                                                    </div>

                                                </form>
                                            </div>
                                        </div>
                                    </div>

                                @empty
                                    <tr>
                                        <td colspan="9" class="text-center">
                                            لا توجد مستشفيات مضافة حتى الآن.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>

                    </div>

                    <div class="mt-3">
                        {{ $hospitals->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>

@endsection

@section('js')
    <script src="{{ URL::asset('Dashboard/plugins/notify/js/notifIt.js') }}"></script>
    <script src="{{ URL::asset('Dashboard/plugins/notify/js/notifit-custom.js') }}"></script>
@endsection
