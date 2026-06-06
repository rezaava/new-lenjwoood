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


<!-- <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css"> -->
  <style>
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
      border-radius: 12px;
    }
    .status.success { background: #28a745; color:#fff; }
    .status.danger { background: #dc3545; color:#fff; }
  </style>


  <!-- هدر -->
 
  <div class="container-fluid">
    <div class="row">
    

      <!-- محتوای اصلی -->
      <div class="col-md-12 p-4">

        <!-- جدول درخواست‌ها -->
        <div class="d-flex justify-content-between align-items-center mt-5 mb-3">
          <h5 class="text-right" style="color:#2376f8;">درخواست‌های اندازه‌گیری</h5>
          <div>
            <button class="btn btn-outline-secondary btn-sm">فیلتر</button>
            <button class="btn btn-success btn-sm">خروجی Excel</button>
          </div>
        </div>
        <div class="table-responsive bg-white p-3 rounded shadow-sm">
          <table class="table  align-middle text-center">
            <thead class="table-light" style="background-color: #2d3e50;color:#fff;">
              <tr>
                <th>نام پروژه</th>
                <th>نام مشتری</th>
                <th>تاریخ ثبت</th>
                <th>آدرس</th>
                <th>وضعیت</th>
                <th>عملیات</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>کابینت آشپزخانه مدرن</td>
                <td>احمد رضایی</td>
                <td>1402/08/15 - 14:30</td>
                <td>تهران ولنجک</td>
                <td><span class="status danger">رد شده</span></td>
                <td><button class="btn btn-sm btn-outline-primary">جزئیات</button></td>
              </tr>
              <tr>
                <td>کمد دیواری اتاق خواب</td>
                <td>فاطمه احمدی</td>
                <td>1402/08/14 - 09:15</td>
                <td>تهران نیاوران</td>
                <td><span class="status success">تایید شده</span></td>
                <td><button class="btn btn-sm btn-outline-primary">جزئیات</button></td>
              </tr>
              <tr>
                <td>کابینت حمام</td>
                <td>محمد کریمی</td>
                <td>1402/08/13 - 16:45</td>
                <td>تهران سعادت‌آباد</td>
                <td><span class="status danger">رد شده</span></td>
                <td><button class="btn btn-sm btn-outline-primary">جزئیات</button></td>
              </tr>
              <tr>
                <td>کابینت اداری</td>
                <td>سارا موسوی</td>
                <td>1402/08/12 - 11:20</td>
                <td>تهران تجریش</td>
                <td><span class="status success">تایید شده</span></td>
                <td><button class="btn btn-sm btn-outline-primary">جزئیات</button></td>
              </tr>
              <tr>
                <td>کابینت TV و پذیرایی</td>
                <td>رضا نوری</td>
                <td>1402/08/11 - 13:45</td>
                <td>تهران شهرک غرب</td>
                <td><span class="status success">تایید شده</span></td>
                <td><button class="btn btn-sm btn-outline-primary">جزئیات</button></td>
              </tr>
            </tbody>
          </table>
        </div>

      </div>
    </div>
  </div>

  <!-- آیکون‌ها -->
  <script src="https://kit.fontawesome.com/a076d05399.js"></script>

 @endsection
