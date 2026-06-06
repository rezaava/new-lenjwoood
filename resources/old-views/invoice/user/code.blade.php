<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta http-equiv="X-UA-Compatible" content="ie=edge">
	<title>بازنشانی رمز</title>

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

		<h5>بازیابی رمز عبور</h5>

		<!-- form -->
		<form action="/new-password" method="post">
			@CSRf
            
			<div class="form-group">
				<input type="text" name="mobile" class="form-control text-left" placeholder="شماره موبایل" dir="ltr" required autofocus>
			</div>
			<div class="form-group">
				<input type="text" name="national" class="form-control text-left" placeholder="کد ملی" dir="ltr" required>
			</div>
			<button class="btn btn-primary btn-block"type="submit">تایید</button>
			
			<hr>
			
		</form>
		<!-- ./ form -->

	</div>

	<!-- Plugin scripts -->
	<script src="{{asset('style/vendors/bundle.js')}}"></script>

	<!-- App scripts -->
	<script src="{{asset('style/assets/js/app.js')}}"></script>
</body>

</html>
