@extends('layout.master')
@section('content')

    <style>
        .table th,
        .table td {
            white-space: nowrap;
            font-size: 14px;
            padding: 8px;
        }

        @media (max-width: 576px) {

            .table th,
            .table td {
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
                        <div class="package-card">
                            <div class="package-color-bar"></div>
                            <div class="package-content">
                                <div class="package-icon">
                                    <i class="fas fa-gem"></i>
                                </div>
                                <h3 class="package-name"> {{$value->name}}</h3>
                                <div class="package-price">
                                    {{ $value->price }}<small>هزار تومان</small>
                                </div>
                                <div class="package-stock">
                                    <i class="fas fa-box"></i>
                                    <span> {{ $value->day }} </span>
                                </div>
                                <a href="/package/{{$value->id}}" class="package-button">
                                    خرید
                                    <i class="fas fa-shopping-cart" style="margin-right: 4px;"></i>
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
    <div class="card">

        <div class="card-body">
            <div class="card-title d-flex justify-content-between align-items-center" style="font-weight: bold;
                                font-size: 17px;">
                فیش حقوقی {{ $karbar->name }} {{ $karbar->family }}
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-body text-left">

                            @if ($role == 'modir')
                                <a href="/payslipAdd/{{$user->id}}/{{ $karbar->id }}" class="btn btnAdd text-white"> + </a>
                            @endif

                            <div class="table-responsive">
                                <table class="table table-hover align-middle text-center">
                                    <thead>
                                        <tr>
                                            <th>ردیف</th>
                                            <th>شرکت</th>
                                            <th>سال</th>
                                            <th>ماه</th>
                                            <th>جمع</th>

                                            @if ($role == 'modir')
                                                <th>نمایش</th>
                                                <th>حذف</th>
                                                <th>جزئیات</th>
                                                <th>ویرایش</th>
                                            @else
                                                <th>نمایش</th>
                                            @endif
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

                                                                            @if ($role == 'modir')

                                                                                <td>
                                                                                    @if($value->status == 0)
                                                                                        ✕
                                                                                    @else
                                                                                        ✓
                                                                                    @endif
                                                                                </td>

                                                                                <td>
                                                                                    <a href="/payslipDelete/{{ $value->id }}" class="btn "
                                                                                        style="background-color: #ff256d; color: white;    border: none;">
                                                                                        حذف
                                                                                    </a>
                                                                                </td>

                                                                                <td>
                                                                                    <a href="/payslipShow/{{ $value->id }}" class="btn "
                                                                                        style="background-color: #249720; color: white;    border: none;">
                                                                                        جزئیات
                                                                                    </a>
                                                                                </td>

                                                                                <td>
                                                                                    <a href="/payslipEdit/{{ $value->id }}" class="btn text-white"
                                                                                        style="background-color: #ffc900; color: white;    border: none;">
                                                                                        ویرایش
                                                                                    </a>
                                                                                </td>
                                                                            @else
                                                                                <td>
                                                                                    <a href="/payslipShow/{{ $value->id }}" class="btn "
                                                                                        style="background-color: #249720; color: white;    border: none;">
                                                                                        نمایش
                                                                                    </a>
                                                                                </td>
                                                                            @endif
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