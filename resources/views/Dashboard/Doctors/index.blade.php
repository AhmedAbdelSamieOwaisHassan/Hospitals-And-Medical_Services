@extends('Dashboard.layouts.master')
@section('title')
    {{trans('main-sidebar_trans.doctors')}}
@stop
@section('css')
    <link href="{{URL::asset('Dashboard/plugins/notify/css/notifIt.css')}}" rel="stylesheet"/>
@endsection


@section('page-header')
    <!-- breadcrumb -->
    <div class="breadcrumb-header justify-content-between">
        <div class="my-auto">
            <div class="d-flex">
                <h4 class="my-auto mb-0 content-title">{{trans('main-sidebar_trans.doctors')}}</h4>
                <span class="mt-1 mb-0 mr-2 text-muted tx-13">/
                    {{trans('main-sidebar_trans.view_all')}}</span>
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
            <div class="card mg-b-20">
                <div class="pb-0 card-header">

                    <a href="{{route('Doctors.create')}}" class="btn btn-primary" role="button"
                       aria-pressed="true">{{trans('doctors.add_doctor')}}</a>
                    <button type="button" class="btn btn-danger"
                            id="btn_delete_all">{{trans('doctors.delete_select')}}</button>

                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="example" class="table key-buttons text-md-nowrap">
                            <thead>
                            <tr>
                                <th>#</th>
                                <th><input name="select_all"  id="example-select-all"  type="checkbox"/></th>
                                <th>{{trans('doctors.name')}}</th>
                                <th>{{trans('doctors.img')}}</th>
                                <th>{{trans('doctors.email')}}</th>
                                <th>{{trans('doctors.price')}}</th>

                                <th>{{trans('doctors.section')}}</th>

                                <th>{{trans('doctors.phone')}}</th>
                                <th>{{trans('doctors.appointments')}}</th>
                                <th>{{trans('doctors.Status')}}</th>
                                <th>{{trans('doctors.created_at')}}</th>
                                <th>{{trans('doctors.Processes')}}</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($doctors as $doctor)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        <input type="checkbox" name="delete_select" value="{{$doctor->id}}" class="delete_select">
                                    </td>
                                    <td>{{ $doctor->name }}</td>
                                    <td>
                                        @php
                                            $doctorImageFilename = $doctor->image ? basename($doctor->image->filename) : null;
                                            $doctorImagePath = $doctorImageFilename
                                                ? public_path('Dashboard/img/doctors/' . $doctorImageFilename)
                                                : null;
                                        @endphp
                                        @if($doctorImagePath && is_file($doctorImagePath))
                                            <img src="{{ asset('Dashboard/img/doctors/' . rawurlencode($doctorImageFilename)) }}"
                                                 height="50px" width="50px" alt="{{ $doctor->name }}">
                                        @else
                                            <img src="{{Url::asset('Dashboard/img/doctor_default.png')}}" height="50px"
                                                 width="50px" alt="{{ $doctor->name }}">
                                        @endif
                                    </td>
                                    <td>{{ $doctor->email }}</td>
                                    <td>{{ $doctor->price }}</td>
                                    <td>{{ $doctor->section->name}}</td>
                                    <td>{{ $doctor->phone}}</td>
                                    {{-- <td>{{ $doctor->appointments }}</td> --}}
                                    <td>
                                        @foreach ($doctor->doctorappointments as $appointments)
                                                {{ $appointments->name }}
                                        @endforeach

                                    </td>
                                    <td>
                                        <div
                                            class="dot-label bg-{{$doctor->status == 1 ? 'success':'danger'}} ml-1"></div>
                                        {{$doctor->status == 1 ? trans('doctors.Enabled'):trans('doctors.Not_enabled')}}
                                    </td>

                                    <td>{{ $doctor->created_at->diffForHumans() }}</td>
                                    <td>

                                        <div class="dropdown">
                                            <button aria-expanded="false" aria-haspopup="true" class="btn ripple btn-outline-primary btn-sm" data-toggle="dropdown" type="button">{{trans('doctors.Processes')}}<i class="mr-1 fas fa-caret-down"></i></button>
                                            <div class="dropdown-menu tx-13">
                                                <a class="dropdown-item" href="{{route('Doctors.edit',$doctor->id)}}"><i style="color: #0ba360" class="text-success ti-user"></i>&nbsp;&nbsp;تعديل البيانات</a>
                                                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#update_password{{$doctor->id}}"><i   class="text-primary ti-key"></i>&nbsp;&nbsp;تغير كلمة المرور</a>
                                                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#update_status{{$doctor->id}}"><i   class="text-warning ti-back-right"></i>&nbsp;&nbsp;تغير الحالة</a>
                                                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#delete{{$doctor->id}}"><i   class="text-danger ti-trash"></i>&nbsp;&nbsp;حذف البيانات</a>
                                            </div>
                                        </div>

                                    </td>
                                </tr>
                                @include('Dashboard.Doctors.delete')
                                @include('Dashboard.Doctors.delete_select')
                                @include('Dashboard.Doctors.update_password')
                                @include('Dashboard.Doctors.update_status')
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <!--/div-->
    </div>
    <!-- /row -->
    </div>
    <!-- Container closed -->
    </div>
    <!-- main-content closed -->
@endsection
@section('js')
    <!--Internal  Notify js -->
    <script src="{{URL::asset('Dashboard/plugins/notify/js/notifIt.js')}}"></script>
    <script src="{{URL::asset('Dashboard/plugins/notify/js/notifit-custom.js')}}"></script>

    <script>
        $(function() {
            jQuery("[name=select_all]").click(function(source) {
                checkboxes = jQuery("[name=delete_select]");
                for(var i in checkboxes){
                    checkboxes[i].checked = source.target.checked;
                }
            });
        })
    </script>


    <script type="text/javascript">
        $(function () {
            //    <button type="button" class="btn btn-danger" id="btn_delete_all">  يعني لما اضغط علي ال
            $("#btn_delete_all").click(function () {
                // علشان انا ممكن اعلم علي اكتر من واحدة
                var selected = [];
                //  بتاع الجدولid دة ال
                $("#example input[name=delete_select]:checked").each(function () {

                    //  الي انا اخترتهم وياخد القييم بتاعتهمselected بتاعت  id  الي انا اخطرتها واجي ادوس علي الزرار بتاع الجذف يقوم داخل جوة الجدول وياخد ال    selected يعني لما احدد مجموعة ال
                    selected.push(this.value);
                });
// انا لما اضغط علي زرار الحذف ويجي يدخل داخل الجدول لو لاقي حاجة متعليم عليها يظهرلي الرسالة بتاعت تاكيد الحذف
// لاكن لو ملاقش مش هيظهر الرسالة
                if (selected.length > 0) {

                    $('#delete_select').modal('show')
                    $('input[id="delete_select_id"]').val(selected);
                }
            });
        });
    </script>



@endsection
