<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"
    class="layout-navbar-fixed layout-compact layout-menu-fixed" dir="ltr" data-theme="theme-default"
    data-template="vertical-menu-template" theme-style="dark" data-assets-path="{{ asset('assets') }}/">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name') }}</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap"
        rel="stylesheet" />

    <!-- Icons. Uncomment required icon fonts -->
    <link rel="stylesheet" href="{{ asset('assets/vendor/fonts/boxicons.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/ladda/ladda.css') }}" />
    <script src="{{ asset('assets/vendor/libs/ladda/spin.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/ladda/ladda.js') }}"></script>
    <!-- Core CSS -->
    <link rel="stylesheet" href="{{ asset('assets/vendor/css/core.css') }}" class="template-customizer-core-css" />
    <link rel="stylesheet" href="{{ asset('assets/css/demo.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/css/theme-bordered.css') }}" class="template-customizer-theme-css" />

    <!-- Vendors CSS -->
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css') }}" />

    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/apex-charts/apex-charts.css') }}" />
    <link href="{{ asset('assets/css/file_viewer.css') }}" rel="stylesheet">
    @include('partials/common/css');
    <!-- style conetnt -->
    @yield('style_content')
    <style>
        ul.menu-sub .menu-sub {
            padding-left: 10px;
        }
        .menu-vertical .menu-sub .menu-sub .menu-link {
            padding-left: 2.8rem;
        }
        .table th {
            text-transform: uppercase;
            font-size: .8125rem;
            letter-spacing: .2px;
            padding-block: 1rem;
            font-weight: bold;
        }
    </style>
    <!-- Page CSS -->

    <!-- Helpers -->
    <script src="{{ asset('assets/vendor/js/helpers.js') }}"></script>

    <!--! Template customizer & Theme config files MUST be included after core stylesheets and helpers.js in the <head> section -->
    <!--? Config:  Mandatory theme config file contain global vars & default theme options, Set your preferred theme option in this file.  -->
    <script src="{{ asset('assets/js/config.js') }}"></script>
</head>

<body>
    @php 
        $login_user = Auth::guard('merchant')->user(); 
        $business_details = \App\Models\MerchantBusinessDetail::where('merchant_id',$login_user->id)->first();
    @endphp
    @php
        $menus = [
            [
                'name' => 'Dashboard',
                'icon' => 'bxs-dashboard',
                'slag' => url('merchant'),
                'child' => array()
            ],[
                'name' => 'Passbook',
                'icon' => 'bx-list-minus',
                'slag' => url('merchant/wallet/transactions'),
                'child' => array()
            ],[
                'name' => 'Pay-in Transaction',
                'icon' => 'bx-list-minus',
                'slag' => url('merchant/payout/transactions'),
                'child' => array()
            ],[
                'name' => 'Topup Requests',
                'icon' => 'bx-list-minus',
                'slag' => url('merchant/topup_request_list'),
                'child' => array()
            ],[
                'name' => 'IP Request',
                'icon' => 'bx-list-minus',
                'slag' => url('merchant/ip_request'),
                'child' => array()
            ],
            [
                'name' => 'Pay-in',
                'icon' => 'bx-credit-card',
                'slag' => '#',
                'child' => [
                    [
                        'name' => 'Transactions',
                        'icon' => 'bx-list-ul',
                        'slag' => route('merchant.payin.index'),
                        'child' => array()
                    ] 
                ]
            ],
            [
                'name' => 'Notification',
                'icon' => 'bx-bell',
                'slag' => url('merchant/notifications'),
                'child' => array()
            ]
        ];
        $slagValues = \App\Helpers\Common::getSlags($menus, $level = 3);
        if(!Session()->has('merchant_active_menu')) {
            Session()->put('merchant_active_menu', url('merchant'));
        }
        if(in_array(url()->current(), $slagValues)) {
            Session()->put('merchant_active_menu', url()->current());
        }
    @endphp
    <!-- Layout wrapper -->
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">
            <!-- Menu -->

            <aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
                <div class="app-brand demo">
                    <a href="{{ url('merchant') }}" class="app-brand-link">
                        <span class="app-brand-logo demo">
                            <div class="avatar">
                                <span class="avatar-initial rounded-circle bg-label-danger">
                                    @if($business_details)
                                        {{ $business_details->company_name[0] }}
                                    @else 
                                        {{ $login_user->name[0] }}
                                    @endif
                                </span>
                                <img src="" alt="" class="w-px-40 h-auto rounded-circle">
                            </div>
                        </span>
                        <span class="app-brand-text demo menu-text fw-bold ms-2">
                            @if($business_details)
                                {{ $business_details->company_name }}
                            @else 
                                {{ $login_user->name[0] }}
                            @endif
                        </span>
                    </a>
                    <a href="javascript:void(0);"
                        class="layout-menu-toggle menu-link text-large ms-auto">
                        <i class="bx bx-chevron-left bx-sm align-middle"></i>
                    </a>
                </div>
                <div class="menu-inner-shadow"></div>
                <ul class="menu-inner py-1">
                    {{-- <li class="menu-item active">
                        <a href="{{ url('merchant') }}" class="menu-link" >
                            <i class="menu-icon tf-icons bx bxs-dashboard"></i>
                            <div data-i18n="Dashboard">Dashboard</div>
                        </a>
                    </li>
                    <li class="menu-item">
                        <a href="{{ url('merchant/transactions/list') }}" class="menu-link">
                            <i class="menu-icon tf-icons bx bx-list-minus"></i>
                            <div data-i18n="Transactions">Transactions Statement</div>
                        </a>
                    </li>
                    <li class="menu-item">
                        <a href="{{ url('merchant/wallet/transactions') }}" class="menu-link">
                            <i class="menu-icon tf-icons bx bx-list-minus"></i>
                            <div data-i18n="Wallet Transactions">Wallet Statement</div>
                        </a>
                    </li>
                    <li class="menu-item">
                        <a href="{{ url('merchant/topup_request_list') }}" class="menu-link">
                            <i class="menu-icon tf-icons bx bx-list-minus"></i>
                            <div data-i18n="topup_request_list">Topup Requests</div>
                        </a>
                    </li>
                    <li class="menu-item">
                        <a href="{{ url('merchant/ip_request') }}" class="menu-link">
                            <i class="menu-icon tf-icons bx bx-list-minus"></i>
                            <div data-i18n="IP Request">IP Request</div>
                        </a>
                    </li> --}}
                    @foreach ($menus as $level1)
                        @if(empty($level1['child']))
                            <li class="menu-item {{ Session()->get('merchant_active_menu') == $level1['slag'] ? 'active' : '' }}" {{Session()->get('active_menu')}}>
                                <a href="{{ url($level1['slag']) }}" class="menu-link">
                                    <i class="menu-icon tf-icons bx {{$level1['icon']}}"></i>
                                    <div data-i18n="{{ $level1['name'] }}">{{ $level1['name'] }}</div>
                                </a>
                            </li>
                        @else
                            <li class="menu-item">
                                <a href="javascript:void(0);" class="menu-link menu-toggle">
                                    <i class="menu-icon tf-icons bx {{$level1['icon']}}"></i>
                                    <div data-i18n="{{ $level1['name'] }}">{{ $level1['name'] }}</div>
                                </a>
                                <ul class="menu-sub">
                                    @foreach ($level1['child'] as $level2)
                                        @if(empty($level2['child']))
                                            <li class="menu-item {{ Session()->get('merchant_active_menu') == $level2['slag'] ? 'active' : '' }}">
                                                <a href="{{ url($level2['slag']) }}" class="menu-link">
                                                    <div data-i18n="{{ $level2['name'] }}">{{ $level2['name'] }}</div>
                                                </a>
                                            </li>
                                        @else
                                            <li class="menu-item">
                                                <a href="javascript:void(0);" class="menu-link menu-toggle">
                                                    <div class="text-truncate" data-i18n="{{ $level2['name']}}">{{ $level2['name']}}</div>
                                                </a>
                                                <ul class="menu-sub">
                                                    @foreach ($level2['child'] as $level3)
                                                        <li class="menu-item {{ Session()->get('merchant_active_menu') == $level3['slag'] ? 'active' : '' }}">
                                                            <a href="{{ url($level3['slag']) }}" class="menu-link">
                                                                <div class="text-truncate" data-i18n="Role">{{ $level3['name'] }}</div>
                                                            </a>
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            </li>
                                        @endif
                                    @endforeach
                                </ul>
                            </li>
                        @endif
                    @endforeach
                </ul>
            </aside>
            <!-- / Menu -->

            <!-- Layout container -->
            <div class="layout-page">
                <!-- Navbar -->

                <nav class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme"
                    id="layout-navbar">
                    <div class="layout-menu-toggle navbar-nav align-items-xl-center me-3 me-xl-0 d-xl-none ">
                        <a class="nav-item nav-link px-0 me-xl-4" href="javascript:void(0)">
                            <i class="bx bx-menu bx-sm"></i>
                        </a>
                    </div>
                    <div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse">
                        <!-- Search -->
                        {{-- <div class="navbar-nav align-items-center">
                            <div class="nav-item d-flex align-items-center">
                                <i class="bx bx-search fs-4 lh-0"></i>
                                <input type="text" class="form-control border-0 shadow-none"
                                    placeholder="Search..." aria-label="Search...">
                            </div>
                        </div> --}}
                        <!-- /Search -->
                        <ul class="navbar-nav flex-row align-items-center ms-auto">
                            <!-- Notification -->
                            @php 
                                $notifications = \App\Models\Notifications::where('group', 'merchant')->where('user_id', $login_user->id)->where('is_read', 0 )->orderBy('id', 'DESC')->get();
                            @endphp
                            <li><i class="bx fs-5 bx-wallet"></i> &#8377; {{ Auth::guard('merchant')->user()->balance }} |</li>
                            <li class="nav-item dropdown-notifications navbar-dropdown dropdown me-3 me-xl-1">
                                <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);"
                                    data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="true">
                                    <i class="bx bx-bell bx-sm"></i>
                                    <span class="badge bg-danger rounded-pill badge-notifications" id="notification-count">{{$notifications->count() ?? 0}}</span>
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end py-0" data-bs-popper="static">
                                    <li class="dropdown-menu-header border-bottom">
                                        <div class="dropdown-header d-flex align-items-center py-3">
                                            <h5 class="text-body mb-0 me-auto">Notification</h5>
                                            <a href="javascript:void(0)" class="dropdown-notifications-all text-body"
                                                data-bs-toggle="tooltip" data-bs-placement="top"
                                                aria-label="Mark all as read"
                                                data-bs-original-title="Mark all as read"><i
                                                    class="bx fs-4 bx-envelope-open"></i></a>
                                        </div>
                                    </li>
                                    <li class="dropdown-notifications-list scrollable-container">
                                        <ul class="list-group list-group-flush" id="notifications-lists">
                                            
                                            @if(!$notifications->isEmpty())
                                                @foreach($notifications as $notification)
                                                    <li class="list-group-item list-group-item-action dropdown-notifications-item" data-ref_id="{{$notification->ref_id}}" data-title="{{$notification->title}}">
                                                        <div class="d-flex">
                                                            <div class="flex-grow-1">
                                                                <h6 class="mb-1">{{$notification->title}}</h6>
                                                                <p class="mb-0">{!!$notification->message!!}</p>
                                                                <small class="text-muted">{{ \Carbon\Carbon::parse($notification->created_at)->diffForHumans();}}</small>
                                                            </div>
                                                            <div class="flex-shrink-0 dropdown-notifications-actions">
                                                                <a href="javascript:void(0)" class="dropdown-notifications-archive" data-id="{{$notification->id}}"><span class="bx bx-x"></span></a>
                                                            </div>
                                                        </div>
                                                    </li>
                                                @endforeach
                                            @else
                                                <li class="dropdown-menu-footer border-top p-3" id="notifications-empty">
                                                    <div class="text-center text-info text-uppercase w-100">Notifications Empty</div>
                                                </li>
                                            @endif
                                        </ul>
                                    </li> 
                                    <li class="dropdown-menu-footer border-top p-3" id="notifications-view-all">
                                        <a href="{{url('merchant/notifications')}}" class="btn btn-primary text-uppercase w-100">view all
                                            notifications</a>
                                    </li>
                                </ul>
                            </li>
                            <!--/ Notification -->
                            <!-- User -->
                            <li class="nav-item navbar-dropdown dropdown-user dropdown">
                                <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);"
                                    data-bs-toggle="dropdown">
                                    <div class="avatar avatar-online">
                                        <img src="{{ asset('assets/img/avatars/1.png') }}" alt=""
                                            class="w-px-40 h-auto rounded-circle">
                                    </div>
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li>
                                        <span class="dropdown-item">
                                            <div class="d-flex">
                                                <div class="flex-shrink-0 me-3">
                                                    <div class="avatar avatar-online">
                                                        <img src="{{ asset('assets/img/avatars/1.png') }}"
                                                            alt="" class="w-px-40 h-auto rounded-circle">
                                                    </div>
                                                </div>
                                                <div class="flex-grow-1">
                                                    <span class="fw-medium d-block">
                                                        @if($business_details)
                                                            {{ $business_details->company_name }}
                                                        @else 
                                                            {{ $login_user->name }}
                                                        @endif
                                                    </span>
                                                </div>
                                            </div>
                                        </span>
                                    </li>
                                    <li>
                                        <div class="dropdown-divider"></div>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{url('merchant/profile')}}">
                                            <i class="bx bx-user me-2"></i>
                                            <span class="align-middle">My Profile</span>
                                        </a>
                                    </li>
                                    {{-- <li>
                                        <a class="dropdown-item" href="pages-account-settings-account.html">
                                            <i class="bx bx-cog me-2"></i>
                                            <span class="align-middle">Settings</span>
                                        </a>
                                    </li> --}}
                                    {{-- <li>
                                        <a class="dropdown-item" href="pages-account-settings-billing.html">
                                            <span class="d-flex align-items-center align-middle">
                                                <i class="flex-shrink-0 bx bx-credit-card me-2"></i>
                                                <span class="flex-grow-1 align-middle">Billing</span>
                                                <span
                                                    class="flex-shrink-0 badge badge-center rounded-pill bg-danger w-px-20 h-px-20">4</span>
                                            </span>
                                        </a>
                                    </li> --}}
                                    <li>
                                        <div class="dropdown-divider"></div>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{ url('merchant/logout') }}">
                                            <i class="bx bx-power-off me-2"></i>
                                            <span class="align-middle">Log Out</span>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                            <!--/ User -->
                        </ul>
                    </div>


                    <!-- Search Small Screens -->
                    <div class="navbar-search-wrapper search-input-wrapper d-none">
                        <span class="twitter-typeahead" style="position: relative; display: inline-block;"><input
                                type="text" class="form-control search-input container-xxl border-0 tt-input"
                                placeholder="Search..." aria-label="Search..." autocomplete="off" spellcheck="false"
                                dir="auto" style="position: relative; vertical-align: top;">
                            <pre aria-hidden="true"
                                style="position: absolute; visibility: hidden; white-space: pre; font-family: &quot;Public Sans&quot;, -apple-system, BlinkMacSystemFont, &quot;Segoe UI&quot;, Oxygen, Ubuntu, Cantarell, &quot;Fira Sans&quot;, &quot;Droid Sans&quot;, &quot;Helvetica Neue&quot;, sans-serif; font-size: 15px; font-style: normal; font-variant: normal; font-weight: 400; word-spacing: 0px; letter-spacing: 0px; text-indent: 0px; text-rendering: auto; text-transform: none;"></pre>
                            <div class="tt-menu navbar-search-suggestion ps"
                                style="position: absolute; top: 100%; left: 0px; z-index: 100; display: none;">
                                <div class="tt-dataset tt-dataset-pages"></div>
                                <div class="tt-dataset tt-dataset-files"></div>
                                <div class="tt-dataset tt-dataset-members"></div>
                                <div class="ps__rail-x" style="left: 0px; bottom: 0px;">
                                    <div class="ps__thumb-x" tabindex="0" style="left: 0px; width: 0px;"></div>
                                </div>
                                <div class="ps__rail-y" style="top: 0px; right: 0px;">
                                    <div class="ps__thumb-y" tabindex="0" style="top: 0px; height: 0px;"></div>
                                </div>
                            </div>
                        </span>
                        <i class="bx bx-x bx-sm search-toggler cursor-pointer"></i>
                    </div>


                </nav>

                <!-- / Navbar -->

                <!-- Content wrapper -->
                <div class="content-wrapper">
                    <!-- Content -->

                    <div class="container-xxl flex-grow-1 container-p-y">
                        @yield('body_content')
                    </div>
                    <!-- / Content -->

                    <!-- Footer -->
                    <footer class="content-footer footer bg-footer-theme">
                        <div class="container-xxl d-flex flex-wrap justify-content-end py-2 flex-md-row flex-column">
                            <div class="mb-2 mb-md-0">
                                {{ config('app.name') }} ©
                                <script>
                                    document.write(new Date().getFullYear());
                                </script>
                            </div>
                        </div>
                    </footer>
                    <!-- / Footer -->

                    <div class="content-backdrop fade"></div>
                </div>
                <!-- Content wrapper -->
            </div>
            <!-- / Layout page -->
        </div>

        <!-- Overlay -->
        <div class="layout-overlay layout-menu-toggle"></div>
    </div>
    <div id="toastContainer" class="position-fixed top-0 end-0 p-3" style="z-index: 1090;">
        <div id="response_toast" class="bs-toast toast align-items-center text-white border-0" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="bs-toast toast-body" id="toastMessage">
                <!-- -->
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
        </div>
    </div>
    <!-- Core JS -->
    <!-- build:js assets/vendor/js/core.js') }} -->
    <script src="{{ asset('assets/vendor/libs/jquery/jquery.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/popper/popper.js') }}"></script>
    <script src="{{ asset('assets/vendor/js/bootstrap.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js') }}"></script>
    <script src="{{ asset('assets/vendor/js/menu.js') }}"></script>
    <script src="{{ asset('assets/js/file_viewer.js')}}"></script>
    @include('partials/common/js');
    <script>
        let laddaButton1,laddaButton2;
        if($('.ladda-button').length) {
            Ladda.bind('.ladda-button');
            // Example for manual control
            laddaButton1 = Ladda.create(document.querySelector('.ladda-button'));
        }
        if($('.ladda-button-auto-close').length) {
            laddaButton2 = Ladda.create(document.querySelector('.ladda-button-auto-close'));
            document.querySelector('.ladda-button-auto-close').addEventListener('click', () => {
                Ladda.bind('.ladda-button-auto-close');
                laddaButton2.start(); // Start the spinner
                setTimeout(() => laddaButton2.stop(), 2000); // Stop the spinner after 3 seconds
            });
        }
        
        $(document).ready(function() {
            $(".menu-item.active").parents('.menu-item').addClass("open active");
            // Import Ladda if installed via npm or yarn
        });
        (() => {
            'use strict'

            // Fetch all the forms we want to apply custom Bootstrap validation styles to
            const forms = document.querySelectorAll('.needs-validation')

            // Loop over them and prevent submission
            Array.from(forms).forEach(form => {
                form.addEventListener('submit', event => {
                if (!form.checkValidity()) {
                    event.preventDefault()
                    event.stopPropagation()
                }

                form.classList.add('was-validated')
                }, false)
            })
        })();
        $(document).ready(function() {
            var status = "{{session('p')}}";
            var toastElement = $('#response_toast');
            var toastMessage = "{{session('message')}}";
            var toast = new bootstrap.Toast(toastElement, {
                delay: 5000
        });
        if(status == 'success') {
            toastElement.addClass('bg-success').removeClass('bg-warning bg-danger');
            } else if(status == "warning") {
                toastElement.addClass('bg-warning').removeClass('bg-success bg-danger');
            } else {
                toastElement.addClass('bg-danger').removeClass('bg-warning bg-success');
            }
            $('#toastMessage').text(toastMessage);
            if(status) {
                toast.show();
            }
        });
        function alert_toast(message, status = 'success') {
            var toastElement = $('#response_toast');
            var toastMessage = message;
            var toast = new bootstrap.Toast(toastElement, {
                delay: 5000
            });
            if(status == 'success') {
                toastElement.addClass('bg-success').removeClass('bg-warning bg-danger');
            } else if(status == "warning") {
                toastElement.addClass('bg-warning').removeClass('bg-success bg-danger');
            } else {
                toastElement.addClass('bg-danger').removeClass('bg-warning bg-success');
            }
            $('#toastMessage').text(toastMessage);
            if(status) {
                toast.show();
            }
        }
        $(".delete_action_btn").click(function(event) {
            const Form = $(this).closest('form');
            event.preventDefault();
            Swal.fire({
                title: "Are you sure?",
                text: "You won't be able to revert this!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Yes, delete it!"
                }).then((result) => {
                if (result.isConfirmed) {
                    Form.submit();
                }
            });

        });
        $(".reject_action_btn").click(function(event) {
            const Form = $(this).closest('form');
            event.preventDefault();
            Swal.fire({
                title: "Are you sure?",
                text: "You won't be able to revert this!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Yes, reject it!"
                }).then((result) => {
                if (result.isConfirmed) {
                    Form.submit();
                }
            });

        });
    </script>
    <script src="https://js.pusher.com/8.4.0/pusher.min.js"></script>
    <script>
        // Enable pusher logging - don't include this in production
        var userId = "{{ auth()->guard('merchant')->user()->id }}";
        Pusher.logToConsole = true;

        var pusher = new Pusher("{{ env('PUSHER_APP_KEY') }}", {
            cluster: "{{ env('PUSHER_APP_CLUSTER') }}",
            authEndpoint: '/broadcasting/auth',
            auth: {
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            }
        });

        // var payout_channel = pusher.subscribe("payout-channel"); 
        var notification_channel = pusher.subscribe('private-merchant.' + userId);
        notification_channel.bind('notification', function(data) {
            var html = `<li class="list-group-item list-group-item-action dropdown-notifications-item">
                <div class="d-flex">
                    <div class="flex-grow-1">
                        <h6 class="mb-1">${data.title}</h6>
                        <p class="mb-0">${data.message}</p>
                        <small class="text-muted">${data.at}</small>
                    </div>
                    <div class="flex-shrink-0 dropdown-notifications-actions">
                        <a href="javascript:void(0)" class="dropdown-notifications-archive" data-id="${data.id}"><span class="bx bx-x"></span></a>
                    </div>
                </div>
            </li>`;
            if($("#notifications-empty").length) 
            $("#notifications-empty").remove();
            $('#notifications-lists').prepend(html);
            var count = parseInt($("#notification-count").text());
            $("#notification-count").html(count+1);
        });

        $("#notifications-lists").on('click', '.dropdown-notifications-archive', function() {
            let notification_id = $(this).data('id');
            $(this).closest('.dropdown-notifications-item').remove();
            var count = parseInt($("#notification-count").text());
            if(count > 0) {
                $("#notification-count").html(count-1); 
            }
            if($(".dropdown-notifications-item").length == 0) {
                $("#notifications-lists").html(`<li class="dropdown-menu-footer border-top p-3" id="notifications-empty">
                                                    <div class="text-center text-info text-uppercase w-100">Notifications Empty</div>
                                                </li>`);
            }
            $.get("{{ url('merchant/notification/read') }}/" + notification_id);
        });
        $("#notifications-lists").on('click', '.dropdown-notifications-item', function() {
            // console.log($(this).data('ref_id'));
            // console.log($(this).data('title'));
        })
    </script>
    <script>
        // Close the alert after 5 seconds
        // Automatically close all alerts with the class 'autoCloseAlert' after 5 seconds
        document.querySelectorAll('.autoCloseAlert').forEach(alertElement => {
            setTimeout(() => {
                const bootstrapAlert = new bootstrap.Alert(alertElement);
                bootstrapAlert.close();
            }, 5000); // 5000ms = 5 seconds
        });

    </script>
    <!-- endbuild -->
    <script src="{{ asset('assets/js/main.js') }}"></script>
    @yield('script_content')
    <!-- Main JS -->
    
    {{-- <script src="{{ asset('assets/vendor/libs/apex-charts/apexcharts.js') }}"></script> --}}

    <!-- Page JS -->
    {{-- <script src="{{ asset('assets/js/dashboards-analytics.js') }}"></script> --}}

    <script src="{{ asset('assets/vendor/libs/sweetalert2/dist/sweetalert2.all.min.js') }}"></script>
    <!-- Place this tag in your head or just before your close body tag. -->
    {{-- <script async defer src="https://buttons.github.io/buttons.js') }}"></script> --}}


</body>

</html>
