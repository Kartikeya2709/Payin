<!DOCTYPE html>

<!-- =========================================================
* Sneat - Bootstrap 5 HTML Admin Template - Pro | v1.0.0
==============================================================

* Product Page: https://themeselection.com/products/sneat-bootstrap-html-admin-template/
* Created by: ThemeSelection
* License: You must have a valid license purchased in order to legally use the theme for your project.
* Copyright ThemeSelection (https://themeselection.com)

=========================================================
 -->
<!-- beautify ignore:start -->
<html
  lang="en"
  class="light-style customizer-hide"
  dir="ltr"
  data-theme="theme-default"
  data-assets-path="../assets/"
  data-template="vertical-menu-template-free"
>
  <head>
    <meta charset="utf-8" />
    <meta
      name="viewport"
      content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0"
    />

    <title>Auth Login - {{ config('app.name') }}</title>

    <meta name="description" content="" />

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('assets/img/favicon/favicon.ico') }}" />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap"
      rel="stylesheet"
    />

    <!-- Icons. Uncomment required icon fonts -->
    <link rel="stylesheet" href="{{ asset('assets/vendor/fonts/boxicons.css') }}" />

    <!-- Core CSS -->
    <link rel="stylesheet" href="{{ asset('assets/vendor/css/core.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/css/theme-default.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/demo.css') }}" />

    <!-- Vendors CSS -->
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css') }}" />

    <!-- Page CSS -->
    <!-- Page -->
    <link rel="stylesheet" href="{{ asset('assets/vendor/css/pages/page-auth.css') }}" />
    <!-- Helpers -->
    <script src="{{ asset('assets/vendor/js/helpers.js') }}"></script>

    <!--! Template customizer & Theme config files MUST be included after core stylesheets and helpers.js in the <head> section -->
    <!--? Config:  Mandatory theme config file contain global vars & default theme options, Set your preferred theme option in this file.  -->
    <script src="{{ asset('assets/js/config.js') }}"></script>
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/ladda/ladda.css') }}" />
    <script src="{{ asset('assets/vendor/libs/ladda/spin.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/ladda/ladda.js') }}"></script>
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.css') }}" />
    <style>
        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background-color: #f5f5f5;
        }

        .custom-container {
            width: 100%;
            background: white;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            height: 100vh;
        }

        .left-section {
            background: url('assets/img/backgrounds/bag.png') no-repeat center center/cover;
            background-size: contain;
            box-shadow: inset -2px 0px 16px -5px #9f9a9a;
        }

        .left-section img {
            width: 150px;
            margin-bottom: 20px;
        }
        .right-section-inner {
            min-width: 250px;
            max-width: 381px;
            width: 100%;
            text-align: center;
        }

        .btn-primary {
            background: #4A3AFF;
            border-color: #4A3AFF;
        }

        .btn-primary:hover {
            background: #372DB8;
            border-color: #372DB8;
        }

        .links a {
            text-decoration: none;
            color: #FF8300;
        }

        .links a:hover {
            text-decoration: underline;
        }
        #login-logo {
            width: 151px;
        }

        @media screen and (max-width: 768px) {
            .left-section {
                display: none !important;
            }
        }
    </style>
</head>
<body>
    <div class="custom-container row mx-0">
        <!-- Left Section -->
        <div class="col-lg-7 left-section d-flex flex-column justify-content-center align-items-center py-4">
            <!-- <img src="{{ asset('assets/img/favicon/favicon.ico') }}" alt="VelozPay Logo"> -->
        </div>

        <!-- Right Section -->
        <div class="col-lg-5 p-4 d-flex justify-content-center align-items-center">
            <div class="right-section-inner">
                <div class="text-center m-2"><img id="login-logo" src="{{ asset('assets/img/favicon/oie_transparent.png') }}" alt="Payninja Logo"></div>
                <h1 class="mb-4">Forgot Password!</h1>
                @if($errors->has('error_message'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong><i class="bx bx-pin"></i></strong> {{ $errors->first('error_message') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                @endif
                <div class="text-end">
                    <div id="otpSection" class="mt-3">
                        <p id="countdown" class="text-warning text-end"></p>
                    </div>
                </div>
                <form class="mb-3" action="{{ url('merchant/auth-reset-process') }}" method="POST">
                    @csrf
                    <input type="hidden" name="user_id" value="{{ $user_data ? $user_data->id : old('user_id') }}" />
                    <input type="hidden" name="counter" value="{{ old('counter') ?? 60 }}" />
                    <div class="mb-3 input-group input-group-merge">
                        <span class="input-group-text"><i class="bx bx-envelope"></i></span>
                        <input type="text" name="email-username" class="form-control" value="{{ $user_data ? $user_data->email : old('email-username') }}" readonly>
                    </div>
                    <div class="mb-3 input-group input-group-merge form-password-toggle">
                        <span class="input-group-text"><i class="bx bx-lock"></i></span>
                        <input type="password" name="password" class="form-control" placeholder="Password" value="{{ old('password') }}" >
                        <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                    </div>
                    <div class="mb-3 input-group input-group-merge form-password-toggle">
                        <span class="input-group-text"><i class="bx bx-lock"></i></span>
                        <input type="password" id="confirmPassword" class="form-control"
                            name="password_confirmation"
                            placeholder="Confirm Password"
                            aria-describedby="password" />
                        <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                    </div>
                    <div class="mb-3 input-group input-group-merge">
                        <span class="input-group-text"><i class="bx bx-key"></i></span>
                        <input type="text" name="otp" class="form-control" placeholder="OTP" value="" >
                    </div>
                    <button class="btn btn-primary d-grid w-100 ladda-button" type="submit" id="reset-password" data-style="zoom-in">Reset Password</button>
                </form>
            </div>
        </div>
    </div>
    <div id="toastContainer" class="position-fixed top-0 end-0 p-3" >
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
    <!-- build:js assets/vendor/js/core.js -->
    <script src="{{ asset('assets/vendor/libs/jquery/jquery.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/popper/popper.js') }}"></script>
    <script src="{{ asset('assets/vendor/js/bootstrap.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js') }}"></script>

    <script src="{{ asset('assets/vendor/js/menu.js') }}"></script>
    <!-- endbuild -->

    <!-- Vendors JS -->

    <!-- Main JS -->
    <script src="{{ asset('assets/js/main.js') }}"></script>

    <!-- Page JS -->
    <script>
        Ladda.bind('.ladda-button');

        // Example for manual control
        const laddaButton = Ladda.create(document.querySelector('.ladda-button'));
    </script>
    <script>
        // $("#sign-in").click(function() {
        //     $(this).html(`<div class="spinner-border text-default m-auto" role="status">
        //         <span class="visually-hidden">Loading...</span>
        //     </div>`);
        // });
        const toastElement = $('#response_toast');
        const toast = new bootstrap.Toast(toastElement, {
            delay: 5000
        });
        $(document).ready(function() {
            var counter = $('input[name="counter"]').val();
            startCountdown(counter); 
        });

        function startCountdown(seconds) {
            const countdownElement = document.getElementById('countdown');
            countdownElement.textContent = `Resend OTP in ${seconds} seconds.`;
            const interval = setInterval(() => {
                seconds--;
                $('input[name="counter"]').val(seconds);
                if (seconds > 0) {
                    countdownElement.textContent = `Resend OTP in ${seconds} seconds.`;
                } else {
                    countdownElement.innerHTML = `<button class="btn btn-link text-primary py-0" id="sendOTPbtn" onclick="send_OTP()">Send OTP</button>`;
                    clearInterval(interval);
                }
            }, 1000);
        }
        function send_OTP() {
            var user_id = $('input[name="user_id"]').val();
            $.get(`{{ url('merchant/send_otp') }}`, {'user_id' : user_id}, function(res, status) {
                if(res == 'true') {
                    startCountdown(60);
                } else {
                    if(!toastElement.hasClass('bg-danger')) {
                        toastElement.addClass('bg-danger');
                    }
                    $('#toastMessage').text("We failed to sent OTP. Please try again");
                    toastElement.show();
                }
            });
        }
        $("#response_toast .btn-close").click(function() {
            toastElement.hide();
        });
    </script>
    </script>
  </body>
</html>

