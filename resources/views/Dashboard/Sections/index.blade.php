
@extends('Dashboard.layouts.master')

@section('title')
    {{ trans('Dashboard/main-sidebar_trans.sections') }}
@stop

@section('css')
    <!-- Internal Data table css -->
    <link href="{{ URL::asset('Dashboard/plugins/select2/css/select2.min.css') }}" rel="stylesheet">

    <!-- Internal Notify -->
    <link href="{{ URL::asset('Dashboard/plugins/notify/css/notifIt.css') }}" rel="stylesheet"/>
@endsection

@section('page-header')
    <!-- Breadcrumb -->
    <div class="breadcrumb-header justify-content-between">
        <div class="my-auto">
            <div class="d-flex">
                <h4 class="my-auto mb-0 content-title">
                    {{ trans('Dashboard/main-sidebar_trans.sections') }}
                </h4>

                <span class="mt-1 mb-0 mr-2 text-muted tx-13">
                    / {{ trans('Dashboard/main-sidebar_trans.view_all') }}
                </span>
            </div>
        </div>
    </div>
    <!-- Breadcrumb -->
@endsection

@section('content')

    @include('Dashboard.messages_alert')

    <div class="row row-sm">
        <div class="col-xl-12">
            <div class="card">

                <div class="pb-0 card-header">
                    <div class="d-flex justify-content-between">

                        <button type="button"
                                class="btn btn-primary"
                                data-toggle="modal"
                                data-target="#add">

                            {{ trans('Dashboard/sections_trans.add_sections') }}

                        </button>

                    </div>
                </div>

                <div class="card-body">

                    <div class="table-responsive">

                        <table class="table text-md-nowrap" id="example2">

                            <thead>
                                <tr>
                                    <th class="wd-15p border-bottom-0">#</th>

                                    <th class="wd-15p border-bottom-0">
                                        {{ trans('Dashboard/sections_trans.name_sections') }}
                                    </th>

                                    <th class="wd-15p border-bottom-0">
                                        {{ trans('Dashboard/sections_trans.description') }}
                                    </th>

                                    <th class="wd-15p border-bottom-0">
                                        المستشفى
                                    </th>

                                    <th class="wd-20p border-bottom-0">
                                        {{ trans('Dashboard/sections_trans.created_at') }}
                                    </th>

                                    <th class="wd-20p border-bottom-0">
                                        {{ trans('Dashboard/sections_trans.Processes') }}
                                    </th>
                                    <th class="wd-15p border-bottom-0">
    صورة القسم
</th>
                                </tr>
                            </thead>

                            <tbody>

                                @forelse($sections as $section)

                                    <tr>

                                        <td>{{ $loop->iteration }}</td>

                                        <td>
                                            <a href="{{ route('Sections.show', $section->id) }}">
                                                {{ $section->name }}
                                            </a>
                                        </td>
<td>
    @if($section->image)
        <img
            src="{{ Storage::disk('upload_image')->url('section/' . $section->image->filename) }}"
            alt="{{ $section->name }}"
            width="60"
            height="60"
            style="object-fit: cover; border-radius: 8px;"
        >
    @else
        <span class="text-muted">لا توجد صورة</span>
    @endif
</td>
                                        <td>
                                            {{ \Illuminate\Support\Str::limit($section->description, 50) }}
                                        </td>

                                        <td>
                                            {{ $section->hospital?->name ?? 'غير محدد' }}
                                        </td>

                                        <td>
                                            {{-- diffForHumans دي علشان يقولي وقت الاضافة منذ ثانية او بقالها قد اية  --}}
                                            {{ $section->created_at?->diffForHumans() }}
                                        </td>

                                        <td>

                                            <a class="modal-effect btn btn-sm btn-info"
                                               data-effect="effect-scale"
                                               data-toggle="modal"
                                               {{-- edit لمف ال  id بباصي ال    --}}
                                               href="#edit{{ $section->id }}">

                                                <i class="las la-pen"></i>

                                            </a>

                                            <a class="modal-effect btn btn-sm btn-danger"
                                               data-effect="effect-scale"
                                               data-toggle="modal"
                                               href="#delete{{ $section->id }}">

                                                <i class="las la-trash"></i>

                                            </a>

                                        </td>

                                    </tr>

                                    @include('Dashboard.Sections.edit')

                                    @include('Dashboard.Sections.delete')

                                @empty

                                    <tr>
                                        <td colspan="7" class="text-center">
                                            لا توجد أقسام مسجلة حاليًا.
                                        </td>
                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>
        </div>
    </div>

    @include('Dashboard.Sections.add')

@endsection

@section('js')

    <!-- Internal Notify js -->
    <script src="{{ URL::asset('Dashboard/plugins/notify/js/notifIt.js') }}"></script>
    <script src="{{ URL::asset('Dashboard/plugins/notify/js/notifit-custom.js') }}"></script>

@endsection
