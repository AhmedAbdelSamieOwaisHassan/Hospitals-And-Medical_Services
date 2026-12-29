@extends('Dashboard.layouts.master2')
@section('css')

    <style>
        .panel {display: none;}
    </style>


    <!-- Sidemenu-respoansive-tabs css -->
    <link href="{{URL::asset('Dashboard/plugins/sidemenu-responsive-tabs/css/sidemenu-responsive-tabs.css')}}" rel="stylesheet">
@endsection
@section('content')
    <div class="container-fluid">
        <div class="row no-gutter">
            <!-- The image half -->
            <div class="col-md-6 col-lg-6 col-xl-7 d-none d-md-flex bg-primary-transparent">
                <div class="mx-auto text-center row wd-100p">
                    <div class="mx-auto my-auto col-md-12 col-lg-12 col-xl-12 wd-100p">
                        <img src="{{URL::asset('Dashboard/img/media/login.png')}}" class="mx-auto my-auto ht-xl-80p wd-md-100p wd-xl-80p" alt="logo">
                    </div>
                </div>
            </div>
            <!-- The content half -->
            <div class="bg-white col-md-6 col-lg-6 col-xl-5">
                <div class="py-2 login d-flex align-items-center">
                    <!-- Demo content-->
                    <div class="container p-0">
                        <div class="row">
                            <div class="mx-auto col-md-10 col-lg-10 col-xl-9">
                                <div class="card-sigin">
                                    <div class="mb-5 d-flex"> <a href="{{ url('/' ) }}"><img src="{{URL::asset('Dashboard/img/brand/favicon.png')}}" class="sign-favicon ht-40" alt="logo"></a><h1 class="my-auto ml-1 mr-0 main-logo1 tx-28">{{ trans('Dashboard/login_trans.Hospitals') }}</h1></div>
                                    <div class="card-sigin">
                                        <div class="main-signup-header">
                                            <h2>{{trans('Dashboard/login_trans.Welcome_back')}}</h2>
                                            @if (isset($errors) && $errors->any())
                                                <div class="alert alert-danger">
                                                    <ul>
                                                        @foreach ($errors->all() as $error)
                                                            <li>{{ $error }}</li>
                                                        @endforeach
                                                    </ul>
                                                </div>
                                            @endif

                                            <div class="form-group">
                                                <label for="exampleFormControlSelect1">{{trans('Dashboard/login_trans.Select_Enter')}}</label>
                                                <select class="form-control" id="sectionChooser">
                                                    <option value="" selected disabled>{{trans('Dashboard/login_trans.Choose_list')}}</option>
                                                    {{-- <option value="user">{{trans('Dashboard/login_trans.user')}}</option> --}}
                                                    <option value="admin">{{trans('Dashboard/login_trans.admin')}}</option>
                                                    <option value="doctor">{{trans('Dashboard/login_trans.doctor')}}</option>
                                                    <option value="patient">{{trans('Dashboard/login_trans.patient')}}</option>
                                                    <option value="ray_employee">{{trans('Dashboard/login_trans.ray_employee')}}</option>
                                                    <option value="laboratorie_employee">{{trans('Dashboard/login_trans.laboratorie_employee')}}</option>
                                                </select>
                                            </div>


                                            {{--form user--}}
                                            <div class="panel" id="user">
                                                <h2>{{ trans('Dashboard/login_trans.user') }}</h2>
                                                <form method="POST" action="{{ route('login.user') }}">
                                                    @csrf
                                                    <div class="form-group">
                                                        <label>Email</label> <input  class="form-control" placeholder="Enter your email" type="email" name="email" :value="old('email')" required autofocus>
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Password</label> <input class="form-control" placeholder="Enter your password"   type="password"name="password" required autocomplete="current-password" >
                                                    </div><button type="submit" class="btn btn-main-primary btn-block">Sign In</button>
                                                    <div class="row row-xs">
                                                        <div class="col-sm-6">
                                                            <button class="btn btn-block"><i class="fab fa-facebook-f"></i> Signup with Facebook</button>
                                                        </div>
                                                        <div class="col-sm-6 mg-t-10 mg-sm-t-0">
                                                            <button class="btn btn-info btn-block"><i class="fab fa-twitter"></i> Signup with Twitter</button>
                                                        </div>
                                                    </div>
                                                </form>
                                                <div class="mt-5 main-signin-footer">
                                                    <p><a href="">Forgot password?</a></p>
                                                    <p>Don't have an account? <a href="{{ url('/' . $page='signup') }}">Create an Account</a></p>
                                                </div>
                                            </div>

                                            {{--form admin--}}
                                            <div class="panel" id="admin">
                                                <h2>{{ trans('Dashboard/login_trans.admin') }}</h2>
                                                <form method="POST" action="{{ route('admin.login.store') }}">
                                                    @csrf
                                                    <div class="form-group">
                                                        <label>Email</label> <input  class="form-control" placeholder="Enter your email" type="email" name="email" :value="old('email')" required autofocus>
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Password</label> <input class="form-control" placeholder="Enter your password"   type="password"name="password" required autocomplete="current-password" >
                                                    </div><button type="submit" class="btn btn-main-primary btn-block">{{ trans('Dashboard/login_trans.Sign In') }}</button>
                                                    <div class="row row-xs">
                                                        <div class="col-sm-6">
                                                            <button class="btn btn-block"><i class="fab fa-facebook-f"></i> Signup with Facebook</button>
                                                        </div>
                                                        <div class="col-sm-6 mg-t-10 mg-sm-t-0">
                                                            <button class="btn btn-info btn-block"><i class="fab fa-twitter"></i> Signup with Twitter</button>
                                                        </div>
                                                    </div>
                                                </form>
                                                <div class="mt-5 main-signin-footer">
                                                    <p><a href="">{{ trans('Dashboard/login_trans.forgot_password') }}</a></p>
                                                    <p>{{ trans('Dashboard/login_trans.dont_have_account') }} <a href="{{ url('/' . $page='signup') }}">{{ trans('Dashboard/login_trans.sign_up') }}</a></p>
                                                </div>
                                            </div>

                                            {{-- form Doctor --}}
                                            <div class="panel" id="doctor">
                                                <h2>الدخول دكتور</h2>
                                                <form method="POST" action="{{ route('login.doctor.store') }}">
                                                    @csrf
                                                    <div class="form-group">
                                                        <label>Email</label> <input  class="form-control" placeholder="Enter your email" type="email" name="email" :value="old('email')" required autofocus>
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Password</label> <input class="form-control" placeholder="Enter your password"   type="password"name="password" required autocomplete="current-password" >
                                                    </div><button type="submit" class="btn btn-main-primary btn-block">Sign In</button>
                                                    <div class="row row-xs">
                                                        <div class="col-sm-6">
                                                            <button class="btn btn-block"><i class="fab fa-facebook-f"></i> Signup with Facebook</button>
                                                        </div>
                                                        <div class="col-sm-6 mg-t-10 mg-sm-t-0">
                                                            <button class="btn btn-info btn-block"><i class="fab fa-twitter"></i> Signup with Twitter</button>
                                                        </div>
                                                    </div>
                                                </form>
                                                <div class="mt-5 main-signin-footer">
                                                    <p><a href="">Forgot password?</a></p>
                                                    <p>Don't have an account? <a href="{{ url('/' . $page='signup') }}">Create an Account</a></p>
                                                </div>
                                            </div>

                                            {{-- form Patient --}}
                                            <div class="panel" id="patient">
                                                <h2>دخول المريض</h2>
                                                <form method="POST" action="{{ route('login.patient.store') }}">
                                                    @csrf
                                                    <div class="form-group">
                                                        <label>Email</label>
                                                        <input class="form-control" placeholder="Enter your email" type="email" name="email" value="{{ old('email') }}" required autofocus>
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Password</label>
                                                        <input class="form-control" placeholder="Enter your password" type="password" name="password" required autocomplete="current-password">
                                                    </div>
                                                    <button type="submit" class="btn btn-main-primary btn-block">Sign In</button>
                                                </form>
                                                 <div class="mt-5 main-signin-footer">
                                                    <p><a href="">Forgot password?</a></p>
                                                    <p>Don't have an account? <a href="{{ url('/' . $page='signup') }}">Create an Account</a></p>
                                                </div>
                                            </div>

                                            {{-- form RayEmployee--}}
                                            <div class="panel" id="ray_employee">
                                                <h2>الدخول موظف اشعة</h2>
                                                <form method="POST" action="{{ route('login.RayEmployee.store') }}">
                                                    @csrf
                                                    <div class="form-group">
                                                        <label>Email</label> <input  class="form-control" placeholder="Enter your email" type="email" name="email" :value="old('email')" required autofocus>
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Password</label> <input class="form-control" placeholder="Enter your password"   type="password"name="password" required autocomplete="current-password" >
                                                    </div><button type="submit" class="btn btn-main-primary btn-block">Sign In</button>
                                                    <div class="row row-xs">
                                                        <div class="col-sm-6">
                                                            <button class="btn btn-block"><i class="fab fa-facebook-f"></i> Signup with Facebook</button>
                                                        </div>
                                                        <div class="col-sm-6 mg-t-10 mg-sm-t-0">
                                                            <button class="btn btn-info btn-block"><i class="fab fa-twitter"></i> Signup with Twitter</button>
                                                        </div>
                                                    </div>
                                                </form>
                                                <div class="mt-5 main-signin-footer">
                                                    <p><a href="">Forgot password?</a></p>
                                                    <p>Don't have an account? <a href="{{ url('/' . $page='signup') }}">Create an Account</a></p>
                                                </div>
                                            </div>

                                            {{--form laboratorie_employee--}}
                                            <div class="panel" id="laboratorie_employee">
                                                <h2>الدخول موظف مختبر</h2>
                                                <form method="POST" action="{{ route('login.laboratorie_employee') }}">
                                                    @csrf
                                                    <div class="form-group">
                                                        <label>Email</label> <input  class="form-control" placeholder="Enter your email" type="email" name="email" :value="old('email')" required autofocus>
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Password</label> <input class="form-control" placeholder="Enter your password"   type="password"name="password" required autocomplete="current-password" >
                                                    </div><button type="submit" class="btn btn-main-primary btn-block">Sign In</button>
                                                    <div class="row row-xs">
                                                        <div class="col-sm-6">
                                                            <button class="btn btn-block"><i class="fab fa-facebook-f"></i> Signup with Facebook</button>
                                                        </div>
                                                        <div class="col-sm-6 mg-t-10 mg-sm-t-0">
                                                            <button class="btn btn-info btn-block"><i class="fab fa-twitter"></i> Signup with Twitter</button>
                                                        </div>
                                                    </div>
                                                </form>
                                                <div class="mt-5 main-signin-footer">
                                                    <p><a href="">Forgot password?</a></p>
                                                    <p>Don't have an account? <a href="{{ url('/' . $page='signup') }}">Create an Account</a></p>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div><!-- End -->
                </div>
            </div><!-- End -->
        </div>
    </div>
@endsection
@section('js')


    <script>
        // valوهتاخد ال ID هتعمل ال   sectionChooserفي ال change لما اعمل
        $('#sectionChooser').change(function(){
            var myID = $(this).val();
            $('.panel').each(function(){
                myID === $(this).attr('id') ? $(this).show() : $(this).hide();
            });
        });
    </script>
@endsection
