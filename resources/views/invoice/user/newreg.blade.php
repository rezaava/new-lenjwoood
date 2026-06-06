<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>ورود</title>
    <!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"> -->
    <!-- اینترنت -->
         <script src="https://lib.arvancloud.ir/bootstrap-icons/1.9.1/font/bootstrap-icons.min.css" crossorigin="anonymous"
        referrerpolicy="no-referrer"></script>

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
        <form action="/login2" method="post" id="verifyForm" style="text-align: right">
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

    <div class="form-group" dir="ltr">
    <h4 for="code" style="margin:30px 0;" dir="rtl">کد تایید</h4>
    <span style="color:#676767" dir="rtl">کد تایید برای شماره {{ $mobile }} پیامک شد.</span>

    <div class="code-container"
         style="margin-top: 20px; display:flex; justify-content:center; gap:10px; direction:ltr;">
        <input type="text" maxlength="1" class="code-box form-control text-center"
               style="width:50px; font-size:24px;">
        <input type="text" maxlength="1" class="code-box form-control text-center"
               style="width:50px; font-size:24px;">
        <input type="text" maxlength="1" class="code-box form-control text-center"
               style="width:50px; font-size:24px;">
        <input type="text" maxlength="1" class="code-box form-control text-center"
               style="width:50px; font-size:24px;">
        <input type="text" maxlength="1" class="code-box form-control text-center"
               style="width:50px; font-size:24px;">
    </div>

    <input type="hidden" name="code" id="finalCode">
</div>


    <!-- <button class="btn btn-primary btn-block mt-4">ورود</button> -->
</form>


    </div>
    <!-- Plugin scripts -->
    <script src="{{ asset('style/vendors/bundle.js') }}"></script>

    <!-- App scripts -->
    <script src="{{ asset('style/assets/js/app.js') }}"></script>


</body>
<script>
const inputs = document.querySelectorAll(".code-box");
const finalCode = document.getElementById("finalCode");
const form = document.getElementById("verifyForm");

// حرکت خودکار بین فیلدها
inputs.forEach((input, index) => {
    input.addEventListener("input", (e) => {
        if (e.target.value.length === 1 && index < inputs.length - 1) {
            inputs[index + 1].focus();
        }
        combineCode();
    });

    input.addEventListener("keydown", (e) => {
        if (e.key === "Backspace" && !e.target.value && index > 0) {
            inputs[index - 1].focus();
        }
    });
});

// ترکیب مقادیر در input مخفی
function combineCode() {
    let code = "";
    inputs.forEach(input => code += input.value);
    finalCode.value = code;
}

// ارسال خودکار در صورت پر شدن کامل
form.addEventListener("input", () => {
    let code = "";
    inputs.forEach(input => code += input.value);
    if (code.length === 5) {
        form.submit();
    }
});

</script>

</html>
