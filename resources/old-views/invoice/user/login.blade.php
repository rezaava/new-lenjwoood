<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>ورود</title>

    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ asset('style/assets/media/image/favicon.png') }}">

    <!-- Theme Color -->
    <meta name="theme-color" content="#5867dd">

    <!-- Plugin styles -->
    <link rel="stylesheet" href="{{ asset('style/vendors/bundle.css') }}" type="text/css">

    <!-- App styles -->
    <link rel="stylesheet" href="{{ asset('style/assets/css/app.css') }}" type="text/css">
</head>

<body class="form-membership" style="padding: 0 !important">

    <!-- begin::page loader-->
    <div class="page-loader">
        <div class="spinner-border"></div>
    </div>
    <!-- end::page loader -->

    <div class="form-wrapper">

        <!-- logo -->
        <div class="logo">
            <img src="{{ asset('style/assets/media/image/logo_new.png') }}" alt="image">
        </div>
        <!-- ./ logo -->

        {{-- <h5><i class="bi bi-person"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                    fill="currentColor" class="bi bi-person" viewBox="0 0 16 16">
                    <path
                        d="M8 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6m2-3a2 2 0 1 1-4 0 2 2 0 0 1 4 0m4 8c0 1-1 1-1 1H3s-1 0-1-1 1-4 6-4 6 3 6 4m-1-.004c-.001-.246-.154-.986-.832-1.664C11.516 10.68 10.289 10 8 10s-3.516.68-4.168 1.332c-.678.678-.83 1.418-.832 1.664z" />
                </svg></i>ورود / ثبت نام
            </h5> --}}
        <!-- form -->
        <form action="/login" method="post" style="text-align: right;">
            @CSRF

            <div class="form-group" style="margin-top: 30px">
                <label for="mobile">شماره موبایل خود را وارد کنید</label>
                <input type="text" name="mobile" id="mobile" class="form-control text-center"
                    placeholder="شماره موبایل" dir="ltr" required autofocus>
                @if ($errors->any())
                    @foreach ($errors->all() as $error)
                        <span style="color:red">{{ $error }}</span>
                    @endforeach
                @endif
                @if (Session::has('fail'))
                    <h6 style="color:red">{{ Session::get('fail') }}</h6>
                @endif
            </div>
            <!-- <div class="form-group">
    <input type="password" name="password" class="form-control text-left" placeholder="رمز عبور" dir="ltr" required>
   </div>
-->
            {{-- <div class="form-group d-sm-flex justify-content-between text-left mb-4">

                <a class="d-block mt-2 mt-sm-0 line-height-28" href="/new-code">بازنشانی رمز عبور</a>
            </div> --}}
            <button class="btn btn-primary btn-block">ادامه</button>

            {{-- <hr> --}}
            <!-- <a href="/new" class="btn btn-outline-light btn-sm">هم اکنون ثبت نام کنید!</a> -->
            <p class=" mt-2" style="text-overflow: clip;font-size: 10px;font-weight: 300;">ورود شما به معنای پذیرش شرایط لنج‌ وود و قوانین حریم‌خصوصی است.</p>
        </form>
        <!-- ./ form -->

    </div>
    <!-- Plugin scripts -->
    <script src="{{ asset('style/vendors/bundle.js') }}"></script>

    <!-- App scripts -->
    <script src="{{ asset('style/assets/js/app.js') }}"></script>


</body>

</html>
