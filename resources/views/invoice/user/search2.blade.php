 @extends('layout.master')

@section('li')

<li>
<a @if (Route::is('bank')) class="active" @endif href="#" >مراحل پروژه‌ها</a>
</li>
<li>
<a @if (Route::is('bank')) class="active" @endif href="/measurement_request" >درخواست‌های اندازه‌گیری</a>
</li>
<li>
<a @if (Route::is('bank')) class="active" @endif href="#">گزارش‌ها و آمار</a>
</li>
<li>
<a @if (Route::is('bank')) class="active" @endif href="#">تنظیمات</a>
</li>

@endsection

@section('content')

<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <style>
    body {
      font-family: Vazir, Tahoma, sans-serif;
      background-color: #f5f6fa;
      direction: rtl;
    }
   
    .sidebar {
      background: #fff;
      border-right: 1px solid #ddd;
      min-height: 100vh;
      padding: 20px 10px;
    }
    .sidebar a {
      display: block;
      padding: 10px 15px;
      margin-bottom: 8px;
      color: #333;
      border-radius: 8px;
      text-decoration: none;
      transition: background 0.2s;
      text-align: right;
    }
    .sidebar a:hover {
      background: #007bff;
      color: #fff;
    }
    .card-step {
      text-align: center;
      padding: 20px;
      border-radius: 15px;
      background: #fff;
      box-shadow: 0 2px 6px rgba(0,0,0,0.05);
      transition: transform 0.2s;
    }
    .card-step:hover {
      transform: translateY(-5px);
    }
    .card-step .circle {
      width: 70px;
      height: 70px;
      border-radius: 50%;
      background: #f1f3f6;
      margin: 0 auto 10px;
      display: flex;
      justify-content: center;
      align-items: center;
      font-size: 28px;
      color: #555;
    }
    .status {
      display: inline-block;
      margin-top: 8px;
      padding: 3px 10px;
      font-size: 13px;
      background: #007bff;
      color: #fff;
      border-radius: 12px;
    }
  </style>

  <!-- هدر -->
 
  <div class="container-fluid">
    <div class="row">
      <!-- سایدبار -->
     

      <!-- محتوای اصلی -->
      <div class="col-md-10 p-4">
        <h5 class="mb-4 text-right" style="color: #2376f8;">دسترسی آسان</h5>
        <div class="row">
          <!-- کارت‌ها -->
          <div class="col-md-3 mb-4">
            <div class="card-step">
              <div class="circle"><i class="fa fa-pencil"></i></div>
              <div>طراحی اولیه</div>
              <div class="status">شروع</div>
            </div>
          </div>
          <div class="col-md-3 mb-4">
            <div class="card-step">
              <div class="circle"><i class="fa fa-check"></i></div>
              <div>تایید طراحی</div>
              <div class="status">شروع</div>
            </div>
          </div>
          <div class="col-md-3 mb-4">
            <div class="card-step">
              <div class="circle"><i class="fa fa-calculator"></i></div>
              <div>محاسبه قیمت</div>
              <div class="status">شروع</div>
            </div>
          </div>
          <div class="col-md-3 mb-4">
            <div class="card-step">
              <div class="circle"><i class="fa fa-shopping-cart"></i></div>
              <div>تایید قیمت</div>
              <div class="status">شروع</div>
            </div>
          </div>
          <!-- کارت‌های دیگر -->
        </div>
      </div>
    </div>
  </div>

  <!-- آیکون‌ها -->
  <script src="https://kit.fontawesome.com/a076d05399.js"></script>

 @endsection
