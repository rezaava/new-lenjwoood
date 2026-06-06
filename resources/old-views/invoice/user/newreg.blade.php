<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>ورود</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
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
        <div style="text-align: right">
            <a href="/login">
                <i class="bi bi-arrow-right" style="font-size: 22px;"></i>
            </a>
        </div>


        <!-- form -->
        <form action="/login2" method="post" style="text-align: right">
            @CSRF
            <div class="form-group d-none">
                <label for="">شماره موبایل :</label>
                <input type="text" value="{{ $mobile }}" name="mobile" class="form-control text-left"
                    placeholder="شماره موبایل" dir="ltr" required autofocus>
                @if ($errors->any())
                    @foreach ($errors->all() as $error)
                        <span style="color: red;">{{ $error }}</span>
                    @endforeach
                @endif
            </div>
            <div class="form-group">
                <h4 for="code" style="margin:30px 0;">کد تایید</h4>
                <span style="color:#676767">کد تایید برای شماره {{ $mobile }} پیامک شد.</span>
                <input type="text" id="code" name="code" class="form-control text-center" maxlength="5" placeholder="کد تایید" style="margin-top: 20px;letter-spacing: 25px;"
                    dir="ltr" required>
            </div>
            <button class="btn btn-primary btn-block">ورود</button>
        </form>

    </div>
    <!-- Plugin scripts -->
    <script src="{{ asset('style/vendors/bundle.js') }}"></script>

    <!-- App scripts -->
    <script src="{{ asset('style/assets/js/app.js') }}"></script>

<script>
    $('#code').on('input', function () {
    if ($(this).val().length === 5) {
        $(this).closest('form').submit();
    }
});

</script>
</body>

</html>
