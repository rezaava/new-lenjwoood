{{-- @extends('layout.master')
@section('content')
<div class=" ">

    <div class="row">
        <div class="col-md-6 mb-0">
            <div class="card responsive-card">
                <div class="card-body" style="text-align:center">

                    <a href="/invoice">
                        <img src="{{ asset('style/assets/media/image/invoice.png') }}" class="card-img-top" alt="..."
                            style="width:149px">
                    </a>

                    <div class="card-title" style="text-align:center">
                        <h5>ثبت فاکتور</h5>
                        <p class="">با ورود به این بخش و وارد کردن متراژ و تعداد متریال های مورد استفاده در ساخت
                            کابینت می توان قیمت نهایی پروژه را به صورت دقیق محاسبه کنید.</p>
                    </div>

                </div>
            </div>
        </div>


        <div class="col-md-6 mb-0">
            <div class="card responsive-card">
                <div class="card-body" style="text-align:center">
                    <a href="/search">
                        <img src="{{ asset('style/assets/media/image/bank.png') }}" class="card-img-top" alt="..."
                            style="width:149px"></a>
                    <div class="card-title" style="text-align:center">

                        <h5>بانک اطلاعات</h5>
                        <p class="">
                            در این بخش می توانید اطلاعات جامع خود را ثبت کنید تا دیگران از ان بهره برداری کنند.وهمجنین
                            از اطلاعات ثبت شده برای اشنایی با همکاران استفاده نمایید.
                        </p>
                    </div>

                </div>
            </div>
        </div>




    </div>
</div>
@endsection --}}



<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لنج وود</title>

    <!-- Bootstrap 5 -->
    <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"> -->
    <!-- Bootstrap Icons -->
    <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet"> -->


    <!-- اینترنت ملی -->
    <script src="{{ asset('css/bootstrap.bundle.min.js') }}" crossorigin="anonymous" referrerpolicy="no
        -referrer"></script>
    <link href="{{asset('css/bootstrap.rtl.min.css')}}" rel="stylesheet">
    <!-- <script src="https://lib.arvancloud.ir/twitter-bootstrap/5.2.3/js/bootstrap.min.js" crossorigin="anonymous"
        referrerpolicy="no-referrer"></script>
    <script src="https://lib.arvancloud.ir/bootstrap-icons/1.9.1/font/bootstrap-icons.min.css" crossorigin="anonymous"
        referrerpolicy="no-referrer"></script> -->


    <style>
          
        body {
            background-color: #fff;
            font-family: sans-serif;
        }

        .navbar {
            background-color: #f3f3f4;
        }

        .btn-login {
            background-color: #5b65e1;
            color: #fff;
            border-radius: 8px;
            padding: 6px 16px;
        }

        .hero-box {
            background: url('style/assets/media/new/map_world.png') no-repeat center;
            /* background-position-x: 320px;
            background-position-y: 185px; */
            background-color: #5b65e1;
            border-radius: 20px;
            color: white;
            padding: 2rem;
            padding-left: 100px;
        }

        .hero-box h1 {
            font-weight: bold;
        }

        .btn-orange {
            background-color: #f38819;
            color: white;
            border-radius: 8px;
            font-size: 14px;
            padding: 5px 12px;
        }

        .service-card {
            background-color: #5b65e1;
            border-radius: 16px;
            color: white;
            padding: 1.5rem 1rem;
            text-align: center;
            transition: transform 0.3s;
            height: 100%;
        }

        .service-icon {
            font-size: 2rem;
            background-color: #00bfcb;
            color: white;
            border-radius: 10px;
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .service-card:hover {
            transform: translateY(-5px);
        }

        footer {
            background-color: #f3f3f4;
            padding: 1rem;
            text-align: center;
            color: #333;
            font-size: 14px;
        }

        .cards-row {
            background-color: #f3f3f4;
        }

        li.nav-item {
            display: flex;
            align-items: center;
        }
            
/* استایل‌های ریسپانسیو حرفه‌ای برای کلاس imgMap بدون تغییر در HTML */
.imgMap,
#imgMap,
img[id="imgMap"] {
    max-width: 100%;
    height: auto;
    width: auto;
    /* عرض اولیه رو نادیده میگیریم اما نسبت تصویر حفظ میشه */
    
    /* ===== استایل‌های خاص اضافه شده ===== */
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    filter: drop-shadow(0 8px 12px rgba(0, 0, 0, 0.15));
    cursor: pointer;
}

/* افکت هوشمند hover با زوم ملایم */
#imgMap:hover,
.imgMap:hover {
    transform: scale(1.03) translateY(-3px);
    filter: drop-shadow(0 12px 20px rgba(91, 101, 225, 0.3));
}

/* ===== انیمیشن شناور ملایم (اختیاری - خیلی خاص) ===== */
@keyframes gentleFloat {
    0% {
        transform: translateY(0px);
    }
    50% {
        transform: translateY(-6px);
    }
    100% {
        transform: translateY(0px);
    }
}

/* فعال کردن انیمیشن شناور برای نقشه (می‌تونید کامنت کنید اگر نمیخواید) */
#imgMap {
    animation: gentleFloat 3s ease-in-out infinite;
}

/* تنظیمات مخصوص موبایل برای کل باکس hero-box */
@media (max-width: 768px) {
    .hero-box {
        padding: 1.5rem !important;
        /* ریسپانسیوتر کردن پدینگ */
        text-align: center;
        border-radius: 20px;
        overflow: hidden;
    }

    .hero-box .d-flex {
        flex-direction: column !important;
        align-items: center !important;
        text-align: center;
    }

    .hero-box .me-5 {
        margin-right: 0 !important;
        margin-top: 1rem;
    }

    #imgMap,
    .imgMap {
        max-width: 70%;
        /* در موبایل تصویر کوچک‌تر و خوش‌فرم */
        margin-bottom: 1rem;
    }
    
    /* کاهش افکت hover در موبایل برای تجربه بهتر لمس */
    #imgMap:hover,
    .imgMap:hover {
        transform: scale(1.01) translateY(-2px);
    }
    
    /* کاهش شدت انیمیشن در موبایل */
    #imgMap {
        animation: gentleFloat 2.5s ease-in-out infinite;
    }
    
    @keyframes gentleFloat {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-3px); }
    }

    .hero-box .text-start {
        text-align: center !important;
    }
}

/* تنظیمات ویژه برای تبلت */
@media (min-width: 769px) and (max-width: 1024px) {
    #imgMap,
    .imgMap {
        max-width: 85%;
    }
    
    .hero-box {
        padding: 2rem;
    }
}
/* نسخه خیلی کلفت */
.navbar-toggler-icon {
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='%231a2374' stroke-linecap='round' stroke-miterlimit='10' stroke-width='3' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e") !important;
}
.navbar-toggler {
    border: 2px solid #2d39a0 !important;
}
/* تنظیمات برای صفحه‌های خیلی بزرگ (4K) */
@media (min-width: 1920px) {
    #imgMap,
    .imgMap {
        max-width: 90%;
    }
}

/* ============================================ */
/* === استایل‌های ریسپانسیو اضافه شده جدید === */
/* ============================================ */

/* ریسپانسیو برای کل صفحه - سایز موبایل */
@media (max-width: 576px) {
    /* نوار منو */
    .responsive-navbar .container {
        flex-wrap: wrap;
    }
    
    /* لوگو */
    .responsive-navbar a img {
        width: 80px ;
    
    
    /* دکمه ورود */
    .btn-login {
        padding: 4px 12px;
        font-size: 12px;
    }
    
    /* hero section */
    .responsive-hero {
        padding: 1rem !important;
    }
    
    .responsive-hero h1 {
        font-size: 1.5rem !important;
    }
    
    .responsive-hero h3 {
        font-size: 1rem !important;
    }
    
    .responsive-hero p {
        font-size: 12px;
    }
    
    /* تصویر نقشه */
    .responsive-map {
        max-width: 150px !important;
    }
    
    /* کارت‌های اول (ثبت فاکتور و بانک اطلاعات) */
    .responsive-card .card-body img {
        width: 80px !important;
    }
    
    .responsive-card .card-title h5 {
        font-size: 1rem;
    }
    
    .responsive-card .card-title p {
        font-size: 12px;
    }
    
    /* سرویس کارت‌ها */
    .responsive-service-card {
        padding: 1rem 0.5rem !important;
    }
    
    .responsive-service-card h5 {
        font-size: 12px !important;
    }
    
    .responsive-service-card img {
        width: 35px !important;
    }
    
    .responsive-service-card .btn-orange {
        font-size: 9px !important;
        padding: 3px 8px !important;
    }
    
    /* فوتر */
    footer {
        font-size: 11px;
        padding: 0.75rem;
    }
}

/* سایز تبلت */
@media (min-width: 577px) and (max-width: 768px) {
    .responsive-hero {
        padding: 1.5rem !important;
    }
    
    .responsive-map {
        max-width: 180px !important;
    }
    
    .responsive-card .card-body img {
        width: 110px !important;
    }
    
    .responsive-service-card {
        padding: 1.2rem 0.8rem !important;
    }
    
    .responsive-service-card h5 {
        font-size: 14px !important;
    }
    
    .responsive-service-card img {
        width: 42px !important;
    }
}

/* سایز تبلت بزرگ */
@media (min-width: 769px) and (max-width: 992px) {
    .responsive-map {
        max-width: 200px !important;
    }
    
    .responsive-service-card {
        padding: 1.3rem 0.8rem !important;
    }
}

/* سایز دسکتاپ کوچک */
@media (min-width: 993px) and (max-width: 1200px) {
    .hero-box {
        padding-left: 60px !important;
    }
}

/* صفحه‌های خیلی بزرگ (4K) */
@media (min-width: 1920px) {
    .container {
        max-width: 1600px !important;
    }
    
    .hero-box h1 {
        font-size: 3rem !important;
    }
    
    .responsive-map {
        max-width: 300px !important;
    }
    
    .service-card {
        padding: 2rem 1.5rem !important;
    }
}

/* حالت افقی موبایل */
@media (max-width: 768px) and (orientation: landscape) {
    .responsive-hero {
        padding: 0.8rem !important;
    }
    
    .responsive-map {
        max-width: 120px !important;
    }
    
    .responsive-service-card {
        padding: 0.6rem 0.4rem !important;
    }
    
    .responsive-service-card h5 {
        font-size: 11px !important;
    }
}

/* بهبود نمایش منو در موبایل */
@media (max-width: 991px) {
    .navbar-collapse {
        max-height: 80vh;
        overflow-y: auto;
        margin-top: 1rem;
    }
    
    .navbar-nav .nav-link {
        padding: 8px 0 !important;
    }
}

/* بهبود فاصله‌ها در کل صفحه */
@media (max-width: 768px) {
    .container {
        padding-left: 15px !important;
        padding-right: 15px !important;
    }
    
    .my-5 {
        margin-top: 1.5rem !important;
        margin-bottom: 1.5rem !important;
    }
    
    .pt-4 {
        padding-top: 0.75rem !important;
    }
    
    .p-4 {
        padding: 0.75rem !important;
    }
}

/* responsive card های اولیه */
@media (max-width: 768px) {
    .row .col-md-6 {
        margin-bottom: 1rem !important;
    }
    
    .card-body {
        padding: 1rem !important;
    }
}
/* ===== استایل ریسپانسیو برای btn-orange ===== */

/* موبایل کوچک (کمتر از 576px) */
@media (max-width: 576px) {
    .span.btn-orange,
    .btn-orange {
        font-size: 8px !important;
        padding: 3px 6px !important;
        border-radius: 6px !important;
        white-space: nowrap !important;
        display: inline-block !important;
    }
}

/* موبایل (576px تا 768px) */
@media (min-width: 577px) and (max-width: 768px) {
    .span.btn-orange,
    .btn-orange {
        font-size: 9px !important;
        padding: 4px 8px !important;
    }
}

/* تبلت (768px تا 992px) */
@media (min-width: 769px) and (max-width: 992px) {
    .span.btn-orange,
    .btn-orange {
        font-size: 11px !important;
        padding: 4px 10px !important;
    }
}

/* حالت افقی موبایل */
@media (max-width: 768px) and (orientation: landscape) {
    .span.btn-orange,
    .btn-orange {
        font-size: 7px !important;
        padding: 2px 5px !important;
    }
}

/* برای موبایل‌های خیلی باریک (کمتر از 400px) */
@media (max-width: 400px) {
    .span.btn-orange,
    .btn-orange {
        font-size: 7px !important;
        padding: 2px 4px !important;
    }
}
    </style>
</head>

<body>

    <!-- Navbar با کلاس responsive-navbar اضافه شده -->
    <div class="container pt-4">
        <nav class="navbar navbar-expand-lg rounded-4 py-3 px-4 responsive-navbar">
            <div class="container">
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse justify-content-between" id="navbarNav">
                    <ul class="navbar-nav pe-0">
                        @if (\Illuminate\Support\Facades\Auth::user())
                            <li class="nav-item">
                                <a href="/profile" class="nav-link" style=" color: #31507d;">
                                    <img src="{{ asset('user.svg') }}" alt="profile" class="mr-3" width="45px">
                                    @if (Auth::user()->name)
                                        {{ Auth::user()->name . ' ' . Auth::user()->family }}
                                    @else
                                        تکمیل پروفایل
                                    @endif
                                </a>
                            </li>
                        @else
                            <li class="nav-item"><a href="/login" class="btn btn-login">ورود</a></li>
                        @endif
                        <!-- <li class="nav-item"><a class="nav-link" href="#">فروشگاه</a></li> -->
                        <li class="nav-item"><a class="nav-link" href="#" style="         color: #31507d;">همکاری</a></li>
                        <li class="nav-item"><a class="nav-link" href="#" style="         color: #31507d;">درباره ما</a></li>
                        <li class="nav-item"><a class="nav-link" style="         color: #31507d;" href="@if ($role == 'modir')
                            /UserList
                        @elseif ($role == 'user')
                        /payslip/{{$user->id}}
                            @endif
                    
                        ">فیش حقوقی</a></li>

                        <li class="nav-item"><a class="nav-link" href="#" style="         color: #31507d;">تماس با ما</a></li>
                        <!-- <li class="nav-item">
                            <a href="/" class="nav-link">
                                صفحه اصلی
                            </a>
                        </li> -->

                        @if (\Illuminate\Support\Facades\Auth::user() && \Illuminate\Support\Facades\Auth::user()->hasRole('admin'))

                            <li class="nav-item">
                                <a class="nav-link" href="/invoice/list" style=" color: #31507d;">لیست
                                    فاکتور ها</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" href="/users/list" style=" color: #31507d;">لیست
                                    کاربران</a>
                            </li>
                        @else
                            @if (\Illuminate\Support\Facades\Auth::user())
                                <li class="nav-item">
                                    <a class="nav-link" href="/invoice/list" style=" color: #31507d;">
                                        لیست فاکتور های من</a>
                                </li>
                            @endif
                        @endif
                        <!-- <li class="nav-item">
                            <a class="nav-link" href="/invoice">ثبت فاکتور</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/search">بانک اطلاعات</a>

                        </li> -->
                    </ul>
                    <a href="#">
                        <img src="{{ asset('style/assets/media/new/logo.png') }}" alt="Logo" width="180" class="me-2">
                    </a>
                </div>
            </div>
        </nav>
    </div>

    <!-- Hero Section با کلاس responsive-hero و responsive-map اضافه شده -->
    <div class="container my-5">
        <div class="hero-box responsive-hero d-flex flex-column flex-md-row align-items-center justify-content-between pe-5">
            <!-- تصویر سمت چپ -->
            <div class="mt-4 mt-md-0 d-flex">
                <img src="{{ asset('style/assets/media/new/map.png') }}" class="imgMap responsive-map" alt="map" width="220">
                <div class="me-5 align-content-center">
                    <h3 class="fw-bold">سفر آغاز شد</h3>
                    <p>سفر شات چوبی خودت رو تا مقصد دنبال کن!</p>
                </div>
            </div>
            <div class="text-start">
                <div class="d-flex align-items-center justify-content-end">
                    <div class="service-icon mb-2">
                        <i class="bi bi-person-badge"></i>
                    </div>
                </div>
                <h1 class="fs-1 mb-2">کاپیتان</h1>
                <!-- <a href="/captain"><button class="btn btn-orange mt-3">ثبت سفارش</button></a> -->
                       <a href="#"><button class="btn btn-orange mt-3">ثبت سفارش(بزودی)</button></a>
            </div>
        </div>
    </div>

    <!-- Services Section با کلاس responsive-service-card اضافه شده -->
    <div class="container my-5">
        <div class="row row-cols-2 row-cols-md-4 g-0 p-2 cards-row rounded-4 responsive-services">
            <div class="col p-4">
                <a href="#" class="text-reset text-decoration-none">
                    <div class="service-card responsive-service-card">
                        <img src="{{ asset('style/assets/media/new/eskele.png') }}" alt="eskele" width="50">
                        <h5 class="fw-bold mt-2">اسکله</h5>
                        <span class="span btn-orange mt-2">فروشگاه(بزودی)</span>
                    </div>
                </a>
            </div>
            <div class="col p-4">
                <a href="/invoice" class="text-reset text-decoration-none">
                    <div class="service-card responsive-service-card">
                        <img src="{{ asset('style/assets/media/new/arshepng.png') }}" alt="eskele" width="50">
                        <h5 class="fw-bold mt-2">عرشه</h5>
                        <span class="span btn-orange mt-2">فاکتور آنلاین</span>
                    </div>
                </a>
            </div>
            <div class="col p-4">
                <a href="/search" class="text-reset text-decoration-none">
                    <div class="service-card responsive-service-card">
                        <img src="{{ asset('style/assets/media/new/wave.png') }}" alt="eskele" width="50">
                        <h5 class="fw-bold mt-2">موج</h5>
                        <span class="span btn-orange mt-2">نیازمندی‌ها</span>
                    </div>
                </a>
            </div>
            <div class="col p-4">
                <a href="#" class="text-reset text-decoration-none">
                    <div class="service-card responsive-service-card">
                        <img src="{{ asset('style/assets/media/new/fanos.png') }}" alt="eskele" width="50">
                        <h5 class="fw-bold mt-2">فانوس</h5>
                        <span class="span btn-orange mt-2">قرارداد آنلاین(بزودی)</span>
                    </div>
                </a>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        همه‌ی حقوق برای بازار لنج وود محفوظ است © 1402
    </footer>

</body>

</html>