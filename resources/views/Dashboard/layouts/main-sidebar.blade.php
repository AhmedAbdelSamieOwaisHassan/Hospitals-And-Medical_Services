<!-- main-sidebar -->
<div class="app-sidebar__overlay" data-toggle="sidebar"></div>
<aside class="app-sidebar sidebar-scroll">
    <div class="main-sidebar-header active">
        <a class="desktop-logo logo-light active" href="{{ url('/' ) }}"><img src="{{URL::asset('Dashboard/img/brand/logo-semiwhite.png')}}" class="main-logo" alt="logo"></a>
        <a class="desktop-logo logo-dark active" href="{{ url('/' ) }}"><img src="{{URL::asset('Dashboard/img/brand/favicon.png')}}" class="main-logo dark-theme" alt="logo"></a>
        <a class="logo-icon mobile-logo icon-light active" href="{{ url('/' ) }}"><img src="{{URL::asset('Dashboard/img/brand/favicon.png')}}" class="logo-icon" alt="logo"></a>
        <a class="logo-icon mobile-logo icon-dark active" href="{{ url('/' ) }}"><img src="{{URL::asset('Dashboard/img/brand/favicon.png')}}" class="logo-icon dark-theme" alt="logo"></a>
    </div>

    @if(\Auth::guard('admin')->check())
        @include('Dashboard.layouts.main-sidebar.admin-sidebar-main')
    @elseif(\Auth::guard('doctor')->check())
        @include('Dashboard.layouts.main-sidebar.doctor-sidebar-main')
    @elseif(config('auth.guards.ray_employee') && \Auth::guard('ray_employee')->check())
        @include('Dashboard.layouts.main-sidebar.ray_employee-sidebar-main')
    @elseif(config('auth.guards.laboratorie_employee') && \Auth::guard('laboratorie_employee')->check())
        @include('Dashboard.layouts.main-sidebar.laboratorie_employee-sidebar-main')
    @elseif(config('auth.guards.patient') && \Auth::guard('patient')->check())
        @include('Dashboard.layouts.main-sidebar.patient-sidebar-main')
    @elseif(\Auth::guard('web')->check())
        @include('Dashboard.layouts.main-sidebar.patient-sidebar-main')
    @endif

</aside>
<!-- main-sidebar -->
