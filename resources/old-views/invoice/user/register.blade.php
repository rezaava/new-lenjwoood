<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta http-equiv="X-UA-Compatible" content="ie=edge">
	<title>ثبت نام</title>

	<!-- Favicon -->
	<link rel="shortcut icon" href="{{asset('style/assets/media/image/favicon.png')}}">

	<!-- Theme Color -->
	<meta name="theme-color" content="#5867dd">

	<!-- Plugin styles -->
	<link rel="stylesheet" href="{{asset('style/vendors/bundle.css')}}" type="text/css">

	<!-- App styles -->
	<link rel="stylesheet" href="{{asset('style/assets/css/app.css')}}" type="text/css">
</head>

<body class="form-membership">

	<!-- begin::page loader-->
	<div class="page-loader">
		<div class="spinner-border"></div>
	</div>
	<!-- end::page loader -->

	<div class="form-wrapper">

		<!-- logo -->
		<div class="logo">
			<img src="{{asset('style/assets/media/image/newlogo.png')}}" alt="image">
		</div>
		<!-- ./ logo -->

		<h5><i class="bi bi-person"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-person" viewBox="0 0 16 16">
					<path d="M8 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6m2-3a2 2 0 1 1-4 0 2 2 0 0 1 4 0m4 8c0 1-1 1-1 1H3s-1 0-1-1 1-4 6-4 6 3 6 4m-1-.004c-.001-.246-.154-.986-.832-1.664C11.516 10.68 10.289 10 8 10s-3.516.68-4.168 1.332c-.678.678-.83 1.418-.832 1.664z" />
				</svg></i>ثبت نام</h5>

		<!-- form -->
		<hr>
		<form action="/register" method="post">
			@CSRF
		
			
			 <div class="form-group">
				<label for="">رمز جدید </label>
				<input type="password" class="form-control text-left" id="" placeholder="رمز عبور" name="password" dir="ltr" required>
			</div> 
			 <div class="form-group">
			<label for="">تکرار رمز جدید </label>
				<input type="password" name="password_confirmation" placeholder="تکرار رمز" class="form-control">
			</div>
			<button class="btn btn-primary btn-block">ثبت نام</button>
			<hr>
			<p class="text-muted">حساب کاربری دارید؟</p>
			<a href="/login" class="btn btn-outline-light btn-sm">وارد شوید!</a>
		</form>
		<!-- ./ form -->

	</div>

	<!-- Plugin scripts -->
	<script src="{{asset('style/vendors/bundle.js')}}"></script>

	<!-- App scripts -->
	<script src="{{asset('style/assets/js/app.js')}}"></script>

	

</body>

</html>