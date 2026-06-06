<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>

    <!-- w -->
    <style>
        .footer-menu {
            list-style-type: none;
            margin: 0;
            padding: 0;
            background-color: #333;
            position: fixed;
            bottom: 0;
            width: 100%;
            display: flex;
            justify-content: center;
        }

        .footer-menu li {
            margin: 10px 15px;
        }

        .footer-menu a {
            color: white;
            text-decoration: none;
            font-size: 18px;
        }

        .footer-menu a:hover {
            text-decoration: underline;
        }

        /* استایل‌های پایه فوتر */
        .main-footer {
            background-color: #f8f9fa;
            border-top: 1px solid #e9ecef;
        }

        .footer-column-title {
            font-weight: 600;
            margin-bottom: 1rem;
            color: #2c3e50;
        }

        .footer-links {
            padding-right: 0;
        }

        .footer-links li {
            margin-bottom: 0.6rem;
            list-style: none;
        }

        .footer-links li a {
            color: #6c757d;
            text-decoration: none;
            font-size: 0.9rem;
            transition: all 0.2s ease;
        }

        .footer-links li a:hover {
            color: #007bff;
            padding-right: 5px;
        }

        .email-subscribe-input {
            direction: ltr;
        }

        .email-subscribe-input .form-control {
            border-radius: 0.5rem 0 0 0.5rem;
            border: 1px solid #dee2e6;
        }

        .email-subscribe-input .btn {
            border-radius: 0 0.5rem 0.5rem 0;
            background-color: #007bff;
            border: none;
            transition: all 0.3s ease;
        }

        .email-subscribe-input .btn:hover {
            background-color: #0056b3;
            transform: scale(1.02);
        }

        .footer-description {
            color: #6c757d;
            line-height: 1.7;
            font-size: 0.9rem;
        }

        /* ========== استایل زیبای موبایل ========== */
        @media (max-width: 768px) {
            .main-footer {
                padding: 1rem 0.5rem !important;
            }

            /* هر ستون */
            .footer-top-section .col-12 {
                margin-bottom: 8px !important;
                border: none;
                border-radius: 12px;
                background: white;
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
                overflow: hidden;
                transition: all 0.3s ease;
            }

            /* عنوان به صورت دکمه زیبا */
            .footer-column-title {
                position: relative;
                cursor: pointer;
                padding: 15px 20px;
                margin-bottom: 0 !important;
                font-size: 1rem;
                font-weight: 600;
                background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
                display: block;
                user-select: none;
                transition: all 0.3s ease;
                border-bottom: 2px solid transparent;
            }

            .footer-column-title:hover {
                background: linear-gradient(135deg, #f0f0f0 0%, #f8f9fa 100%);
            }

            .footer-column-title.active {
                border-bottom-color: #007bff;
                background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
            }

            /* آیکون انیمیشن‌دار */
            .footer-column-title:after {
                content: '▼';
                position: absolute;
                left: 20px;
                top: 50%;
                transform: translateY(-50%);
                font-size: 0.8rem;
                color: #007bff;
                transition: all 0.3s ease;
            }

            .footer-column-title.active:after {
                transform: translateY(-50%) rotate(180deg);
            }

            /* لیست لینک‌ها با انیمیشن */
            .footer-links {
                display: none;
                padding: 15px 20px;
                margin-bottom: 0;
                background: linear-gradient(135deg, #ffffff 0%, #fefefe 100%);
                animation: fadeIn 0.3s ease;
            }

            .footer-links.show {
                display: block;
            }

            /* انیمیشن محو شدن */
            @keyframes fadeIn {
                from {
                    opacity: 0;
                    transform: translateY(-10px);
                }

                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            /* لینک‌ها با افکت */
            .footer-links li {
                margin-bottom: 12px;
                opacity: 0;
                animation: slideIn 0.3s ease forwards;
            }

            @keyframes slideIn {
                from {
                    opacity: 0;
                    transform: translateX(-10px);
                }

                to {
                    opacity: 1;
                    transform: translateX(0);
                }
            }

            /* تاخیر در نمایش هر لینک */
            .footer-links li:nth-child(1) {
                animation-delay: 0.05s;
            }

            .footer-links li:nth-child(2) {
                animation-delay: 0.1s;
            }

            .footer-links li:nth-child(3) {
                animation-delay: 0.15s;
            }

            .footer-links li:nth-child(4) {
                animation-delay: 0.2s;
            }

            .footer-links li:nth-child(5) {
                animation-delay: 0.25s;
            }

            .footer-links li:nth-child(6) {
                animation-delay: 0.3s;
            }

            .footer-links li:nth-child(7) {
                animation-delay: 0.35s;
            }

            .footer-links li a {
                font-size: 0.88rem;
                display: inline-block;
                padding: 5px 0;
                position: relative;
            }

            .footer-links li a:before {
                content: '';
                position: absolute;
                bottom: 0;
                right: 0;
                width: 0;
                height: 2px;
                background: #007bff;
                transition: width 0.3s ease;
            }

            .footer-links li a:hover:before {
                width: 100%;
            }

            /* بخش ایمیل */
            .footer-middle-section .col-lg-4 {
                margin-bottom: 1.5rem !important;
            }

            .email-subscribe-input {
                max-width: 320px;
                margin: 0 auto;
                box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
                border-radius: 12px;
                overflow: hidden;
            }

            .email-subscribe-input .form-control {
                padding: 12px 15px;
                font-size: 0.9rem;
            }

            .email-subscribe-input .btn {
                padding: 12px 20px;
                font-weight: 600;
            }

            /* متن توضیحات با استایل بهتر */
            .footer-description {
                font-size: 0.88rem;
                text-align: justify;
                padding: 0 10px;
                line-height: 1.8;
                color: #555;
            }

            .footer-middle-section h5 {
                font-size: 1.1rem;
                background: none;
                padding: 0;
                cursor: default;
            }

            .footer-middle-section h5:after {
                display: none;
            }

            /* شبکه‌های اجتماعی با رنگ‌های خاص */
            .social-links li a i {
                margin-left: 10px;
                margin-right: 0;
                width: 25px;
                transition: all 0.3s ease;
            }

            .social-links li:hover a i {
                transform: scale(1.1);
            }

            /* آیکون‌های شبکه‌های اجتماعی با رنگ */
            .social-links li:nth-child(1) a i {
                color: #0077b5;
            }

            .social-links li:nth-child(2) a i {
                color: #e4405f;
            }

            .social-links li:nth-child(3) a i {
                color: #0088cc;
            }

            .social-links li:nth-child(4) a i {
                color: #00a8ff;
            }
        }

        /* تبلت */
        @media (min-width: 769px) and (max-width: 992px) {
            .footer-column-title {
                font-size: 1rem;
            }

            .footer-links li a {
                font-size: 0.85rem;
            }

            .footer-description {
                font-size: 0.85rem;
            }
        }

        /* استایل اسکرول برای موبایل */
        @media (max-width: 768px) {

            .navigation-menu-body::-webkit-scrollbar,
            .footer-links::-webkit-scrollbar {
                width: 4px;
            }

            .navigation-menu-body::-webkit-scrollbar-track,
            .footer-links::-webkit-scrollbar-track {
                background: #f1f1f1;
            }

            .navigation-menu-body::-webkit-scrollbar-thumb,
            .footer-links::-webkit-scrollbar-thumb {
                background: #007bff;
                border-radius: 10px;
            }
        }
    </style>
    <link rel="stylesheet" href="/css/index.css">
    <script src="/js/index.js"></script>
    <link rel="icon" type="image/png" href="">
    <link rel="stylesheet" href="style/style.css">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- <script src="https://cdn.jsdelivr.net/npm/
     @splidejs/splide@4.1.4/dist/js/splide.min.js"></script>
        <link href="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/css/splide.min.css" rel="stylesheet"> -->

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css"> -->
    <!-- <script src="https://kit.fontawesome.com/fbc05d3d5f.js" crossorigin="anonymous"></script> -->


    <!-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script> -->

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>لنج وود</title>

    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ asset('logo.jpg') }}">

    <!-- Theme Color -->
    <meta name="theme-color" content="#5867dd">

    <!-- Plugin styles -->
    <link rel="stylesheet" href="{{ asset('style/vendors/bundle.css') }}" type="text/css">

    <!-- Datepicker -->
    <link rel="stylesheet" href="{{ asset('style/vendors/datepicker/daterangepicker.css') }}">

    <!-- Slick -->
    <link rel="stylesheet" href="{{ asset('style/vendors/slick/slick.css') }}">
    <link rel="stylesheet" href="{{ asset('style/vendors/slick/slick-theme.css') }}">

    <!-- Vmap -->
    <link rel="stylesheet" href="{{ asset('style/vendors/vmap/jqvmap.min.css') }}">

    <!-- App styles -->
    <link rel="stylesheet" href="{{ asset('style/assets/css/app.css') }}" type="text/css">
    <!-- select2 -->
    <!-- <link rel="stylesheet" href="{{ asset('vendors/select2/css/select2.min.css') }}" type="text/css"> -->

    <script src="{{ asset('style/assets/js/script.js')}}"></script>

    <script src="{{ asset('style/assets/js/linkjs1.js') }}"></script>
    <link href="{{ asset('style/assets/css/link2.css') }}" rel="stylesheet">



    <!-- اینترنت ملی -->
    <script src="{{ asset('css/bootstrap.bundle.min.js') }}" crossorigin="anonymous" referrerpolicy="no
        -referrer"></script>
    <link href="{{asset('css/bootstrap.rtl.min.css')}}" rel="stylesheet">

    <!--  -->
    <!-- <link href="//maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" rel="stylesheet" id="bootstrap-css"> -->
    <!-- <script src="//maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script> -->
    <!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"> -->
    <!-- <script src="//cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script> -->



    <style>
        /* font */
        @font-face {
            font-family: 'kalame1';
            src: url(/font/ttf/iransansdnbold.ttf);
            src: url(/font/woff/iransansdnbold.woff) format('woff');

        }

        @font-face {
            font-family: 'kalame3';
            src: url(/font/ttf/iransansdnlight.ttf);
            src: url(/font/woff/iransansdnlight.woff) format('woff');
        }

        @font-face {
            font-family: 'kalame2';
            src: url(/font/ttf/iransansdn.ttf);
            src: url(/font/woff/iransansdn.woff) format('woff');

        }

        * {
            font-family: kalame3;
        }

        .swal2-popup {
            font-family: kalame3;
            text-align: justify;
        }

        .btnAdd {
            width: 50px;
            height: 50px;
            background: #249720;
            color: #fff;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 50%;
            font-size: 28px;
            text-decoration: none;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
            /* position: fixed; */
            /* bottom: 30px; */
            right: 95%;
            transition: 0.2s;
        }

        .btnAdd:hover {
            background: #45a049;
            transform: scale(1.05);
        }

        @media (max-width: 526px) {
            .btnAdd {

                right: 80%;
                transition: 0.2s;
            }
        }

        /* موبایل خیلی کوچک - گوشی‌های 320px تا 374px */
        @media (max-width: 374px) {
            .btnAdd {
                right: 60%;
                transition: 0.2s;
            }
        }

        /* موبایل کوچک - 375px تا 425px */
        @media (max-width: 425px) {
            .btnAdd {
                right: 70%;
                transition: 0.2s;
            }
        }

        /* موبایل متوسط - 426px تا 526px */
        @media (max-width: 526px) {
            .btnAdd {
                right: 80%;
                transition: 0.2s;
            }
        }

        /* موبایل بزرگ و فبلت‌ها - تا 768px */
        @media (max-width: 768px) {
            .btnAdd {
                right: 85%;
                transition: 0.2s;
            }
        }

        /* تبلت کوچک - تا 992px */
        @media (max-width: 992px) {
            .btnAdd {
                right: 88%;
                transition: 0.2s;
            }
        }

        .btn-back {
            width: 50px;
            height: 50px;
            background: none;
            color: black;
            border: 1px solid black;
            border-radius: 50px;
            font-size: 20px;

            display: flex;
            justify-content: center;
            align-items: center;
            float: left:;
            text-decoration: none;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
            /* position: fixed; */
            /* bottom: 30px; */
            right: 95%;
            transition: 0.2s;
        }

        .btn-back:hover {
            /* background: #45a049; */
            transform: scale(1.05);
        }

        /* موبایل خیلی کوچک - تا 374px */
        @media (max-width: 354px) {
            .btn-back {
                right: 50%;
                margin-top: 10px;
                transition: 0.2s;
            }
        }

        /* موبایل کوچک - تا 425px */
        @media (max-width: 425px) {
            .btn-back {
                right: 60%;
                margin-top: 11px;
                transition: 0.2s;
            }
        }

        /* موبایل متوسط - تا 526px */
        @media (max-width: 526px) {
            .btn-back {
                right: 70%;
                margin-top: 13px;
                transition: 0.2s;
            }
        }

        /* موبایل بزرگ و فبلت - تا 768px */
        @media (max-width: 768px) {
            .btn-back {
                right: 75%;
                margin-top: 15px;
                transition: 0.2s;
            }
        }

        /* تبلت کوچک - تا 992px */
        @media (max-width: 992px) {
            .btn-back {
                right: 80%;
                margin-top: 15px;
                transition: 0.2s;
            }
        }
    </style>
</head>

<body style="background-color: #e7ebee ;">

    <!-- begin::page loader-->
    <div class="page-loader">
        <div class="spinner-border"></div>
    </div>
    <!-- end::page loader -->

    <!-- begin::sidebar user profile -->
    <div class="sidebar" id="userProfile">
        <div class="text-center p-4">
            <figure class="avatar avatar-state-success avatar-lg mb-4">
                <img src="{{ asset('logo.jpg') }}" class="rounded-circle" alt="image">
            </figure>i
            <!-- <h4 class="text-primary m-b-10">جان اسنو</h4>
            <p class="text-muted d-flex align-items-center justify-content-center line-height-0 mb-0">
                رهبر تیم <a href="#" class="ml-2" data-toggle="tooltip" title="تنظیمات" data-sidebar-open="#settings"> <i class="ti-settings"></i> </a>
            </p> -->
        </div>
        <hr class="m-0">
        <div class="p-4">
            <div class="mb-4">
                <h6 class="font-size-13 mb-3">
                    تکمیل پروفایل
                    <span class="float-right primary-font">%25</span>
                </h6>
                <div class="progress m-b-20" style="height: 5px;">
                    <div class="progress-bar" role="progressbar" style="width: 25%;" aria-valuenow="25"
                        aria-valuemin="0" aria-valuemax="100"></div>
                </div>
            </div>
            <div class="mb-4">
                <h6 class="font-size-13 mb-3">
                    ذخیره سازی
                    <span class="float-right primary-font">%77</span>
                </h6>
                <div class="progress m-b-20" style="height: 5px;">
                    <div class="progress-bar bg-danger" role="progressbar" style="width: 77%;" aria-valuenow="77"
                        aria-valuemin="0" aria-valuemax="100"></div>
                </div>
            </div>
            <div class="mb-4">
                <h6 class="font-size-13 mb-3 ">
                    وظایف انجام شده
                    <span class="float-right primary-font">%40</span>
                </h6>
                <div class="progress m-b-20" style="height: 5px;">
                    <div class="progress-bar bg-success" role="progressbar" style="width: 40%;" aria-valuenow="40"
                        aria-valuemin="0" aria-valuemax="100"></div>
                </div>
            </div>
            <div class="mb-4">
                <h6 class="font-size-13 mb-3 pt-2">درباره</h6>
                <p class="text-muted">لورم ایپسوم متن ساختگی با تولید سادگی نامفهوم از صنعت چاپ و با استفاده از طراحان
                    گرافیک</p>
            </div>
            <div class="mb-4">
                <h6 class="font-size-13 mb-3">شهر</h6>
                <p class="text-muted">تبریز / ایران</p>
            </div>
            <div class="mb-4">
                <h6 class="font-size-13 mb-3">شبکه های اجتماعی</h6>
                <ul class="list-inline mb-4">
                    <li class="list-inline-item">
                        <a href="#" class="btn btn-sm btn-floating btn-facebook">
                            <i class="fa fa-facebook"></i>
                        </a>
                    </li>
                    <li class="list-inline-item">
                        <a href="#" class="btn btn-sm btn-floating btn-twitter">
                            <i class="fa fa-twitter"></i>
                        </a>
                    </li>
                    <li class="list-inline-item">
                        <a href="#" class="btn btn-sm btn-floating btn-dribbble">
                            <i class="fa fa-dribbble"></i>
                        </a>
                    </li>
                    <li class="list-inline-item">
                        <a href="#" class="btn btn-sm btn-floating btn-whatsapp">
                            <i class="fa fa-whatsapp"></i>
                        </a>
                    </li>
                    <li class="list-inline-item">
                        <a href="#" class="btn btn-sm btn-floating btn-linkedin">
                            <i class="fa fa-linkedin"></i>
                        </a>
                    </li>
                </ul>
            </div>
            <div class="mb-4">
                <h6 class="font-size-13 mb-3">تنظیمات</h6>
                <div class="form-group">
                    <div class="form-item custom-control custom-switch">
                        <input type="checkbox" class="custom-control-input" id="customSwitch11">
                        <label class="custom-control-label" for="customSwitch11">مسدود کردن</label>
                    </div>
                </div>
                <div class="form-group">
                    <div class="form-item custom-control custom-switch">
                        <input type="checkbox" class="custom-control-input" checked id="customSwitch12">
                        <label class="custom-control-label" for="customSwitch12">بیصدا کردن</label>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- end::sidebar user profile -->

    <!-- begin::sidebar settings -->
    <div class="sidebar" id="settings">
        <header>
            <i class="ti-settings"></i> تنظیمات
        </header>
        <div class="p-4">
            <div class="mb-3">
                <h6 class="font-size-13 mb-3 text-muted">سیستم</h6>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between p-l-r-0 p-t-b-5">
                        <span>به روز رسانی خودکار</span>
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input" id="customSwitch1" checked>
                            <label class="custom-control-label" for="customSwitch1"></label>
                        </div>
                    </li>
                    <li class="list-group-item d-flex justify-content-between p-l-r-0 p-t-b-5">
                        <span>وضعیت کنونی</span>
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input" id="customSwitch2" checked>
                            <label class="custom-control-label" for="customSwitch2"></label>
                        </div>
                    </li>
                    <li class="list-group-item d-flex justify-content-between p-l-r-0 p-t-b-5">
                        <span>پیشنهادات کاربران</span>
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input" id="customSwitch3" checked>
                            <label class="custom-control-label" for="customSwitch3"></label>
                        </div>
                    </li>
                </ul>
            </div>
            <div class="mb-3">
                <h6 class="font-size-13 mb-3 text-muted">حساب کاربری</h6>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between p-l-r-0 p-t-b-5">
                        <span>امنیت حساب کاربری ارشد</span>
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input" id="customSwitch4">
                            <label class="custom-control-label" for="customSwitch4"></label>
                        </div>
                    </li>
                    <li class="list-group-item d-flex justify-content-between p-l-r-0 p-t-b-5">
                        <span>حفاظت حساب کاربری</span>
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input" id="customSwitch5" checked>
                            <label class="custom-control-label" for="customSwitch5"></label>
                        </div>
                    </li>
                </ul>
            </div>
            <div class="mb-3" style="display: none;">
                <h6 class="font-size-13 mb-3 text-muted">اعلان ها</h6>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between p-l-r-0 p-t-b-5">
                        <span>اعلان های مرورگر</span>
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input" id="customSwitch6">
                            <label class="custom-control-label" for="customSwitch6"></label>
                        </div>
                    </li>
                    <li class="list-group-item d-flex justify-content-between p-l-r-0 p-t-b-5">
                        <span>اعلان های موبایل</span>
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input" id="customSwitch7">
                            <label class="custom-control-label" for="customSwitch7"></label>
                        </div>
                    </li>
                    <li class="list-group-item d-flex justify-content-between p-l-r-0 p-t-b-5">
                        <span>اشتراک ایمیل</span>
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input" id="customSwitch8">
                            <label class="custom-control-label" for="customSwitch8"></label>
                        </div>
                    </li>
                    <li class="list-group-item d-flex justify-content-between p-l-r-0 p-t-b-5">
                        <span>اعلان های sms</span>
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input" id="customSwitch9" checked>
                            <label class="custom-control-label" for="customSwitch9"></label>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    <!-- end::sidebar settings -->

    <!-- begin::navigation -->
    @include('layout.nav')
    <!-- end::navigation -->

    <!-- begin::header -->
    <div class="header">

        <!-- begin::header logo -->
        <div class="header-logo" style="box-shadow:-4px 0 10px #e7e7e7 ;">
            <a href="/">
                <img class="large-logo" height="60px" src="{{ asset('style/assets/media/image/newlog1.png') }}"
                    alt="image">
                <img class="small-logo" height="39px" src="{{ asset('style/assets/media/image/logo-sm.png') }}"
                    alt="image">
                <img class="dark-logo" height="40px" src="{{ asset('style/assets/media/image/logo-dark.png') }}"
                    alt="image">
            </a>
        </div>
        <!-- end::header logo -->

        <!-- begin::header body -->
        <div class="header-body">

            <div class="header-body-left">




                <!-- begin::breadcrumb -->
                <nav aria-label="breadcrumb" style="display: none;">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="#">داشبورد</a></li>
                        <li class="breadcrumb-item active" aria-current="page">فروش و مدیریت مشتری</li>
                    </ol>
                </nav>
                <!-- end::breadcrumb -->

            </div>

            <div class="header-body-right">
                <!-- begin::navbar main body -->
                <!-- search -->
                <ul class="navbar-nav">
                    <li class="nav-item" style="">
                        <a href="/search" class="nav-link">
                            <i class="ti-search"></i>
                        </a>
                        <!-- <div class="dropdown-menu dropdown-menu-right dropdown-menu-big">
                            <div class="p-6"> -->
                        <!-- <h6 class="font-size-13 m-b-15">دسترسی سریع</h6> -->



                    </li>

                    <li class="nav-item dropdown" style="display: none;">
                        <a href="#" class="nav-link" data-toggle="dropdown">
                            <i class="ti-plus"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right dropdown-menu-big">
                            <div class="p-3">
                                <h6 class="font-size-13 m-b-15">دسترسی سریع</h6>
                                <div class="row">
                                    <div class="col-6">
                                        <a href="#">
                                            <div
                                                class="d-flex flex-column font-size-13 bg-danger-bright bg-hover pt-3 pb-3 border-radius-1 text-danger text-center mb-3">
                                                <i class="fa fa-sitemap mb-2 font-size-20"></i>
                                                دسته‌بندی ها
                                            </div>
                                        </a>
                                    </div>
                                    <div class="col-6">
                                        <a href="#">
                                            <div
                                                class="d-flex flex-column font-size-13 bg-info-bright bg-hover pt-3 pb-3 border-radius-1 text-info text-center mb-3">
                                                <i class="ti-game mb-2 font-size-20"></i>
                                                محصولات
                                            </div>
                                        </a>
                                    </div>
                                    <div class="col-6">
                                        <a href="#">
                                            <div
                                                class="d-flex flex-column font-size-13 bg-warning-bright bg-hover pt-3 pb-3 border-radius-1 text-warning text-center">
                                                <i class="ti-bar-chart-alt mb-2 font-size-20"></i>
                                                گزارشات
                                            </div>
                                        </a>
                                    </div>
                                    <div class="col-6">
                                        <a href="#">
                                            <div
                                                class="d-flex flex-column font-size-13 bg-secondary-bright bg-hover pt-3 pb-3 border-radius-1 text-secondary text-center">
                                                <i class="fa fa-share mb-2 font-size-20"></i>
                                                سایر
                                            </div>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>
                    <li class="nav-item dropdown" style="display: none;">
                        <a href="#" class="nav-link nav-link-notify" data-toggle="dropdown">
                            <i class="ti-comment"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right dropdown-menu-big">
                            <div class="p-4 text-center" data-backround-image="assets/media/image/image1.png">
                                <h6 class="m-b-0">پیام ها</h6>
                                <small class="font-size-13 opacity-7 d-inline-block m-t-5">1 پیام خوانده نشده</small>
                            </div>
                            <div>
                                <ul class="list-group list-group-flush">
                                    <li>
                                        <a href="#"
                                            class="p-3 list-group-item d-flex align-items-center link-1 hide-show-toggler">
                                            <div>
                                                <figure class="avatar avatar-sm m-r-15">
                                                    <span class="avatar-title bg-success rounded-circle">آ</span>
                                                </figure>
                                            </div>
                                            <div class="flex-grow-1">
                                                <h6 class="mb-1 d-flex justify-content-between primary-font">
                                                    استیو راجرز
                                                    <i title="علامت خوانده نشده" data-toggle="tooltip"
                                                        class="hide-show-toggler-item fa fa-check font-size-13"></i>
                                                </h6>
                                                <span class="text-muted m-r-10 small">08:50 ب.ظ</span>
                                                <span class="text-muted small line-height-24">لورم ایپسوم متن
                                                    ساختگی</span>
                                            </div>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="#"
                                            class="p-3 list-group-item d-flex align-items-center link-1 bg-secondary-bright hide-show-toggler">
                                            <div>
                                                <figure class="avatar avatar-sm m-r-15">
                                                    <span class="avatar-title bg-primary rounded-circle">ج</span>
                                                </figure>
                                            </div>
                                            <div class="flex-grow-1">
                                                <h6 class="mb-1 d-flex justify-content-between primary-font">
                                                    جان اسنو
                                                    <i title="علامت خوانده شده" data-toggle="tooltip"
                                                        class="hide-show-toggler-item fa fa-circle-o font-size-13"></i>
                                                </h6>
                                                <span class="text-muted m-r-10 small">10:23 ب.ظ</span>
                                                <span class="text-muted small line-height-24">لورم ایپسوم متن
                                                    ساختگی</span>
                                            </div>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="#"
                                            class="p-3 list-group-item d-flex align-items-center link-1 hide-show-toggler">
                                            <div>
                                                <figure class="avatar avatar-sm m-r-15">
                                                    <span class="avatar-title bg-danger rounded-circle">ک</span>
                                                </figure>
                                            </div>
                                            <div class="flex-grow-1">
                                                <h6 class="mb-1 d-flex justify-content-between primary-font">
                                                    استیو جابز
                                                    <i title="علامت خوانده نشده" data-toggle="tooltip"
                                                        class="hide-show-toggler-item fa fa-check font-size-13"></i>
                                                </h6>
                                                <span class="text-muted m-r-10 small">08:50 ب.ظ</span>
                                                <span class="text-muted small line-height-24">لورم ایپسوم متن
                                                    ساختگی</span>
                                            </div>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="#"
                                            class="p-3 list-group-item d-flex align-items-center link-1 hide-show-toggler">
                                            <div>
                                                <figure class="avatar avatar-sm m-r-15">
                                                    <span class="avatar-title bg-info rounded-circle">ن‌پ</span>
                                                </figure>
                                            </div>
                                            <div class="flex-grow-1">
                                                <h6 class="mb-1 d-flex justify-content-between primary-font">
                                                    ناتالی پورتمن
                                                    <i title="علامت خوانده نشده" data-toggle="tooltip"
                                                        class="hide-show-toggler-item fa fa-check font-size-13"></i>
                                                </h6>
                                                <span class="text-muted m-r-10 small">20:13 ب.ظ</span>
                                                <span class="text-muted small line-height-24">لورم ایپسوم متن
                                                    ساختگی</span>
                                            </div>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                            <div class="p-3 text-right">
                                <ul class="list-inline small">
                                    <li class="list-inline-item">
                                        <a href="#">علامت خوانده شده به همه</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </li>
                    <li class="nav-item dropdown" style="display: none;">
                        <a href="#" class="nav-link" data-toggle="dropdown">
                            <i class="ti-bell"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right dropdown-menu-big">
                            <div class="p-4 text-center" data-backround-image="assets/media/image/image1.png">
                                <h6 class="m-b-0">اعلان ها</h6>
                                <small class="font-size-13 opacity-7">2 اعلان خوانده نشده</small>
                            </div>
                            <div class="p-3">
                                <div class="timeline">
                                    <div class="timeline-item">
                                        <div>
                                            <figure class="avatar avatar-state-danger avatar-sm m-r-15 bring-forward">
                                                <span class="avatar-title bg-info-bright text-info rounded-circle">
                                                    <i class="fa fa-file-text-o font-size-20"></i>
                                                </span>
                                            </figure>
                                        </div>
                                        <div>
                                            <p class="m-b-5">
                                                <a href="#">استیو جابز</a> یک ضمیمه جدید به تیکت افزود
                                                <a href="#">گزارش باگ نرم افزار</a>
                                            </p>
                                            <small class="text-muted">
                                                <i class="fa fa-clock-o m-r-5"></i> 8 ساعت پیش
                                            </small>
                                        </div>
                                    </div>
                                    <div class="timeline-item">
                                        <div>
                                            <figure class="avatar avatar-state-danger avatar-sm m-r-15 bring-forward">
                                                <span
                                                    class="avatar-title bg-warning-bright text-warning rounded-circle">
                                                    <i class="fa fa-money font-size-20"></i>
                                                </span>
                                            </figure>
                                        </div>
                                        <div>
                                            <p class="m-b-5">
                                                <a href="#">کاترین</a> یک تیکت جدید ثبت کرد
                                                <a href="#">نحوه پرداخت</a>
                                            </p>
                                            <small class="text-muted">
                                                <i class="fa fa-clock-o m-r-5"></i> دیروز
                                            </small>
                                        </div>
                                    </div>
                                    <div class="timeline-item">
                                        <div>
                                            <figure class="avatar avatar-sm m-r-15 bring-forward">
                                                <span
                                                    class="avatar-title bg-success-bright text-success rounded-circle">
                                                    <i class="fa fa-dollar font-size-20"></i>
                                                </span>
                                            </figure>
                                        </div>
                                        <div>
                                            <p class="m-b-5">
                                                <a href="#">کاترین</a> تنظیمات دسته تیکت را تغییر داد
                                                <a href="#">پرداخت و صورتحساب</a>
                                            </p>
                                            <small class="text-muted">
                                                <i class="fa fa-clock-o m-r-5"></i> 1 روز پیش
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="p-3 text-right">
                                <ul class="list-inline small">
                                    <li class="list-inline-item">
                                        <a href="#">علامت خوانده شده به همه</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </li>
                    <li class="nav-item dropdown" style="display: none;">
                        <a href="#" class="nav-link bg-none" data-sidebar-open="#userProfile">
                            <div>
                                <figure class="avatar avatar-state-success avatar-sm">
                                    <img src="{{ asset('logo.jpg') }}" class="rounded-circle" alt="image">
                                </figure>
                            </div>
                        </a>
                    </li>
                </ul>
                <!-- end::navbar main body -->

                <div class="d-flex align-items-center">
                    <!-- begin::navbar navigation toggler -->
                    <div class="d-xl-none d-lg-none d-sm-block navigation-toggler">
                        <a href="#">
                            <i class="ti-menu"></i>
                        </a>
                    </div>
                    <!-- end::navbar navigation toggler -->

                    <!-- begin::navbar toggler -->
                    <div class="d-xl-none d-lg-none d-sm-block navbar-toggler">
                        <a href="#">
                            <i class="ti-arrow-down"></i>
                        </a>
                    </div>
                    <!-- end::navbar toggler -->
                </div>
            </div>

        </div>
        <!-- end::header body -->

    </div>
    <!-- end::header -->

    <!-- begin::main content -->
    <main class="main-content">

        <!-- slider -->

        <!-- <div class="container-fluid slider mb-4" style="margin-top: 10px; ">
            <section dir="ltr" class="splide " id="slider">
                <div class="splide__track ">
                    <ul class="splide__list ">
                        <li class="splide__slide ">
                            <img class="slider" src="{{asset('slider1.png')}}" width="100%" alt="dd">
                        </li>
                        <li class="splide__slide">
                            <img class="slider" src="{{asset('slider1.png')}}" width="100%" alt="ss">
                        </li>
                    </ul>
                </div>
            </section>
        </div>


        <script>
            var splide = new Splide('#slider', {
                type: 'loop',
                perPage: 1,
                autoplay: true,
            });
            splide.mount();
        </script> -->


        
        <!-- <div class="row image" style="margin-top: 20px;">
            <div class="col-md-4">
                <img src="{{asset('blog-3.jpg')}}" alt="اسلاید1" width="100%">
            </div>
            <div class="col-md-4">
                <img src="{{asset('blog-2.jpg')}}" alt="سلاید2" width="100%">
            </div>
            <div class="col-md-4">
                <img src="{{asset('blog-2.jpg')}}" alt="اسلاید3" width="100%">
            </div>
        </div> -->
        <style>
            @media(max-width:768px) {
                .splide__arrow {
                    display: none;
                }
            }

            @media(min-width:768px) {
                .splide__arrow {
                    display: none;
                }
            }

            @media(max-width:768px) {
                .splide__pagination__page {
                    display: none;
                }
            }

            @media(min-width:768px) {
                .splide__pagination__page {
                    display: none;
                }
            }
        </style>
        <style>
            @media(max-width:768px) {
                .image {
                    display: none;
                }
            }

            @media(min-width:768px) {
                .slider {
                    display: none;
                }
            }
        </style>







        <!-- <div class="card">
            <div class="card-body">
                <div class="card-title d-flex justify-content-between align-items-center">
                    <h6>شبکه های فروش</h6>
                    <div class="slick-single-arrows">
                        <a class="btn btn-outline-light btn-sm">
                            <i class="ti-angle-right"></i>
                        </a>
                        <a class="btn btn-outline-light btn-sm">
                            <i class="ti-angle-left"></i>
                        </a>
                    </div>
                </div>
                <div class="row slick-single-item">
                    <div class="col-xl-3 col-lg-6 col-lg-6 col-sm-12">
                        <div class="card border mb-0">
                            <div class="card-body">
                                <div class="d-flex align-items-center mb-3">
                                    <div>
                                        <div class="icon-block icon-block-sm bg-danger icon-block-floating mr-2">
                                            <i class="fa fa-money"></i>
                                        </div>
                                    </div>
                             <span class="font-size-13">همه</span>
                         <h2 class="mb-0 ml-auto font-weight-bold text-danger primary-font line-height-30">
                                        2,587</h2>
                                </div>
                                <div class="progress" style="height: 5px">
                                    <div class="progress-bar bg-danger" role="progressbar" style="width: 71%"
                                        aria-valuenow="71" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-6 col-lg-6 col-sm-12">
                        <div class="card border mb-0">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <div>
                                        <div class="icon-block icon-block-sm bg-facebook icon-block-floating mr-2">
                                            <i class="fa fa-telegram"></i>
                                        </div>
                                    </div>
                                    <a href="https://t.me/+0HHhASMMOdQxZjhk" class="font-size-13">تلگرام</a>
                                    <h2
                                        class="mb-0 ml-auto font-weight-bold text-facebook primary-font line-height-30">
                                        147</h2>
                                </div>
                                <div class="progress" style="height: 5px">
                                    <div class="progress-bar bg-facebook" role="progressbar" style="width: 50%"
                                        aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-6 col-lg-6 col-sm-12">
                        <div class="card border mb-0">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <div>
                                        <div class="icon-block icon-block-sm bg-whatsapp icon-block-floating mr-2">
                                            <i class="fa fa-whatsapp"></i>
                                        </div>
                                    </div>
                                    <a href="https://chat.whatsapp.com/HyoMjsxSPvYJml8ZLpLDwZ" class="font-size-13">واتس اپ</a>
                                    <h2
                                        class="mb-0 ml-auto font-weight-bold text-whatsapp primary-font line-height-30">
                                        874</h2>
                                </div>
                                <div class="progress" style="height: 5px">
                                    <div class="progress-bar bg-whatsapp" role="progressbar" style="width: 50%"
                                        aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-6 col-lg-6 col-sm-12">
                        <div class="card border mb-0">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <div>
                                        <div class="icon-block icon-block-sm bg-instagram icon-block-floating mr-2">
                                            <i class="fa fa-instagram"></i>
                                        </div>
                                    </div>
                                    <a href="https://www.instagram.com/lenjwood" class="font-size-13">اینستاگرام</a>
                                    <h2
                              class="mb-0 ml-auto font-weight-bold text-instagram primary-font line-height-30">
                                        1,968</h2>
                                </div>
                                <div class="progress" style="height: 5px">
                                    <div class="progress-bar bg-instagram" role="progressbar" style="width: 50%"
                                        aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- <div class="col-xl-3 col-lg-6 col-lg-6 col-sm-12">
                        <div class="card border mb-0">
                            <div class="card-body">
                                <div class="d-flex align-items-center mb-3">
                                    <div>
                                        <div class="icon-block icon-block-sm bg-success icon-block-floating mr-2">
                                            <i class="fa fa-globe"></i>
                                        </div>
                                    </div>
                                    <span class="font-size-13">مستقیم</span>
                                    <h2 class="mb-0 ml-auto font-weight-bold text-success primary-font line-height-30">
                                        562</h2>
                                </div>
                                <div class="progress" style="height: 5px">
                                    <div class="progress-bar bg-success" role="progressbar" style="width: 39%"
                                        aria-valuenow="39" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-6 col-lg-6 col-sm-12">
                        <div class="card border mb-0">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <div>
                                        <div class="icon-block icon-block-sm bg-google icon-block-floating mr-2">
                                            <i class="fa fa-instagram"></i>
                                        </div>
                                    </div>
                                    <span class="font-size-13">گوگل</span>
                                    <h2 class="mb-0 ml-auto font-weight-bold text-google primary-font line-height-30">
                                        3654</h2>
                                </div>
                                <div class="progress" style="height: 5px">
                                    <div class="progress-bar bg-google" role="progressbar" style="width: 50%"
                                        aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-6 col-lg-6 col-sm-12">
                        <div class="card border mb-0">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <div>
                                        <div class="icon-block icon-block-sm bg-warning icon-block-floating mr-2">
                                            <i class="fa fa-star"></i>
                                        </div>
                                    </div>
                                    <span class="font-size-13">سایر</span>
                                    <h2 class="mb-0 ml-auto font-weight-bold text-warning primary-font line-height-30">
                                        206</h2>
                                </div>
                                <div class="progress" style="height: 5px">
                                    <div class="progress-bar bg-warning-gradient" role="progressbar"
                                        style="width: 50%" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div> --}}
                </div>
            </div>
        </div> -->



        @yield('content')


        <!-- footer -->
        <footer class="main-footer py-5 mt-5" style="text-align: justify;">
            <div class="container">
                <div class="row pb-4 mb-4 border-bottom footer-top-section">
                    <!-- Basalam Logo & Description -->
                    <div class="col-lg-3 col-md-6 col-12 order-lg-1 order-md-1 order-1  mb-4 mb-lg-0 ">
                        <h5 class="footer-column-title">لنجوود</h5>
                        <ul class="list-unstyled footer-links">
                            <li><a href="#">مجله لنجوود</a></li>
                            <li><a href="#">درباره لنجوود</a></li>
                            <li><a href="#">به‌روزرسانی‌های لنجوود</a></li>
                            <li><a href="#">فرصت‌های شغلی</a></li>
                            <li><a href="#">اعتماد به لنجوود</a></li>
                            <li><a href="#">قوانین و شرایط بازار</a></li>
                            <li><a href="#">اکوسیستم لنجوود</a></li>
                        </ul>
                    </div>

                    <!-- Support Links -->
                    <div class="col-lg-3 col-md-6 col-12 order-lg-2 order-md-2 order-2  mb-4 mb-lg-0">
                        <h5 class="footer-column-title">پشتیبانی</h5>
                        <ul class="list-unstyled footer-links">
                            <li><a href="#">تماس با ما</a></li>
                            <li><a href="#">سوالات متداول</a></li>
                            <li><a href="#">پیگیری سفارش‌ها</a></li>
                            <li><a href="#">گزارش خطای فنی</a></li>
                            <li><a href="#">پیشنهاد امکان جدید</a></li>
                            <li><a href="#">API لنجوود</a></li>
                        </ul>
                    </div>

                    <!-- Buy & Sell Links -->
                    <div class="col-lg-3 col-md-6 col-12 order-lg-3 order-md-3 order-3  mb-4 mb-lg-0">
                        <h5 class="footer-column-title">خرید و فروش</h5>
                        <ul class="list-unstyled footer-links">
                            <li><a href="#">فروش در لنجوود</a></li>
                            <li><a href="#">کیف پول من</a></li>
                            <li><a href="#">مدیریت غرفه</a></li>
                        </ul>
                    </div>

                    <!-- Social Media Links -->
                    <div class="col-lg-3 col-md-6 col-12 order-lg-4 order-md-4 order-4   mb-4 mb-lg-0">
                        <h5 class="footer-column-title">شبکه‌های اجتماعی</h5>
                        <ul class="list-unstyled footer-links social-links">
                            <li><a href="#"><i class="fab fa-linkedin me-2"></i>لینکدین</a></li>
                            <li><a href="#"><i class="fab fa-instagram me-2"></i>اینستاگرام</a></li>
                            <li><a href="#"><i class="fab fa-telegram-plane me-2"></i>تلگرام</a></li>
                            <li><a href="#"><i class="fas fa-check-circle me-2"></i>بله</a></li>
                            <li><a href="#"><i class="fas fa-eject me-2"></i>ایتا</a></li>
                        </ul>
                    </div>
                    <!--<div-->
                    <!--    class="col-lg-4 col-md-6 col-12 order-lg-4 order-md-4 order-4 text-center   mb-4 mb-lg-0" style="display:none">-->
                    <!--    <img src="/img/enamad.png" alt="نماد اعتماد الکترونیکی" class="img-fluid trust-badge-item">-->
                    <!--    <img src="/img/namad-01.png" alt="نشان ملی ثبت رسانه‌های دیجیتال"-->
                    <!--        class="img-fluid trust-badge-item">-->
                    <!--    <img src="/img/enamad.png" alt="نماد اعتماد الکترونیکی" class="img-fluid trust-badge-item">-->
                    <!--</div>-->

                </div>

                <div class="row align-items-center py-4 footer-middle-section">
                    <!-- Email Subscription -->
                    <div class="col-lg-4 col-md-6 col-12 order-lg-1 order-md-1 order-1 text-center   mb-4 mb-lg-0">
                        <h5 class="footer-column-title mb-3">ایمیلت رو وارد کن تا از تخفیف‌ها باخبر شی</h5>
                        <div class="input-group email-subscribe-input">
                            <input type="email" class="form-control" placeholder="ایمیل" aria-label="ایمیل"
                                style="border-radius: 7px;">
                            <button class="btn btn-primary " type="button"
                                style="border-radius: 7px; margin-right: 2px;">ثبت</button>
                        </div>
                    </div>

                    <!-- Basalam About Text -->
                    <div class="col-lg-8 col-md-6 col-12 order-lg-2 order-md-2 order-2 text-center text-lg-start ">
                        <h5 class="footer-column-title mb-3" style="text-align: right;">لنجوود یه بازار بی‌مرز و پر از
                            زندگی!</h5>
                        <p class="footer-description" style="text-align: right;">
                            لورم ایپسوم متن ساختگی با تولید سادگی نامفهوم از صنعت چاپ، و با استفاده از طراحان گرافیک
                            است،
                            چاپگرها و متون بلکه روزنامه و مجله در ستون و سطرآنچنان که لازم است، و برای شرایط فعلی
                            تکنولوژی
                            مورد نیاز، و کاربردهای متنوع با هدف بهبود ابزارهای کاربردی می باشد، کتابهای زیادی در شصت و
                            سه
                            درصد گذشته حال و آینده، شناخت فراوان جامعه و متخصصان را می طلبد.
                        </p>
                    </div>
                </div>
            </div>

        </footer>
    </main>

    <!-- end::main content -->

    <!-- Plugin scripts -->
    <script src="{{ asset('style/vendors/bundle.js') }}"></script>

    <!-- Circle progress -->
    <script src="{{ asset('style/vendors/circle-progress/circle-progress.min.js') }}"></script>


    <!-- Slick -->
    <script src="{{ asset('style/vendors/slick/slick.min.js') }}"></script>

    <!-- Vamp -->
    <script src="{{ asset('style/vendors/vmap/jquery.vmap.min.js') }}"></script>
    <script src="{{ asset('style/vendors/vmap/maps/jquery.vmap.usa.js') }}"></script>
    <script src="{{ asset('style/assets/js/examples/vmap.js') }}"></script>

    <!-- Dashboard scripts -->
    <script src="{{ asset('style/assets/js/examples/dashboard.js') }}"></script>
    <div class="colors">
        <!-- To use theme colors with Javascript -->
        <div class="bg-primary"></div>
        <div class="bg-primary-bright"></div>
        <div class="bg-secondary"></div>
        <div class="bg-secondary-bright"></div>
        <div class="bg-info"></div>
        <div class="bg-info-bright"></div>
        <div class="bg-success"></div>
        <div class="bg-success-bright"></div>
        <div class="bg-danger"></div>
        <div class="bg-danger-bright"></div>
        <div class="bg-warning"></div>
        <div class="bg-warning-bright"></div>
    </div>

    <!-- App scripts -->
    <script src="{{ asset('style/assets/js/app.js') }}"></script>


    <!-- {{-- validation --}} -->

    <script>
        //  Form Validation
        window.addEventListener('load', function () {
            // Fetch all the forms we want to apply custom Bootstrap validation styles to
            var forms = document.getElementsByClassName('needs-validation');
            // Loop over them and prevent submission
            var validation = Array.prototype.filter.call(forms, function (form) {
                form.addEventListener('submit', function (event) {
                    if (form.checkValidity() === false) {
                        event.preventDefault();
                        event.stopPropagation();
                    }
                    form.classList.add('was-validated');
                }, false);
            });
        }, false);
    </script>
    <!-- Select2 -->
    <script src="{{ asset('style/vendors/select2/js/select2.min.js') }}"></script>
    <script src="{{ asset('style/assets/js/examples/select2.js') }}"></script>


    <!--<section id="footer" style="background-color:#e7ebee">-->
    <!--    <hr>-->
    <!--    <div class="container">-->
    <!--        <div class="row text-center text-xs-center text-sm-left text-md-left ">-->
    <!--            <div class="col-2"></div>-->
    <!--            <div class="col-xs-12 col-sm-4 col-md-2 text-xs-center text-md-right">-->
    <!--                <h5>ارتباط با ما</h5>-->
    <!--                <ul class="list-unstyled quick-links" dir="rtl">-->

    <!--                    <li class="ml-2"><a href="https://www.instagram.com/lenjwood.ir">-->
    <!--                        <i class="bi bi-instagram"></i>-->
    <!--                        lenjwood.ir </a></li>-->
    <!--                </ul>-->
    <!--            </div>-->
    <!--            <div class="col-xs-12 col-sm-4 col-md-8 text-center" >-->
    <!--                <h5>درباره ما</h5>-->
    <!--                <ul class="list-unstyled quick-links">-->
    <!--                    <p style="font-size: smaller;text-align: justify;">لنج‌وود یک پلتفرم تخصصی است که با هدف مکانیزه کردن فرآیندهای کسب‌وکار در صنعت چوب طراحی شده است.این سایت ارتباط بین تولیدکنندگان، تامین‌کنندگان و مشتریان را تسهیل می‌کند و ابزارهای حرفه‌ای برای صدور فاکتور، معرفی همکاران و فروش آنلاین را در اختیار شما قرار می‌دهد.با لنج‌وود،-->
    <!--                     کسب‌وکار چوب شما سریع‌تر، دقیق‌تر و هوشمندتر پیش خواهد رفت.</p>-->
    <!--                </ul>-->
    <!--            </div>-->

    <!--        </div>-->


    <!--</section>-->




    <script type="text/javascript">
        ! function () {
            var i = "b17NiB",
                a = window,
                d = document;

            function g() {
                var g = d.createElement("script"),
                    s = "https://www.goftino.com/widget/" + i,
                    l = localStorage.getItem("goftino_" + i);
                g.async = !0, g.src = l ? s + "?o=" + l : s;
                d.getElementsByTagName("head")[0].appendChild(g);
            }
            "complete" === d.readyState ? g() : a.attachEvent ? a.attachEvent("onload", g) : a.addEventListener("load", g, !
                1);
        }();
    </script>

    <!-- footer -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // فقط در موبایل (عرض کمتر از 768px) فعال شود
            function isMobile() {
                return window.innerWidth <= 768;
            }

            function initAccordionFooter() {
                if (!isMobile()) return;

                // انتخاب تمام عنوان‌های فوتر
                const footerTitles = document.querySelectorAll('.footer-column-title');

                footerTitles.forEach(title => {
                    // حذف event listener قبلی (اگر وجود داشته)
                    title.removeEventListener('click', handleTitleClick);
                    // اضافه کردن event listener جدید
                    title.addEventListener('click', handleTitleClick);

                    // پیدا کردن لیست مربوط به این عنوان
                    const parentCol = title.closest('.col-12');
                    const linksList = parentCol.querySelector('.footer-links');

                    // در موبایل، همه لیست‌ها بسته باشند (به جز شبکه‌های اجتماعی - اختیاری)
                    if (linksList && !title.closest('.social-links')) {
                        linksList.classList.remove('show');
                        title.classList.remove('active');
                    } else if (linksList && title.closest('.social-links')) {
                        // شبکه‌های اجتماعی در موبایل باز باشد (اختیاری)
                        linksList.classList.add('show');
                        title.classList.add('active');
                    }
                });
            }

            function handleTitleClick(event) {
                const title = event.currentTarget;
                const parentCol = title.closest('.col-12');
                const linksList = parentCol.querySelector('.footer-links');

                if (!linksList) return;

                // بستن/باز کردن لیست فعلی
                linksList.classList.toggle('show');
                title.classList.toggle('active');

                // (اختیاری) بستن سایر لیست‌ها - برای باز بودن فقط یکی
                const allTitles = document.querySelectorAll('.footer-column-title');
                allTitles.forEach(otherTitle => {
                    if (otherTitle !== title) {
                        const otherParent = otherTitle.closest('.col-12');
                        const otherList = otherParent.querySelector('.footer-links');
                        if (otherList && otherList.classList.contains('show')) {
                            otherList.classList.remove('show');
                            otherTitle.classList.remove('active');
                        }
                    }
                });
            }

            // اجرای اولیه
            initAccordionFooter();

            // در هنگام تغییر سایز صفحه
            let resizeTimer;
            window.addEventListener('resize', function () {
                clearTimeout(resizeTimer);
                resizeTimer = setTimeout(function () {
                    initAccordionFooter();
                    // در دسکتاپ، همه لیست‌ها را نمایش بده
                    if (window.innerWidth > 768) {
                        const allLists = document.querySelectorAll('.footer-links');
                        const allTitles = document.querySelectorAll('.footer-column-title');
                        allLists.forEach(list => {
                            list.style.display = '';
                            list.classList.remove('show');
                        });
                        allTitles.forEach(title => {
                            title.classList.remove('active');
                        });
                    }
                }, 250);
            });
        });
    </script>

</body>

</html>