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
            background: url('/assets/img/backgrounds/bag.png') no-repeat center center/cover;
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
        
        /* .btn-primary {
            background: #4A3AFF !important;
            border-color: #4A3AFF !important;
        }

        .btn-primary:hover {
            background: #372DB8 !important;
            border-color: #372DB8 !important;
        } */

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
                <h1 class="mb-4">Welcome Back!</h1>
                @if ($errors->has('error_message'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong><i class="bx bx-pin"></i></strong> {{ $errors->first('error_message') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                <form class="mb-3" action="{{ url('referral/validateLogin') }}" method="POST">
                    @csrf
                    <div class="mb-3 input-group input-group-merge">
                        <span class="input-group-text"><i class="bx bx-envelope"></i></span>
                        <input type="email" name="email-username" class="form-control" placeholder="Enter your email or username" value="{{ old('email-username') }}" >
                    </div>
                    <button class="btn-primary d-grid w-100 ladda-button btn" type="submit" data-style="zoom-in">Proceed</button>
                    <div class="links mt-3 text-center">
                        <!-- <a href="#">Sign Up Now</a> -->
                        <a href="{{ url('referral/auth-forgot') }}" class="text-primary">Forgot Password?</a>
                        <p class="mb-1">Don't have an account? <a class="btn-link mb-1" type="button" id="sign-up" data-bs-toggle="offcanvas" data-bs-target="#signup-offcanvas" aria-controls="signup-offcanvas">Sign up, click me</a></p>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- Offcanvas to show QRs-->
  <div class="offcanvas offcanvas-end" tabindex="-1" id="signup-offcanvas" aria-labelledby="qrOffcanvasLabel">
    <div class="offcanvas-header">
      <h5 id="qrOffcanvasLabel">Sign Up</h5>
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
      <div id="signupFormContainer">
        <form id="signupForm" action="{{ url('referral/signup') }}" method="POST">
          @csrf
          <div class="mb-3">
            <label for="name" class="form-label">Name</label>
            <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" placeholder="Enter your username">
          </div>
          <div class="mb-3">
            <label for="mobile" class="form-label">Mobile Number</label>
            <input type="tel" class="form-control" id="mobile" name="phone" value="{{ old('phone') }}" placeholder="Enter your mobile number">
          </div>
          <div class="mb-3">
            <label for="email" class="form-label">Email address (Username)</label>
            <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" placeholder="Enter your email">
          </div>
          <div class="mb-3 form-password-toggle">
            <label for="signup_password" class="form-label">Password</label>
            <div class="input-group input-group-merge">
              <input
                type="password"
                id="signup_password"
                class="form-control"
                name="password"
                placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
                aria-describedby="password" />
              <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
            </div>
          </div>
          <div class="mb-3 form-password-toggle">
            <label for="confirmPassword" class="form-label">Confirm Password</label>
            <div class="input-group input-group-merge">
              <input
                type="password"
                id="confirmPassword"
                class="form-control"
                name="password_confirmation"
                placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
                aria-describedby="password" />
              <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
            </div>
          </div>
          <button type="submit" id="signup-btn" class="btn btn-success mb-1 w-100">Sign Up</button>
        </form>
      </div>
    </div>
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
    {{-- <script>
        $("#sign-in").click(function() {
            $(this).html(`<div class="spinner-border text-default m-auto" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>`);
        });
    </script> --}}
    <script>
        Ladda.bind('.ladda-button');

        // Example for manual control
        const laddaButton = Ladda.create(document.querySelector('.ladda-button'));
    </script>
    <script>
        $(document).ready(function() {
            var success = "{{ session()->get('success') }}";
            var warning = "{{ session()->get('warning') }}";
            var error = "{{ session()->get('error') }}";
            console.log(success);
            console.log(warning);
            console.log(error);
            const toastElement = $('#response_toast');
            const toast = new bootstrap.Toast(toastElement, {
                delay: 5000
            });
            if (success) {
                toastElement.addClass('bg-success').removeClass('bg-warning bg-danger');
                $('#toastMessage').text(success);
            }
            if (warning) {
                toastElement.addClass('bg-warning').removeClass('bg-success bg-danger');
                $('#toastMessage').text(warning);
            }
            if (error) {
                toastElement.addClass('bg-danger').removeClass('bg-warning bg-success');
                $('#toastMessage').text(error);
            }
            if (error || warning || success) {
                toast.show();
            }

        });
    </script>
  </body>
</html>
