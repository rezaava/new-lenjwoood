<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <style>
        @font-face {
            font-family: 'kalame1';
            src: url(/font/ttf/iransansdnbold.ttf);
            src: url(/font/woff/iransansdnbold.woff) format('woff');
        }

        @font-face {
            font-family: 'kalame3';
            src: url(/font/ttf/iransansdnlight.ttf);
            src: url(/font/woff/iransansdnlight.woff) format('woff');
        }

        @font-face {
            font-family: 'kalame2';
            src: url(/font/ttf/iransansdn.ttf);
            src: url(/font/woff/iransansdn.woff) format('woff');
        }

        * {
            font-family: kalame2, sans-serif;
        }

        body {
            background: #eef2f5;
            padding: 0.3rem;
            margin: 0;
        }

        .container {
            max-width: 750px;
            margin: 0 auto;
            background: white;
            border-radius: 6px;
            box-shadow: 0 1px 5px rgba(0, 0, 0, 0.05);
            overflow: hidden;
        }

        .row {
            display: flex;
            flex-wrap: wrap;
            margin: 0 -5px;
        }

        .col {
            flex: 1;
            padding: 0 5px;
        }

        .col-6 {
            width: 50%;
            padding: 0 5px;
            box-sizing: border-box;
        }

        @media (max-width: 600px) {
            .col-6 {
                width: 100%;
                margin-bottom: 0.5rem;
            }
        }

        .header {
            background: #5867dd;
            color: white;
            padding: 0.5rem 1rem;
        }

        .company h2 {
            margin: 0;
            font-size: 0.85rem;
        }

        .company p {
            margin: 0;
            font-size: 0.55rem;
            opacity: 0.85;
        }

        .pay-period {
            background: rgba(255, 255, 255, 0.15);
            padding: 0.2rem 0.6rem;
            border-radius: 5px;
            text-align: center;
            display: inline-block;
        }

        .pay-period div {
            font-size: 0.7rem;
        }

        .info-section {
            padding: 0.4rem 1rem;
            background: #f9fbfd;
            border-bottom: 1px solid #e2e8f0;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(130px, 1fr));
            gap: 0.3rem;
        }

        .info-item .label {
            font-size: 0.55rem;
            font-weight: 600;
            color: #5b6e8c;
            display: block;
            margin-bottom: 2px;
        }

        .info-item .value {
            font-size: 0.65rem;
            font-weight: 500;
            color: #0f2b3d;
            border-bottom: 1px dotted #cbd5e1;
            display: inline-block;
        }

        .main-content {
            padding: 0.5rem 1rem;
        }

        .card {
            background: white;
            border: 1px solid #e9edf2;
            border-radius: 6px;
            overflow: hidden;
            height: 100%;
        }

        .card-title {
            font-size: 0.7rem;
            font-weight: 700;
            color: #1e3a5f;
            padding: 0.35rem 0.6rem;
            margin: 0;
            border-bottom: 2px solid #5867dd;
            background: #fafcfd;
        }

        .salary-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.2rem 0.6rem;
            border-bottom: 1px solid #f0f2f5;
            font-size: 0.65rem;
            flex-wrap: wrap;
            gap: 3px;
        }

        .salary-row .name {
            color: #334155;
            font-weight: 500;
            min-width: 85px;
            font-size: 0.65rem;
        }

        .salary-row .value-display {
            font-weight: 600;
            color: #1f2a3e;
            direction: ltr;
            font-family: monospace;
            font-size: 0.68rem;
        }

        .salary-row .small-text {
            font-size: 0.55rem;
            color: #5b6e8c;
            margin-right: 3px;
        }

        .total-row {
            background: #f8fafc;
            font-weight: 800;
            border-top: 1px solid #e2e8f0;
        }

        .total-row .name {
            font-weight: 800;
            color: #0f3b2c;
        }

        .total-row .value-display {
            color: #0f5c2f;
        }

        .net-pay {
            background: #fef7e0;
            border: 1px solid #ffdfa5;
            border-radius: 6px;
            padding: 0.3rem 0.8rem;
            margin: 0.5rem 0 0.3rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }

        .net-label {
            font-weight: 700;
            color: #9b6a1c;
            font-size: 0.7rem;
        }

        .net-amount {
            font-size: 0.95rem;
            font-weight: 800;
            color: #2b6e3c;
            font-family: monospace;
        }

        .footer {
            padding: 0.3rem 1rem;
            border-top: 1px solid #eef2f8;
            font-size: 0.5rem;
            color: #5f6f8a;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 0.3rem;
        }

        .btn {
            border: none;
            padding: 0.2rem 0.6rem;
            border-radius: 4px;
            cursor: pointer;
            font-size: 0.6rem;
            font-family: kalame2, sans-serif;
            transition: all 0.2s;
        }

        .btn-print {
            background: #5867dd;
            color: white;
        }

        .btn-print:hover {
            background: #4652b8;
        }

        .btn-back {
            background: #6c757d;
            color: white;
        }

        .btn-back:hover {
            background: #5a6268;
        }

        /* ========== تنظیمات پرینت ========== */
        /* حذف کامل استایل‌های جداگانه برای پرینت */
        @media print {
            /* رنگ پس‌زمینه و سایه‌ها حفظ بشه */
            body {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            
            /* دکمه‌ها رو مخفی کن */
            .btn-print,
            .btn-back {
                display: none !important;
            }
            
            /* بقیه استایل‌ها عین حالت عادی بمونه - بدون تغییر */
        }

        @media (max-width: 480px) {
            body {
                padding: 0.1rem;
            }
            
            .salary-row .name {
                min-width: 70px;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <div class="row" style="align-items: center; justify-content: space-between;">
                <div class="col">
                    <div class="company">
                        <!-- <p>کد اقتصادی: {{ $company->economical_code ?? '123456789' }}</p> -->
                    </div>
                </div>
                <div class="col" style="text-align: left;">
                    <div class="pay-period">
                        <div id="monthName" style="font-weight: bold;">
                            @if($payslip->month == 1)
                            فروردین {{ $payslip->year }} @elseif($payslip->month == 2)
                            اردیبهشت {{ $payslip->year }} @elseif($payslip->month == 3)
                            خرداد {{ $payslip->year }} @elseif($payslip->month == 4)
                            تیر {{ $payslip->year }} @elseif($payslip->month == 5)
                            مرداد {{ $payslip->year }} @elseif($payslip->month == 6)
                            شهریور {{ $payslip->year }} @elseif($payslip->month == 7)
                            مهر {{ $payslip->year }} @elseif($payslip->month == 8)
                            آبان {{ $payslip->year }} @elseif($payslip->month == 9)
                            آذر {{ $payslip->year }} @elseif($payslip->month == 10)
                            دی {{ $payslip->year }} @elseif($payslip->month == 11)
                            بهمن {{ $payslip->year }} @elseif($payslip->month == 12)
                            اسفند {{ $payslip->year }} @endif
                        </div>
                        <div id="dateRange" style="font-size: 0.55rem;"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="info-section">
            <div class="info-grid">
                <div class="info-item">
                    <span class="label">نام و نام خانوادگی</span>
                    <span class="value">{{ $user->name }} {{ $user->family }}</span>
                </div>
                <div class="info-item">
                    <span class="label">کد ملی</span>
                    <span class="value">{{ $user->national}}</span>
                </div>
                <div class="info-item">
                    <span class="label">نام پدر</span>
                    <span class="value">{{ $user->name_father }}</span>
                </div>
                <div class="info-item">
                    <span class="label">تاریخ استخدام</span>
                    <span class="value">{{ $user->employment  }}</span>
                </div>
                <div class="info-item">
                    <span class="label">شماره شبا</span>
                    <span class="value">{{ $user->shaba ?? 'IR62012200008000456789' }}</span>
                </div>
                <div class="info-item">
                    <span class="label">وضعیت تأهل</span>
                    <span class="value">
                        @if($user->marriage == 1)
                            متاهل
                        @else
                            مجرد
                        @endif
                    </span>
                </div>
            </div>
        </div>

        <div class="main-content">
            <div class="row">
                <!-- ستون راست: مزایا و دریافتی‌ها -->
                <div class="col-6">
                    <div class="card">
                        <div class="card-title">📋 مزایا و اضافات</div>
                        <div>
                            <div class="salary-row">
                                <span class="name">دستمزد پایه</span>
                                <div>
                                    <span class="value-display" id="baseSalaryVal">{{ number_format($payslip->basic_salary_amount) }}</span>
                                    <span class="small-text">ریال</span>
                                </div>
                            </div>
                            <div class="salary-row">
                                <span class="name">اضافه کار</span>
                                <div>
                                    <span class="value-display" id="overtimeVal">{{ number_format($payslip->overtime_amount) }}</span>
                                    <span class="small-text">ریال</span>
                                </div>
                            </div>
                            <div class="salary-row">
                                <span class="name">حق مسکن</span>
                                <div>
                                    <span class="value-display" id="housingVal">{{ number_format($payslip->housing_allowance_amount) }}</span>
                                    <span class="small-text">ریال</span>
                                </div>
                            </div>
                            <div class="salary-row">
                                <span class="name">حق اولاد</span>
                                <div>
                                    <span class="value-display" id="childAllowanceVal">{{ number_format($payslip->child_allowance_amount) }}</span>
                                    <span class="small-text">ریال</span>
                                </div>
                            </div>
                            <div class="salary-row">
                                <span class="name">حق تاهل</span>
                                <div>
                                    <span class="value-display" id="marriageVal">{{ number_format($payslip->marriage_allowance_amount) }}</span>
                                    <span class="small-text">ریال</span>
                                </div>
                            </div>
                            <div class="salary-row">
                                <span class="name">بن کارگری</span>
                                <div>
                                    <span class="value-display" id="foodVal">{{ number_format($payslip->food_allowance_amount) }}</span>
                                    <span class="small-text">ریال</span>
                                </div>
                            </div>
                            <div class="salary-row">
                                <span class="name">عیدی و پاداش</span>
                                <div>
                                    <span class="value-display" id="bonusVal">{{ number_format($payslip->bonus) }}</span>
                                    <span class="small-text">ریال</span>
                                </div>
                            </div>
                            <div class="salary-row">
                                <span class="name">سایر مزایا</span>
                                <div>
                                    <span class="value-display" id="insuranceBase">0</span>
                                    <span class="small-text">ریال</span>
                                </div>
                            </div>
                            <div class="salary-row">
                                <span class="name">سنوات</span>
                                <div>
                                    <span class="value-display" id="severanceVal">{{ number_format($payslip->severance) }}</span>
                                    <span class="small-text">ریال</span>
                                </div>
                            </div>
                            <div class="salary-row total-row">
                                <span class="name">🧾 جمع دریافتی</span>
                                <div>
                                    <span class="value-display" id="totalEarningsSpan">{{ number_format($payslip->total_salary_benefits) }}</span>
                                    <span class="small-text">ریال</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ستون چپ: کسورات -->
                <div class="col-6">
                    <div class="card">
                        <div class="card-title">📌 کسورات</div>
                        <div>
                            <div class="salary-row">
                                <span class="name">کسر کار</span>
                                <div>
                                    <span class="value-display" id="absenceVal">{{ number_format($payslip->delay_amount) }}</span>
                                    <span class="small-text">ریال</span>
                                </div>
                            </div>
                            <div class="salary-row">
                                <span class="name">بیمه (۷%)</span>
                                <div>
                                    <span class="value-display" id="insuranceVal">{{ number_format($payslip->insuranceValue) }}</span>
                                    <span class="small-text">ریال</span>
                                </div>
                            </div>
                            <div class="salary-row">
                                <span class="name">مالیات</span>
                                <div>
                                    <span class="value-display" id="taxVal">{{ number_format($payslip->only_tax) }}</span>
                                    <span class="small-text">ریال</span>
                                </div>
                            </div>
                            <div class="salary-row">
                                <span class="name">مساعده</span>
                                <div>
                                    <span class="value-display" id="advanceVal">{{ number_format($payslip->advance_payment) }}</span>
                                    <span class="small-text">ریال</span>
                                </div>
                            </div>
                            <div class="salary-row">
                                <span class="name">قسط وام</span>
                                <div>
                                    <span class="value-display" id="loanVal">{{ number_format($payslip->loan_installment) }}</span>
                                    <span class="small-text">ریال</span>
                                </div>
                            </div>
                            <div class="salary-row">
                                <span class="name">سایر کسورات</span>
                                <div>
                                    <span class="value-display" id="otherDeductionsVal">0</span>
                                    <span class="small-text">ریال</span>
                                </div>
                            </div>
                            <div class="salary-row total-row">
                                <span class="name">🧾 جمع کسورات</span>
                                <div>
                                    <span class="value-display" id="deductionsVal">{{ number_format($payslip->total_deductions) }}</span>
                                    <span class="small-text">ریال</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="net-pay">
                <div class="net-label">💰 خالص پرداختی</div>
                <div>
                    <span class="net-amount" id="netPayAmount">{{ number_format($payslip->net_payable) }}</span>
                    <small>ریال</small>
                </div>
            </div>

            <div class="footer">
                <div>🏦 بانک رفاه کارگران | شماره حساب: 5858-1234-5678-901</div>
                <div style="display: flex; gap: 0.3rem; align-items: center;">
                    <span>تاریخ: {{ date('Y/m/d') }}</span>
                    <button class="btn btn-back" onclick="goBack()">← بازگشت</button>
                    <button class="btn btn-print" id="printBtnFishes">🖨️ چاپ</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        let payslipData = @json($payslip);

        function goBack() {
            if (document.referrer && document.referrer !== "") {
                window.history.back();
            } else {
                window.location.href = "/payslips";
            }
        }
        
        document.getElementById('printBtnFishes').addEventListener('click', () => window.print());

        function getNumericValue(elementId) {
            const element = document.getElementById(elementId);
            if (!element) return 0;
            const value = parseFloat(element.textContent.replace(/,/g, '').trim());
            return isNaN(value) ? 0 : value;
        }
        
        function setValue(elementId, value) {
            const element = document.getElementById(elementId);
            if (element) {
                element.textContent = Math.floor(value).toLocaleString();
            }
        }
        
        const totalEarnings = 
            getNumericValue('baseSalaryVal') +
            getNumericValue('overtimeVal') +
            getNumericValue('housingVal') +
            getNumericValue('childAllowanceVal') +
            getNumericValue('marriageVal') +
            getNumericValue('foodVal') +
            getNumericValue('bonusVal') +
            getNumericValue('severanceVal');
        
        const totalEarningsFromServer = getNumericValue('totalEarningsSpan');
        let otherBenefits = Math.abs(totalEarnings - totalEarningsFromServer);
        setValue('insuranceBase', otherBenefits);
        
        const totalDeductions = 
            getNumericValue('absenceVal') +
            getNumericValue('insuranceVal') +
            getNumericValue('taxVal') +
            getNumericValue('advanceVal') +
            getNumericValue('loanVal');
        
        const totalDeductionsFromServer = getNumericValue('deductionsVal');
        const otherDeductions = Math.abs(totalDeductions - totalDeductionsFromServer);
        setValue('otherDeductionsVal', otherDeductions);
        
        const netPayable = totalEarnings - totalDeductions;
        
        console.log('جمع دریافتی:', totalEarnings.toLocaleString());
        console.log('جمع کسورات:', totalDeductions.toLocaleString());
        console.log('خالص پرداختی:', netPayable.toLocaleString());
    </script>
</body>

</html>