@extends('layout.master')
@section('content')
    <style>
        table.table th,
        table.table td {
            white-space: nowrap;
            font-size: 14px;
            padding: 8px;
        }

        @media (max-width: 576px) {

            table.table th,
            table.table td {
                font-size: 12px;
                padding: 6px;
            }
        }
    </style>
        <div>
            @if($diffDays == 0)
                <div class="packages-section">
                    <h1 class="packages-title">📦 پکیج‌های ویژه</h1>
                    <p class="packages-subtitle">انتخاب بهترین گزینه برای کسب و کار شما</p>

                    <div class="packages-grid">
                        @foreach ($pakages as $value)
                            <!-- پکیج 6 -->
                            <div class="package-card featured">
                                <div class="package-header">
                                    <div class="package-icon">
                                        <i class="fas fa-diamond"></i>
                                    </div>
                                    <h3 class="package-name">{{$value->name}}</h3>
                                    <div class="package-price">
                                        {{ $value->price }} <small>تومان</small>
                                    </div>
                                </div>
                                <div class="package-body">
                                    <a href="/package/{{$value->id}}" class="package-button">
                                        خرید پکیج
                                        <i class="fas fa-shopping-cart" style="margin-right: 5px; font-size: 0.75rem;"></i>
                                    </a>
                                </div>
                            </div>
                        @endforeach

                    </div>
                </div>

            @else

                <div style="background: #eef2ff; 
                    padding: 12px 20px; 
                    border-radius: 12px; 
                    margin-bottom: 20px;
                    border-right: 4px solid #3b82f6;
                    width: fit-content;">
                    <p style="margin: 0; 
                      font-size: 15px; 
                      color: #1e293b;">
                        📅 <strong style="font-size: 22px; 
                                 color: #3b82f6; 
                                 margin-left: 6px;">{{ $diffDays }}</strong>
                        روز از پیج شما فعال می باشد .
                    </p>
                </div>

            @endif
        </div>
        <br>
    <div class="card">
    
        <div class="card-body">
            <div class="card-title d-flex justify-content-between align-items-center" style="	font-weight: bold;
                    font-size: 20px;">
                لیست کاربران
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-body">

                            <a href="/UserAddControl" class="btn btnAdd text-white"> + </a>

                            <div class="table-responsive">
                                <table class="table table-hover align-middle">
                                    <thead class="text-center">
                                        <tr>
                                            <th>ردیف</th>
                                            <th>نام</th>
                                            <th>نام خانوادگی</th>
                                            <th>کد ملی</th>
                                            <th>شماره تماس</th>
                                            <th>فیش حقوقی</th>
                                            <th>حذف</th>
                                            <th>ویرایش</th>
                                        </tr>
                                    </thead>

                                    <tbody class="text-center">
                                        @foreach ($karbarCompany as $key => $karbar)
                                            <tr>
                                                <td>{{ $key + 1 }}</td>
                                                <td>{{ $karbar->user->name }}</td>
                                                <td>{{ $karbar->user->family }}</td>
                                                <td>{{ $karbar->user->national }}</td>
                                                <td>{{ $karbar->user->mobile }}</td>

                                                <td>
                                                    <a href="/payslip/{{ $karbar->user->id }}" class="btn "
                                                        style=" background-color: #249720; color: white;    border: none;">
                                                        فیش حقوقی
                                                    </a>
                                                </td>

                                                <td>
                                                    <a href="/UserDelete/{{ $karbar->user->id }}" class="btn "
                                                        style=" background-color: #ff256d; color: white;    border: none;">
                                                        حذف
                                                    </a>
                                                </td>

                                                <td>
                                                    <a href="/UserEdit/{{ $karbar->user->id }}" class="btn "
                                                        style="background-color: #ffc900; color: white;    border: none;">
                                                        ویرایش
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <a href="/" class="btn btn-back">
                                ↩
                            </a>

                        </div>
                    </div>
                </div>
            </div>

        </div>
        <div class="card-body">
            <div class="card-title d-flex justify-content-between align-items-center" style="font-weight: bold;
                            font-size: 17px;">
                فیش حقوقی {{ $karbar->name }} {{ $karbar->family }}
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-body text-left">



                            <div class="table-responsive">
                                <table class="table table-hover align-middle text-center">
                                    <thead>
                                        <tr>
                                            <th>ردیف</th>
                                            <th>شرکت</th>
                                            <th>سال</th>
                                            <th>ماه</th>
                                            <th>جمع</th>

                                            <th>نمایش</th>

                                        </tr>
                                    </thead>

                                    <tbody>
                                        @foreach ($payslips as $key => $value)
                                                                        <tr>
                                                                            <td>{{ $key + 1 }}</td>

                                                                            <td>{{ $value->modir->name }}</td>

                                                                            <td>{{ $value->year }}</td>

                                                                            <td>
                                                                                {{
                                            [
                                                1 => 'فروردین',
                                                2 => 'اردیبهشت',
                                                3 => 'خرداد',
                                                4 => 'تیر',
                                                5 => 'مرداد',
                                                6 => 'شهریور',
                                                7 => 'مهر',
                                                8 => 'آبان',
                                                9 => 'آذر',
                                                10 => 'دی',
                                                11 => 'بهمن',
                                                12 => 'اسفند'
                                            ][$value->month]
                                                                                                                                                                                                                                                                }}
                                                                            </td>


                                                                            <td>{{ number_format($value->net_payable) }}</td>

                                                                            <td>
                                                                                @if($value->status == 0)
                                                                                    ✕
                                                                                @else
                                                                                    ✓
                                                                                @endif
                                                                            </td>





                                                                            <td>
                                                                                <a href="/payslipShow/{{ $value->id }}" class="btn "
                                                                                    style="background-color: #249720; color: white;    border: none;">
                                                                                    نمایش
                                                                                </a>
                                                                            </td>

                                                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <a href="
                                        @if ($role == 'modir')
                                             /UserList
                                         @else
                                             /
                                        @endif      
                                       " class="btn btn-back"> ↩</a>

                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection