@extends('layout.master')
@section('content')

<style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
            color: #333;
            padding: 20px;
        }
        .main-container {
            max-width: 1200px;
            margin: 0 auto;
        }
        .header-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 2rem;
            margin-bottom: 1.5rem;
        }
        .page-title {
            color: #2376f8;
            font-weight: bold;
            margin: 0;
        }
        .table-container {
            background-color: white;
            border-radius: 15px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            padding: 25px;
            overflow: hidden;
        }
        .table-header {
            background-color: #3f4cc8 !important;
            color: white;
        }
        .table th {
            border: none;
            padding: 15px 10px;
            font-weight: 600;
        }
        .table td {
            border: none;
            padding: 15px 10px;
            vertical-align: middle;
        }
        .table tbody tr {
            transition: all 0.3s;
            border-bottom: 1px solid #f0f0f0;
        }
        .table tbody tr:hover {
            background-color: #f8f9ff;
        }
        .status {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }
        .status.success {
            background-color: #e7f7ef;
            color: #28a745;
        }
        .status.danger {
            background-color: #fde8e8;
            color: #dc3545;
        }
        .status.warning {
            background-color: #fff3cd;
            color: #856404;
        }
        .btn-outline-primary {
            color: #3f4cc8;
            border-color: #3f4cc8;
        }
        .btn-outline-primary:hover {
            background-color: #3f4cc8;
            color: white;
        }
        .btn-success {
            background-color: #28a745;
            border-color: #28a745;
        }
        .btn-outline-secondary {
            color: #6c757d;
            border-color: #6c757d;
        }
        .btn-outline-secondary:hover {
            background-color: #6c757d;
            color: white;
        }
    </style>




<div class="main-container">
        <!-- محتوای اصلی -->
        <div class="col-md-12 p-0">
            <!-- جدول درخواست‌ها -->
            <div class="header-section">
                <h5 class="page-title">درخواست‌های اندازه‌گیری</h5>
                <div>
                    <button class="btn btn-outline-secondary btn-sm me-2">
                        <i class="fas fa-filter me-1"></i> فیلتر
                    </button>
                    <button class="btn btn-success btn-sm">
                        <i class="fas fa-file-excel me-1"></i> خروجی Excel
                    </button>
                </div>
            </div>
            
            <div class="table-container">
                <div class="table-responsive">
                    <table class="table align-middle text-center">
                        <thead>
                            <tr class="table-header">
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
                                <td>تهران، ولنجک، خیابان فرشته</td>
                                <td><span class="status danger">رد شده</span></td>
                                <td>
                                    <button class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-info-circle me-1"></i> جزئیات
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td>کمد دیواری اتاق خواب</td>
                                <td>فاطمه احمدی</td>
                                <td>1402/08/14 - 09:15</td>
                                <td>تهران، نیاوران، بلوار ارتش</td>
                                <td><span class="status success">تایید شده</span></td>
                                <td>
                                    <button class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-info-circle me-1"></i> جزئیات
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td>کابینت حمام</td>
                                <td>محمد کریمی</td>
                                <td>1402/08/13 - 16:45</td>
                                <td>تهران، سعادت‌آباد، میدان کاج</td>
                                <td><span class="status danger">رد شده</span></td>
                                <td>
                                    <button class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-info-circle me-1"></i> جزئیات
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td>کابینت اداری</td>
                                <td>سارا موسوی</td>
                                <td>1402/08/12 - 11:20</td>
                                <td>تهران، تجریش، خیابان دربند</td>
                                <td><span class="status success">تایید شده</span></td>
                                <td>
                                    <button class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-info-circle me-1"></i> جزئیات
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td>کابینت TV و پذیرایی</td>
                                <td>رضا نوری</td>
                                <td>1402/08/11 - 13:45</td>
                                <td>تهران، شهرک غرب، فاز ۶</td>
                                <td><span class="status success">تایید شده</span></td>
                                <td>
                                    <button class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-info-circle me-1"></i> جزئیات
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td>کمد لباس کلاسیک</td>
                                <td>نازنین جعفری</td>
                                <td>1402/08/10 - 10:30</td>
                                <td>تهران، پاسداران، گلستان نهم</td>
                                <td><span class="status warning">در انتظار بررسی</span></td>
                                <td>
                                    <button class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-info-circle me-1"></i> جزئیات
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>


@endsection