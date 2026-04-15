<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="layout-navbar-fixed layout-compact layout-menu-fixed"
    dir="ltr" data-theme="theme-default" data-template="vertical-menu-template" theme-style="dark"
    data-assets-path="{{ asset('assets') }}/">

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
    <link rel="stylesheet" href="{{ asset('assets/vendor/css/theme-bordered.css') }}"
        class="template-customizer-theme-css" />

    <!-- Vendors CSS -->
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css') }}" />

    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/apex-charts/apex-charts.css') }}" />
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
        $login_user = Auth::guard('referral')->user();
    @endphp
    @php
        $menus = [
            [
                'name' => 'Dashboard',
                'icon' => 'bxs-dashboard',
                'slag' => url('referral'),
                'child' => [],
            ],
            [
                'name' => 'Merchants',
                'icon' => 'bx-user',
                'slag' => url('referral/merchant'),
                'child' => [],
            ],
            [
                'name' => 'Payout Transaction',
                'icon' => 'bx-transfer',
                'slag' => url('referral/payput_transactions'),
                'child' => [],
            ]
        ];
        $slagValues = \App\Helpers\Common::getSlags($menus, $level = 3);
        if (!Session()->has('merchant_active_menu')) {
            Session()->put('merchant_active_menu', url('merchant'));
        }
        if (in_array(url()->current(), $slagValues)) {
            Session()->put('merchant_active_menu', url()->current());
        }
    @endphp
    <!-- Layout wrapper -->
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">
            <!-- Menu -->

            <aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
                <div class="app-brand demo">
                    <a href="{{ url('referral') }}" class="app-brand-link">
                        <span class="app-brand-logo demo">
                            <div class="avatar">
                                <span class="avatar-initial rounded-circle bg-label-danger">
                                    {{ $login_user->name[0] }}
                                </span>
                                <img src="" alt="" class="w-px-40 h-auto rounded-circle">
                            </div>
                        </span>
                        <span class="app-brand-text demo menu-text fw-bold ms-2 text-truncate"
                            style="max-width: 150px;">
                            {{ $login_user->name }}
                        </span>
                    </a>
                    <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto">
                        <i class="bx bx-chevron-left bx-sm align-middle"></i>
                    </a>
                </div>
                <div class="menu-inner-shadow"></div>
                <ul class="menu-inner py-1">
                    {{-- <li class="menu-item">
                        <a href="{{ url('referral') }}" class="menu-link">
                            <i class="menu-icon tf-icons bx bxs-dashboard""></i>
                            <div data-i18n="{{ url('referral') }}">Dashboard</div>
                        </a>
                        <a href="{{ url('referral/merchant') }}" class="menu-link">
                            <i class="menu-icon tf-icons bx bx-user"></i>
                            <div data-i18n="merchant">merchant</div>
                        </a>
                        <a href="{{ url('referral/payput_transactions') }}" class="menu-link">
                            <i class="menu-icon tf-icons bx bx-transfer"></i>
                            <div data-i18n="payput_transactions">Payout Transactions</div>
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
                        <ul class="navbar-nav flex-row align-items-center ms-auto">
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
                                                    <span
                                                        class="fw-medium d-block">{{ Auth::guard('referral')->user()->name }}</span>
                                                </div>
                                            </div>
                                        </span>
                                    </li>
                                    <li>
                                        <div class="dropdown-divider"></div>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{ url('referral/profile') }}">
                                            <i class="bx bx-user me-2"></i>
                                            <span class="align-middle">My Profile</span>
                                        </a>
                                    </li>
                                    <li>
                                        <div class="dropdown-divider"></div>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{ url('referral/logout') }}">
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
        <div id="response_toast" class="bs-toast toast align-items-center text-white border-0" role="alert"
            aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="bs-toast toast-body" id="toastMessage">
                    <!-- -->
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"
                    aria-label="Close"></button>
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
    @include('partials/common/js');
    <script>
        if ($('.ladda-button').length) {
            Ladda.bind('.ladda-button');

            // Example for manual control
            const laddaButton = Ladda.create(document.querySelector('.ladda-button'));
        }
        // document.querySelector('.ladda-button').addEventListener('click', () => {
        //     laddaButton.start(); // Start the spinner
        //     setTimeout(() => laddaButton.stop(), 3000); // Stop the spinner after 3 seconds
        // });
        $(document).ready(function() {
            $(".menu-item.active").parents('.menu-item').addClass("open active");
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
        })()
        $(document).ready(function() {
            var status = "{{ session('status') }}";
            const toastElement = $('#response_toast');
            const toastMessage = "{{ session('message') }}";
            const toast = new bootstrap.Toast(toastElement, {
                delay: 5000
            });
            if (status == 'success') {
                toastElement.addClass('bg-success').removeClass('bg-warning bg-danger');
            } else if (status == "warning") {
                toastElement.addClass('bg-warning').removeClass('bg-success bg-danger');;
            } else {
                toastElement.addClass('bg-danger').removeClass('bg-warning bg-success');;
            }
            $('#toastMessage').text(toastMessage);
            if (status) {
                toast.show();
            }
        });

        function alert_toast(message, status = 'success') {
            const toastElement = $('#response_toast');
            const toastMessage = message;
            const toast = new bootstrap.Toast(toastElement, {
                delay: 5000
            });
            if (status == 'success') {
                toastElement.addClass('bg-success').removeClass('bg-warning bg-danger');
            } else if (status == "warning") {
                toastElement.addClass('bg-warning').removeClass('bg-success bg-danger');;
            } else {
                toastElement.addClass('bg-danger').removeClass('bg-warning bg-success');;
            }
            $('#toastMessage').text(toastMessage);
            if (status) {
                toast.show();
            }
        }
    </script>
    <!-- endbuild -->
    @yield('script_content')
    <!-- Main JS -->
    <script src="{{ asset('assets/js/main.js') }}"></script>
    {{-- <script src="{{ asset('assets/vendor/libs/apex-charts/apexcharts.js') }}"></script> --}}

    <!-- Page JS -->

    <!-- Place this tag in your head or just before your close body tag. -->
    {{-- <script async defer src="https://buttons.github.io/buttons.js') }}"></script> --}}


</body>

</html>
