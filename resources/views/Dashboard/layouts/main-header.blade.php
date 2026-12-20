<!-- main-header opened -->
<div class="sticky main-header side-header nav nav-item">
    <div class="container-fluid">
        <div class="main-header-left ">
            <div class="responsive-logo">
                <a href="{{ url('/') }}"><img src="{{URL::asset('Dashboard/img/brand/logo-semiwhite.png')}}"
                                                              class="logo-1" alt="logo"></a>
                <a href="{{ url('/') }}"><img src="{{URL::asset('Dashboard/img/brand/logo-semiwhite.png')}}"
                                                              class="dark-logo-1" alt="logo"></a>
                <a href="{{ url('/') }}"><img src="{{URL::asset('Dashboard/img/brand/favicon.png')}}"
                                                              class="logo-2" alt="logo"></a>
                <a href="{{ url('/') }}"><img src="{{URL::asset('Dashboard/img/brand/favicon.png')}}"
                                                              class="dark-logo-2" alt="logo"></a>
            </div>
            <div class="app-sidebar__toggle" data-toggle="sidebar">
                <a class="open-toggle" href="#"><i class="header-icon fe fe-align-left"></i></a>
                <a class="close-toggle" href="#"><i class="header-icons fe fe-x"></i></a>
            </div>
            <div class="mr-3 main-header-center d-sm-none d-md-none d-lg-block">
                <input class="form-control" placeholder="Search for anything..." type="search">
                <button class="btn"><i class="fas fa-search d-none d-md-block"></i></button>
            </div>
        </div>
        <div class="main-header-right">
            <ul class="nav">
                <li class="">
                    <div class="dropdown nav-itemd-none d-md-flex">
                        <a href="#" class="pl-0 d-flex nav-item nav-link country-flag1" data-toggle="dropdown"
                           aria-expanded="false">
                            @if (App::getLocale() == 'ar')
                                <span class="mr-0 bg-transparent avatar country-Flag align-self-center"><img
                                        src="{{URL::asset('Dashboard/img/flags/egypt_flag.jpg')}}" alt="img"></span>
                                <strong
                                    class="my-auto ml-2 mr-2">{{ LaravelLocalization::getCurrentLocaleName() }}</strong>
                            @else
                                <span class="mr-0 bg-transparent avatar country-Flag align-self-center"><img
                                        src="{{URL::asset('Dashboard/img/flags/us_flag.jpg')}}" alt="img"></span>
                                <strong
                                    class="my-auto ml-2 mr-2">{{ LaravelLocalization::getCurrentLocaleName() }}</strong>
                            @endif
                            <div class="my-auto">
                            </div>
                        </a>
                        <div class="dropdown-menu dropdown-menu-left dropdown-menu-arrow" x-placement="bottom-end">
                            @foreach(LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
                                <a class="dropdown-item" rel="alternate" hreflang="{{ $localeCode }}"
                                   href="{{ LaravelLocalization::getLocalizedURL($localeCode, null, [], true) }}">
                                    @if($properties['native'] == "English")
                                        <i class="flag-icon flag-icon-us"></i>
                                    @elseif($properties['native'] == "العربية")
                                        <i class="flag-icon flag-icon-eg"></i>
                                    @endif
                                    {{ $properties['native'] }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                </li>
            </ul>
            <div class="ml-auto nav nav-item navbar-nav-right">
                <div class="nav-link" id="bs-example-navbar-collapse-1">
                    <form class="navbar-form" role="search">
                        <div class="input-group">
                            <input type="text" class="form-control" placeholder="Search">
                            <span class="input-group-btn">
											<button type="reset" class="btn btn-default">
												<i class="fas fa-times"></i>
											</button>
											<button type="submit" class="btn btn-default nav-link resp-btn">
												<svg xmlns="http://www.w3.org/2000/svg" class="header-icon-svgs"
                                                     viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                     stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                     class="feather feather-search"><circle cx="11" cy="11"
                                                                                            r="8"></circle><line x1="21"
                                                                                                                 y1="21"
                                                                                                                 x2="16.65"
                                                                                                                 y2="16.65"></line></svg>
											</button>
										</span>
                        </div>
                    </form>
                </div>
                <div class="dropdown nav-item main-header-message ">
                    <a class="new nav-link" href="#">
                        <svg xmlns="http://www.w3.org/2000/svg" class="header-icon-svgs" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                             class="feather feather-mail">
                            <path
                                d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                            <polyline points="22,6 12,13 2,6"></polyline>
                        </svg>
                        <span class=" pulse-danger"></span></a>
                    <div class="dropdown-menu">
                        <div class="text-right menu-header-content bg-primary">
                            <div class="d-flex">
                                <h6 class="mb-1 text-white dropdown-title tx-15 font-weight-semibold">Messages</h6>
                                <span
                                    class="float-left my-auto mr-auto badge badge-pill badge-warning">Mark All Read</span>
                            </div>
                            <p class="pb-0 mb-0 text-white dropdown-title-text subtext op-6 tx-12 ">You have 4 unread
                                messages</p>
                        </div>
                        <div class="main-message-list chat-scroll">
                            <a href="#" class="p-3 d-flex border-bottom">
                                <div class=" drop-img cover-image"
                                     data-image-src="{{URL::asset('Dashboard/img/faces/3.jpg')}}">
                                    <span class="avatar-status bg-teal"></span>
                                </div>
                                <div class="wd-90p">
                                    <div class="d-flex">
                                        <h5 class="mb-1 name">Petey Cruiser</h5>
                                    </div>
                                    <p class="mb-0 desc">I'm sorry but i'm not sure how to help you with that......</p>
                                    <p class="float-right mt-2 mb-0 mr-2 text-left time">Mar 15 3:55 PM</p>
                                </div>
                            </a>
                            <a href="#" class="p-3 d-flex border-bottom">
                                <div class="drop-img cover-image"
                                     data-image-src="{{URL::asset('Dashboard/img/faces/2.jpg')}}">
                                    <span class="avatar-status bg-teal"></span>
                                </div>
                                <div class="wd-90p">
                                    <div class="d-flex">
                                        <h5 class="mb-1 name">Jimmy Changa</h5>
                                    </div>
                                    <p class="mb-0 desc">All set ! Now, time to get to you now......</p>
                                    <p class="float-right mt-2 mb-0 mr-2 text-left time">Mar 06 01:12 AM</p>
                                </div>
                            </a>
                            <a href="#" class="p-3 d-flex border-bottom">
                                <div class="drop-img cover-image"
                                     data-image-src="{{URL::asset('Dashboard/img/faces/9.jpg')}}">
                                    <span class="avatar-status bg-teal"></span>
                                </div>
                                <div class="wd-90p">
                                    <div class="d-flex">
                                        <h5 class="mb-1 name">Graham Cracker</h5>
                                    </div>
                                    <p class="mb-0 desc">Are you ready to pickup your Delivery...</p>
                                    <p class="float-right mt-2 mb-0 mr-2 text-left time">Feb 25 10:35 AM</p>
                                </div>
                            </a>
                            <a href="#" class="p-3 d-flex border-bottom">
                                <div class="drop-img cover-image"
                                     data-image-src="{{URL::asset('Dashboard/img/faces/12.jpg')}}">
                                    <span class="avatar-status bg-teal"></span>
                                </div>
                                <div class="wd-90p">
                                    <div class="d-flex">
                                        <h5 class="mb-1 name">Donatella Nobatti</h5>
                                    </div>
                                    <p class="mb-0 desc">Here are some products ...</p>
                                    <p class="float-right mt-2 mb-0 mr-2 text-left time">Feb 12 05:12 PM</p>
                                </div>
                            </a>
                            <a href="#" class="p-3 d-flex border-bottom">
                                <div class="drop-img cover-image"
                                     data-image-src="{{URL::asset('Dashboard/img/faces/5.jpg')}}">
                                    <span class="avatar-status bg-teal"></span>
                                </div>
                                <div class="wd-90p">
                                    <div class="d-flex">
                                        <h5 class="mb-1 name">Anne Fibbiyon</h5>
                                    </div>
                                    <p class="mb-0 desc">I'm sorry but i'm not sure how...</p>
                                    <p class="float-right mt-2 mb-0 mr-2 text-left time">Jan 29 03:16 PM</p>
                                </div>
                            </a>
                        </div>
                        <div class="text-center dropdown-footer">
                            <a href="text-center">VIEW ALL</a>
                        </div>
                    </div>
                </div>
                <div class="dropdown nav-item main-header-notification">
                    <a class="new nav-link" href="#">
                        <svg xmlns="http://www.w3.org/2000/svg" class="header-icon-svgs" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                             class="feather feather-bell">
                            <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                            <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                        </svg>
                        <span class=" pulse"></span></a>
                    <div class="dropdown-menu dropdown-notifications">
                        <div class="text-right menu-header-content bg-primary">
                            <div class="d-flex">
                                <h6 class="mb-1 text-white dropdown-title tx-15 font-weight-semibold">الاشعارات</h6>
                                <span
                                    class="float-left my-auto mr-auto badge badge-pill badge-warning">Mark All Read</span>
                            </div>
                            <p data-count="{{App\Models\Notification::CountNotification(auth()->user()->id)->count()}}" class="pb-0 mb-0 text-white dropdown-title-text subtext op-6 tx-12 notif-count">{{App\Models\Notification::CountNotification(auth()->user()->id)->count()}}</p>
                        </div>
                        <div class="main-notification-list Notification-scroll">

                            <div class="new_message">
                            <a class="p-3 d-flex border-bottom" href="#">
                                <div class="notifyimg bg-pink">
                                    <i class="text-white la la-file-alt"></i>
                                </div>
                                <div class="mr-3">
                                    <h4 class="mb-1 notification-label"></h4>
                                    <div class="notification-subtext"></div>
                                </div>
                                <div class="mr-auto">
                                    <i class="text-left las la-angle-left text-muted"></i>
                                </div>
                            </a>
                            </div>
@foreach (App\Models\Notification::where('user_id',auth()->user()->id)->where('reader_status',0)->get() as $notification )


                            <a class="p-3 d-flex border-bottom" href="#">
                                <div class="notifyimg bg-pink">
                                    <i class="text-white la la-file-alt"></i>
                                </div>
                                <div class="mr-3">
                                    <h5 class="mb-1 notification-label">{{$notification->message}}</h5>
                                    <div class="notification-subtext">{{$notification->created_at}}</div>
                                </div>
                                <div class="mr-auto">
                                    <i class="text-left las la-angle-left text-muted"></i>
                                </div>
                            </a>
                            @endforeach

                        </div>
                        <div class="dropdown-footer">
                            <a href="">VIEW ALL</a>
                        </div>
                    </div>
                </div>
                <div class="nav-item full-screen fullscreen-button">
                    <a class="new nav-link full-screen-link" href="#">
                        <svg xmlns="http://www.w3.org/2000/svg" class="header-icon-svgs" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                             class="feather feather-maximize">
                            <path
                                d="M8 3H5a2 2 0 0 0-2 2v3m18 0V5a2 2 0 0 0-2-2h-3m0 18h3a2 2 0 0 0 2-2v-3M3 16v3a2 2 0 0 0 2 2h3"></path>
                        </svg>
                    </a>
                </div>
                <div class="dropdown main-profile-menu nav nav-item nav-link">
                    <a class="profile-user d-flex" href=""><img alt="User profile"
                                                                src="{{URL::asset('Dashboard/img/faces/user-profile.jpg')}}"></a>
                    <div class="dropdown-menu">
                        <div class="p-3 main-header-profile bg-primary">
                            <div class="d-flex wd-100p">
                                <div class="main-img-user"><img alt="User profile" src="{{URL::asset('Dashboard/img/faces/user-profile.jpg')}}"
                                                                class=""></div>
                                <div class="my-auto mr-3">
                                    <h6>{{auth()->user()->name}}</h6><span>{{auth()->user()->email}}</span>
                                </div>
                            </div>
                        </div>
                        <a class="dropdown-item" href=""><i class="bx bx-user-circle"></i>الملف الشخصي</a>
                        <a class="dropdown-item" href=""><i class="bx bx-cog"></i>تعديل الملف الشخصي</a>
                        @if(auth('admin')->check())
                            <form method="POST" action="{{ route('logout.admin') }}">
                                @elseif(auth('web')->check())
                                    <form method="POST" action="{{ route('logout') }}">
                                        @elseif(auth('doctor')->check())
                                            <form method="POST" action="{{ route('logout.doctor') }}">
                                                @elseif(auth('ray_employee')->check())
                                                    <form method="POST" action="{{ route('logout.ray_employee') }}">
                                                        @elseif(auth('laboratorie_employee')->check())
                                                            <form method="POST"
                                                                  action="{{ route('logout.laboratorie_employee') }}">
                                                                @else
                                                                    <form method="POST"
                                                                          action="{{ route('logout.patient') }}">
                                                                        @endif
                                                                        @csrf
                                                                        <a class="dropdown-item" href="#"
                                                                           onclick="event.preventDefault();
                                        this.closest('form').submit();"><i class="bx bx-log-out"></i>تسجيل الخروج</a>
                                                                    </form>

                    </div>
                </div>
                <div class="dropdown main-header-message right-toggle">
                    <a class="pr-0 nav-link" data-toggle="sidebar-left" data-target=".sidebar-left">
                        <svg xmlns="http://www.w3.org/2000/svg" class="header-icon-svgs" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                             class="feather feather-menu">
                            <line x1="3" y1="12" x2="21" y2="12"></line>
                            <line x1="3" y1="6" x2="21" y2="6"></line>
                            <line x1="3" y1="18" x2="21" y2="18"></line>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
{{-- <script src="//cdnjs.cloudflare.com/ajax/libs/jquery/2.1.4/jquery.min.js"></script> --}}
<script src="https://code.jquery.com/jquery-3.5.1.min.js" integrity="sha256-9/aliU8dGd2tb6OSsuzixeV4y/faTqgFtohetphbbj0=" crossorigin="anonymous"></script>

{{-- vite('resources/js/bootstrap.js') --}}
@vite('resources/js/app.js')
<script>
    var notificationsWrapper   = $('.dropdown-notifications');
    var notificationsCountElem = notificationsWrapper.find('p[data-count]');
    var notificationsCount  = parseInt(notificationsCountElem.data('count'));

    var new_message = notificationsWrapper.find('.new_message');
    var notifications = new_message.find('h4.notification-label');
    // علشان يخفي الرسالة الجديدة في البداية لو مفيش رسالة جديدة
    new_message.hide();

    function showInvoiceNotification(data) {
        var newNotificationHtml = `
       <h4 class="mb-1 notification-label">`+data.message+data.patient+`</h4>
       <div class="notification-subtext">`+data.created_at+`</div>`;
        new_message.show();
        notifications.html(newNotificationHtml);
        notificationsCount = data.count === undefined
            ? notificationsCount + 1
            : Number(data.count);
        notificationsCountElem.attr('data-count', notificationsCount);
        notificationsWrapper.find('.notif-count').text(notificationsCount);
        notificationsWrapper.show();
    }

    @if (auth('doctor')->check())
        window.addEventListener('load', function () {
            if (!window.Echo) {
                console.error('Laravel Echo did not load.');
                return;
            }
    window.Echo.private('create-invoice.{{ auth()->user()->id }}').listen('.create-invoice', showInvoiceNotification);
            // window.Echo.private('create-invoice.{{ auth('doctor')->id() }}').listen('.create-invoice', showInvoiceNotification);
        });
    @endif
    window.addEventListener('invoice-notification-created', function (event) {
        showInvoiceNotification(event.detail);
    });


                    //     // Enable pusher logging - don't include this in production
                    // Pusher.logToConsole = true;

                    // var pusher = new Pusher('bbbd7edcbaf694e6c909', {
                    // cluster: 'mt1'
                    // });
                    // var channel = pusher.subscribe('my-channel');
                    //     channel.bind('my-event', function(data) {
                    //     alert(JSON.stringify(data.patient_id));
                    //     });

</script>




<!-- /main-header -->
