@extends('layout.master')
@section('content')
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            font-family: 'Segoe UI', 'Tahoma', 'Roboto', sans-serif;
            padding: 20px;
            min-height: 100vh;
        }

        .salary-container {
            max-width: 1400px;
            margin: 0 auto;
            background: white;
            border-radius: 24px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            animation: fadeInUp 0.5s ease-out;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .card-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 25px 30px;
            border-bottom: none;
        }

        .card-header h4 {
            margin: 0;
            font-size: 1.4rem;
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            font-weight: 600;
        }

        .card-header h4 span {
            font-size: 0.85rem;
            background: rgba(255, 255, 255, 0.2);
            padding: 6px 14px;
            border-radius: 30px;
            backdrop-filter: blur(10px);
        }

        .content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
            padding: 25px;
        }

        .form-box,
        .result-box {
            min-width: 0;
        }

        .section {
            background: #ffffff;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 16px;
            border: 1px solid #eef2f6;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
        }

        .section:hover {
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
            border-color: #e0e7ff;
        }

        .section-title {
            font-size: 1rem;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 18px;
            padding-bottom: 10px;
            border-bottom: 3px solid #667eea;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .section-title span {
            font-size: 1.2rem;
        }

        .row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 15px;
        }

        .field {
            display: flex;
            flex-direction: column;
        }

        label {
            font-size: 0.75rem;
            font-weight: 700;
            color: #475569;
            margin-bottom: 6px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        input,
        select {
            width: 100%;
            padding: 10px 12px;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            font-size: 0.9rem;
            font-family: inherit;
            transition: all 0.2s ease;
            background: #fefefe;
        }

        input:focus,
        select:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
            background: white;
        }

        input[readonly] {
            background-color: #f1f5f9;
            cursor: not-allowed;
            border-color: #e2e8f0;
            color: #334155;
        }

        .input-group {
            display: flex;
            gap: 8px;
            align-items: center;
        }

        .input-group input[type="number"] {
            flex: 2;
        }

        .input-group label {
            flex: 1;
            display: flex;
            align-items: center;
            gap: 8px;
            background: #f1f5f9;
            padding: 0 12px;
            border-radius: 10px;
            cursor: pointer;
            margin: 0;
            height: 42px;
            white-space: nowrap;
            transition: all 0.2s;
            font-weight: 600;
        }

        .input-group label:hover {
            background: #e2e8f0;
        }

        .input-group input[type="checkbox"] {
            width: 18px;
            height: 18px;
            margin: 0;
            cursor: pointer;
        }

        .select-wrapper {
            position: relative;
        }

        select {
            appearance: none;
            cursor: pointer;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23667eea' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: left 12px center;
            background-size: 16px;
        }

        .btn-save {
            background: #249720;
            color: white;
            border: none;
            border-radius: 12px;
            padding: 10px 24px;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
        }

        .btn-save:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(36, 151, 32, 0.4);
        }

        .btn-save:disabled {
            opacity: 0.7;
            cursor: not-allowed;
        }

        .spinner-border {
            display: inline-block;
            width: 1rem;
            height: 1rem;
            vertical-align: text-bottom;
            border: 0.2em solid currentColor;
            border-right-color: transparent;
            border-radius: 50%;
            animation: spinner-border 0.75s linear infinite;
        }

        @keyframes spinner-border {
            to {
                transform: rotate(360deg);
            }
        }

        .action-row {
            display: flex;
            align-items: center;
            justify-content: flex-start;
            gap: 15px;
            padding: 15px 25px;
            background: #f8fafc;
            margin: 0 25px 25px 25px;
            border-radius: 12px;
        }

        .checkbox-display {
            display: flex;
            align-items: center;
            gap: 10px;
            background: white;
            padding: 8px 20px;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .checkbox-display label {
            margin: 0;
            font-weight: 600;
            color: #334155;
            text-transform: none;
            font-size: 0.9rem;
        }

        .checkbox-display input {
            width: 20px;
            height: 20px;
            cursor: pointer;
        }

        .result-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 0;
            border-bottom: 1px solid #eef2f6;
            font-size: 0.9rem;
        }

        .result-label {
            font-weight: 600;
            color: #475569;
        }

        .result-value {
            font-weight: 800;
            color: #1e293b;
            font-size: 0.95rem;
            transition: opacity 0.3s ease;
        }

        hr {
            margin: 15px 0;
            border: none;
            border-top: 2px dashed #e2e8f0;
        }

        .total {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            padding: 18px;
            border-radius: 14px;
            margin-top: 18px;
        }

        .total .result-item {
            border-bottom: none;
        }

        .total .result-value {
            font-size: 1.3rem;
            color: white;
        }

        .total .result-label {
            color: white;
            font-size: 1rem;
        }

        .calc-fixed {
            display: none;
        }

        @keyframes shake {

            0%,
            100% {
                transform: translateX(0);
            }

            25% {
                transform: translateX(-5px);
            }

            75% {
                transform: translateX(5px);
            }
        }

        .error-input {
            border-color: #ef4444 !important;
            animation: shake 0.3s ease-in-out;
        }

        @media (max-width: 768px) {
            body {
                padding: 10px;
            }

            .content {
                grid-template-columns: 1fr;
                gap: 20px;
                padding: 20px;
            }

            .row {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .section {
                padding: 16px;
                margin-bottom: 16px;
            }

            .section-title {
                font-size: 0.9rem;
                margin-bottom: 14px;
            }

            input,
            select {
                padding: 8px 10px;
                font-size: 0.85rem;
            }

            .action-row {
                justify-content: flex-start;
                flex-direction: row;
                flex-wrap: wrap;
                padding: 15px;
                margin: 0 15px 20px 15px;
            }

            .btn-save {
                padding: 10px 20px;
                font-size: 0.9rem;
            }

            .checkbox-display {
                padding: 6px 15px;
            }

            .total .result-value {
                font-size: 1.1rem;
            }

            .calc-fixed {
                display: block;
                position: fixed;
                bottom: 20px;
                left: 20px;
                right: auto;
                width: auto;
                background: #667eea;
                border-radius: 50px;
                padding: 12px 24px;
                box-shadow: 0 8px 20px rgba(102, 126, 234, 0.5);
                z-index: 1000;
                animation: pulse 2s infinite;
                margin: 0;
                font-size: 0.9rem;
            }

            @keyframes pulse {
                0% {
                    box-shadow: 0 0 0 0 rgba(102, 126, 234, 0.7);
                }

                70% {
                    box-shadow: 0 0 0 12px rgba(102, 126, 234, 0);
                }

                100% {
                    box-shadow: 0 0 0 0 rgba(102, 126, 234, 0);
                }
            }
        }

        @media (min-width: 769px) {
            .calc-fixed {
                display: none;
            }
        }

        html {
            scroll-behavior: smooth;
        }
    </style>

    <div class="salary-container">
        <div class="card-header">
            <h4>
                📄 ویرایش فیش حقوقی
                <span>
                    {{ $karbar->name ?? 'کارمند' }}
                </span>
            </h4>
        </div>

        <form action="/payslipEditPost/{{$payslip->id}}" method="post" id="invoice">
            @csrf
            <div class="content">
                <div class="form-box">
                    <div class="section">
                        <div class="section-title">
                            <span>💰</span> مزایا
                        </div>
                        <div class="row">
                            <div class="field">
                                <label>سال</label>
                                <div class="select-wrapper">
                                    <select id="year" name="year">
                                        <option value="{{ $payslip->year }}" selected> {{ $payslip->year }}
                                        </option>
                                        <option value="1401">۱۴۰۱</option>
                                        <option value="1402">۱۴۰۲</option>
                                        <option value="1403">۱۴۰۳</option>
                                        <option value="1404">۱۴۰۴</option>
                                        <option value="1405">۱۴۰۵</option>
                                    </select>
                                </div>
                                @error('year')
                                    <div class="error-message" style="color: #dc2626; font-size: 0.75rem; margin-top: 5px;">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="field">
                                <label>ماه</label>
                                <div class="select-wrapper">
                                    <select id="month" name="month">
                                        @php
                                            $currentMonth = $payslip->month;
                                        @endphp
                                        <option value="1" {{ $currentMonth == 1 ? 'selected' : '' }}>فروردین</option>
                                        <option value="2" {{ $currentMonth == 2 ? 'selected' : '' }}>اردیبهشت</option>
                                        <option value="3" {{ $currentMonth == 3 ? 'selected' : '' }}>خرداد</option>
                                        <option value="4" {{ $currentMonth == 4 ? 'selected' : '' }}>تیر</option>
                                        <option value="5" {{ $currentMonth == 5 ? 'selected' : '' }}>مرداد</option>
                                        <option value="6" {{ $currentMonth == 6 ? 'selected' : '' }}>شهریور</option>
                                        <option value="7" {{ $currentMonth == 7 ? 'selected' : '' }}>مهر</option>
                                        <option value="8" {{ $currentMonth == 8 ? 'selected' : '' }}>آبان</option>
                                        <option value="9" {{ $currentMonth == 9 ? 'selected' : '' }}>آذر</option>
                                        <option value="10" {{ $currentMonth == 10 ? 'selected' : '' }}>دی</option>
                                        <option value="11" {{ $currentMonth == 11 ? 'selected' : '' }}>بهمن</option>
                                        <option value="12" {{ $currentMonth == 12 ? 'selected' : '' }}>اسفند</option>
                                    </select>
                                </div>
                                @error('month')
                                    <div class="error-message" style="color: #dc2626; font-size: 0.75rem; margin-top: 5px;">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="field">
                                <label>کارکرد (روز)</label>
                                <input type="number" id="workDays" name="work_days" value="{{$payslip->work_days}}"
                                    placeholder="مثال: 26" min="0" oninput="if(this.value < 0) this.value = 0">
                                @error('work_days')
                                    <div class="error-message" style="color: #dc2626; font-size: 0.75rem; margin-top: 5px;">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="field">
                                <label>حقوق پایه</label>
                                <input type="number" id="baseSalary" name="daily_wage_rate" readonly>
                            </div>
                        </div>

                        <div class="row">
                            <div class="field">
                                <label>حق تاهل</label>
                                <input type="number" id="marriageAllowance" name="marriage_allowance_amount" readonly>
                            </div>
                            <div class="field">
                                <label>بن کارگری</label>
                                <input type="number" id="foodAllowance" name="food_allowance_amount"
                                    value="{{$payslip->food_allowance_amount}}" min="0" readonly>
                            </div>
                        </div>

                        <div class="row">
                            <div class="field">
                                <label>سنوات بر اساس کارکرد</label>
                                <div class="input-group">
                                    <input type="number" id="seniorityCalculated" name="seniority_calculated" readonly
                                        style="background-color: #e8f4f8; font-weight: bold;">
                                    <label>
                                        <input type="checkbox" id="includeSeniority" checked>
                                        <span>فعال</span>
                                    </label>
                                </div>
                            </div>
                            <div class="field">
                                <label>حق مسکن</label>
                                <input type="number" id="housingAllowance" name="housing_allowance_amount" readonly>
                            </div>
                            <div class="field">
                                <label>حق اولاد</label>
                                <input type="number" id="childAllowance" name="child_allowance_amount" readonly>
                            </div>
                        </div>

                        <div class="row">
                            <div class="field">
                                <label>اضافه کاری (ساعت)</label>
                                <input type="number" id="overtimeHours" name="overtime_hours"
                                    value="{{ $payslip->overtime_hours }}" min="0"
                                    oninput="if(this.value < 0) this.value = 0">
                            </div>
                            <div class="field">
                                <label>مبلغ اضافه کاری</label>
                                <input type="number" id="overtimeAmount" name="overtime_amount" readonly>
                            </div>
                        </div>

                        <div class="row">
                            <div class="field">
                                <label>مرخصی استفاده نشده (ساعت)</label>
                                <input type="number" id="unusedLeave" name="remaining_leave_balance"
                                    value="{{ $payslip->remaining_leave_balance }}" min="0"
                                    oninput="if(this.value < 0) this.value = 0">
                            </div>
                            <div class="field">
                                <label>مبلغ مرخصی استفاده نشده</label>
                                <input type="number" id="unusedLeaveAmount" name="unused_leave_amount" readonly>
                            </div>
                        </div>

                        <div class="row">
                            <div class="field">
                                <label>ساعت تاخیر</label>
                                <input type="number" id="delayHours" name="delay_hours" value="{{ $payslip->delay_hours }}"
                                    min="0" oninput="if(this.value < 0) this.value = 0">
                            </div>
                            <div class="field">
                                <label>مبلغ تاخیر</label>
                                <input type="number" id="delayAmount" name="delay_amount" readonly>
                            </div>
                        </div>

                        <div class="row">
                            <div class="field">
                                <label>مشمول بیمه و مالیات</label>
                                <input type="number" id="bothInsTax" name="both_ins_tax" value="{{$payslip->both_ins_tax}}"
                                    min="0" oninput="if(this.value < 0) this.value = 0">
                            </div>
                            <div class="field">
                                <label>فقط مشمول مالیات</label>
                                <input type="number" id="onlyTax" name="only_tax" value="{{$payslip->only_tax}}" min="0"
                                    oninput="if(this.value < 0) this.value = 0">
                            </div>
                        </div>
                    </div>

                    <div class="section">
                        <div class="section-title">
                            <span>📉</span> کسورات
                        </div>
                        <div class="row">
                            <div class="field">
                                <label>مساعده</label>
                                <input type="number" id="advance" name="advance_payment"
                                    value="{{ $payslip->advance_payment }}" min="0"
                                    oninput="if(this.value < 0) this.value = 0">
                            </div>
                            <div class="field">
                                <label>قسط وام</label>
                                <input type="number" id="loan" name="loan_installment"
                                    value="{{ $payslip->loan_installment }}" min="0"
                                    oninput="if(this.value < 0) this.value = 0">
                            </div>
                        </div>
                        <div class="row">
                            <div class="field">
                                <label>بیمه 7%</label>
                                <input type="number" id="insuranceValue" name="insuranceValue"
                                    value="{{ $payslip->insuranceValue }}" min="0"
                                    oninput="if(this.value < 0) this.value = 0">
                            </div>
                            <div class="field">
                                <label>سایر کسورات</label>
                                <input type="number" id="otherDeductions" name="other_deductions"
                                    value="{{ $payslip->other_deductions }}" min="0"
                                    oninput="if(this.value < 0) this.value = 0">
                            </div>
                        </div>
                    </div>

                    <div class="section">
                        <div class="section-title">
                            <span>🎁</span> علی‌الحساب
                        </div>
                        <div class="row">
                            <div class="field">
                                <label>عیدی و پاداش</label>
                                <input type="number" id="bonusTemp" name="bonus" value="{{ $payslip->bonus }}" min="0"
                                    oninput="if(this.value < 0) this.value = 0">
                            </div>
                            <div class="field">
                                <label>سنوات</label>
                                <input type="number" id="severanceTemp" name="severance" value="{{ $payslip->severance }}" min="0"
                                    oninput="if(this.value < 0) this.value = 0">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="result-box">
                    <div class="section">
                        <div class="section-title">
                            <span>📊</span> خلاصه محاسبات
                        </div>
                        <div class="result-item">
                            <span class="result-label">کل حقوق و مزایا:</span>
                            <span class="result-value" id="total_salary_benefits">0 ریال</span>
                            <input type="text" name="total_salary_benefits" id="total_salary_benefits2" hidden>
                        </div>

                        <div class="result-item">
                            <span class="result-label">مشمول مالیات:</span>
                            <span class="result-value" id="total_insurance_subject">0 ریال</span>
                            <input type="text" name="total_insurance_subject" id="total_insurance_subject2" hidden>
                        </div>

                        <hr>
                        <div class="result-item">
                            <span class="result-label">مالیات:</span>
                            <span class="result-value" id="taxValue">0 ریال</span>
                            <input type="text" name="taxValue" id="taxValue2" hidden>
                        </div>
                        <hr>
                        <div class="result-item">
                            <span class="result-label">مساعده + وام:</span>
                            <span class="result-value" id="loansAdv">0 ریال</span>
                            <input type="text" name="loansAdv" id="loansAdv2" hidden>
                        </div>
                        <div class="result-item">
                            <span class="result-label">کسر کار + سایر:</span>
                            <span class="result-value" id="otherDeds">0 ریال</span>
                        </div>
                        <div class="result-item">
                            <span class="result-label">مشمول بیمه:</span>
                            <span class="result-value" id="totalInsurable">0 ریال</span>
                        </div>
                        <div class="result-item">
                            <span class="result-label">جمع کسورات:</span>
                            <span class="result-value" id="total_deductions">0 ریال</span>
                            <input type="text" name="total_deductions" id="total_deductions2" hidden>
                        </div>
                        <hr>
                        <div class="result-item">
                            <span class="result-label">عیدی علی‌الحساب:</span>
                            <span class="result-value" id="bonusFinal">0 ریال</span>
                        </div>
                        <div class="result-item">
                            <span class="result-label">سنوات علی‌الحساب:</span>
                            <span class="result-value" id="severanceFinal">0 ریال</span>
                        </div>
                        <div class="total">
                            <div class="result-item">
                                <span class="result-label">💰 خالص پرداختی:</span>
                                <span class="result-value" id="net_payable">0 ریال</span>
                                <input type="text" name="net_payable" id="net_payable2" hidden>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="action-row">
                <div class="checkbox-display">
                    <input type="checkbox" name="status" id="statusCheckbox" {{ $payslip->status ? 'checked' : '' }}>
                    <label for="statusCheckbox">نمایش</label>
                </div>
                <button class="btn-save" type="submit" id="submitBtn">
                    <span id="btnText">💾 ذخیره اطلاعات</span>
                    <span id="btnLoader" class="spinner-border" style="display:none;"></span>
                </button>
            </div>
        </form>
    </div>

    <script>
        // ========== تعریف متغیرهای سراسری ==========
        let karbar = @json($karbar);
        let childrenCount = karbar?.children || 0;
        let defaultValues = @json($defaultt ?? []);
        let employmentData = @json($employment);
        let payslipData = @json($payslip);
        let seniorityBaseValue = 0;
        let dailySalaryValue = 0;
        let overtimeRateValue = 0;
        let housingValue = 0;
        let marriageAllowanceValue = 0;
        let delayRateValue = 0;
        let foodAllowanceValue = 0;

        // مقداردهی اولیه
        seniorityBaseValue = parseFloat(employmentData?.Amount) || 0;
        dailySalaryValue = parseFloat(defaultValues?.daily_salary) || 0;
        overtimeRateValue = parseFloat(defaultValues?.Overtime) || 0;
        housingValue = parseFloat(defaultValues?.home) || 0;
        marriageAllowanceValue = parseFloat(defaultValues?.Marriage_allowance) || 0;
        delayRateValue = parseFloat(defaultValues?.delay) || 0;
        foodAllowanceValue = parseFloat(payslipData?.food_allowance_amount) || parseFloat(defaultValues?.foodAllowance) || 0;

        // ========== دبونس برای جلوگیری از درخواست‌های زیاد ==========
        let debounceTimer;
        let isCalculating = false;

        // ========== المان‌های DOM ==========
        let workDays, baseSalary, includeSeniority, marriageAllowance, foodAllowance, housingAllowance, childAllowance;
        let overtimeHours, overtimeAmount, onlyTax, bothInsTax, unusedLeave, unusedLeaveAmount, delayHours, delayAmount;
        let advance, loan, otherDeductions, bonusTemp, severanceTemp, insuranceValue, seniorityCalculated, seniorityDisplay;
        let yearSelect;

        // ========== توابع کمکی ==========
        function formatNumber(num) {
            return Math.floor(num || 0).toLocaleString() + " ریال";
        }

        function formatRawNumber(num) {
            return Math.floor(num || 0);
        }

        function showLoading() {
            const submitBtn = document.getElementById('submitBtn');
            if (submitBtn) {
                const btnText = document.getElementById('btnText');
                const btnLoader = document.getElementById('btnLoader');
                if (btnText && btnLoader) {
                    btnText.style.display = 'none';
                    btnLoader.style.display = 'inline-block';
                    submitBtn.disabled = true;
                }
            }
        }

        function hideLoading() {
            const submitBtn = document.getElementById('submitBtn');
            if (submitBtn) {
                const btnText = document.getElementById('btnText');
                const btnLoader = document.getElementById('btnLoader');
                if (btnText && btnLoader) {
                    btnText.style.display = 'inline';
                    btnLoader.style.display = 'none';
                    submitBtn.disabled = false;
                }
            }
        }

        // ========== دریافت دیتا بر اساس سال ==========
        function updateValuesFromDefault() {
            dailySalaryValue = parseFloat(defaultValues.daily_salary) || 0;
            overtimeRateValue = parseFloat(defaultValues.Overtime) || 0;
            housingValue = parseFloat(defaultValues.home) || 0;
            marriageAllowanceValue = parseFloat(defaultValues.Marriage_allowance) || 0;
            delayRateValue = parseFloat(defaultValues.delay) || 0;

            if (marriageAllowance) marriageAllowance.value = marriageAllowanceValue;
            if (housingAllowance) housingAllowance.value = housingValue;
            if (foodAllowance) foodAllowance.value = parseFloat(defaultValues.foodAllowance) || 0;

            calculateAll();
        }

        async function fetchDataByYear(year) {
            if (!year) return;

            try {
                showLoading();
                const response = await fetch(`/get-data-by-year/${year}`, {
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                    }
                });
                const result = await response.json();
                if (result.success) {
                    defaultValues = result.data || result;
                    updateValuesFromDefault();
                } else {
                    defaultValues = {};
                    updateValuesFromDefault();
                }
            } catch (error) {
                console.error('خطا در گرفتن دیتا:', error);
            } finally {
                hideLoading();
            }
        }

        // ========== محاسبه مالیات با Ajax ==========
        async function calculateTaxWithAjax() {
            try {
                let yearSelectElem = document.getElementById('year');
                let selectedYear = yearSelectElem?.value;

                if (!selectedYear) {
                    return 0;
                }

                let taxableIncomeElement = document.getElementById('total_insurance_subject');
                let taxableIncome = 0;

                if (taxableIncomeElement) {
                    let rawText = taxableIncomeElement.innerText;
                    taxableIncome = parseFloat(rawText.replace(/,/g, '').replace('ریال', '').trim());
                    if (isNaN(taxableIncome)) taxableIncome = 0;
                }

                const response = await fetch('/calculate-tax', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        year: selectedYear,
                        taxable_income: taxableIncome
                    })
                });

                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }

                const result = await response.json();

                if (result.success) {
                    let taxValueElement = document.getElementById('taxValue');
                    let taxValueInput = document.getElementById('taxValue2');

                    if (taxValueElement) {
                        taxValueElement.innerText = result.formatted_tax;
                    }
                    if (taxValueInput) {
                        taxValueInput.value = result.tax;
                    }

                    return result.tax;
                }

                return 0;

            } catch (error) {
                console.error('خطا در محاسبه مالیات:', error);
                return 0;
            }
        }

        // ========== تابع اصلی محاسبه با Debounce ==========
        async function calculateAll() {
            if (isCalculating) return;

            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(async () => {
                isCalculating = true;

                try {
                    let daysWorked = Math.abs(parseFloat(workDays?.value) || 0);
                    let base = daysWorked * dailySalaryValue;
                    let baseSalaryFormatted = formatRawNumber(base);
                    if (baseSalary) baseSalary.value = baseSalaryFormatted;

                    // حق تاهل (گرد کردن به بالا)
                    if (marriageAllowance && marriageAllowanceValue > 0) {
                        let marriageAmount = (marriageAllowanceValue * daysWorked) / 30;
                        marriageAllowance.value = Math.ceil(marriageAmount);
                    }

                    // حق اولاد (10 درصد حقوق پایه × تعداد فرزند) - گرد کردن به بالا
                    if (childAllowance) {
                        let childAllowanceAmount = (base * 0.10) * childrenCount;
                        childAllowance.value = Math.ceil(childAllowanceAmount);
                    }

                    // سنوات
                    let seniorityValue = daysWorked * seniorityBaseValue;
                    if (seniorityCalculated) seniorityCalculated.value = formatRawNumber(seniorityValue);
                    if (seniorityDisplay) seniorityDisplay.innerText = formatNumber(seniorityValue);

                    // اضافه کاری
                    let overtimeHoursVal = Math.abs(parseFloat(overtimeHours?.value) || 0);
                    let overtime = overtimeHoursVal * overtimeRateValue;
                    if (overtimeAmount) overtimeAmount.value = formatRawNumber(overtime);

                    // تاخیر
                    let timesDelay = Math.abs(parseFloat(delayHours?.value) || 0);
                    let delayAmountValue = timesDelay * delayRateValue;
                    if (delayAmount) delayAmount.value = formatRawNumber(delayAmountValue);

                    // مرخصی استفاده نشده
                    let unusedLeaveHours = Math.abs(parseFloat(unusedLeave?.value) || 0);
                    let unusedLeaveAmountValue = unusedLeaveHours * overtimeRateValue;
                    if (unusedLeaveAmount) unusedLeaveAmount.value = formatRawNumber(unusedLeaveAmountValue);

                    // دریافت مقادیر
                    let seniority = (includeSeniority?.checked) ? seniorityValue : 0;
                    let marriage = Math.abs(parseFloat(marriageAllowance?.value) || 0);
                    let food = Math.abs(parseFloat(foodAllowance?.value) || 0);
                    let housing = Math.abs(parseFloat(housingAllowance?.value) || 0);
                    let child = Math.abs(parseFloat(childAllowance?.value) || 0);
                    let onlyTx = Math.abs(parseFloat(onlyTax?.value) || 0);
                    let both = Math.abs(parseFloat(bothInsTax?.value) || 0);
                    let adv = Math.abs(parseFloat(advance?.value) || 0);
                    let ln = Math.abs(parseFloat(loan?.value) || 0);
                    let otherDed = Math.abs(parseFloat(otherDeductions?.value) || 0);
                    let bonusAli = Math.abs(parseFloat(bonusTemp?.value) || 0);
                    let severanceAli = Math.abs(parseFloat(severanceTemp?.value) || 0);
                    let insurance = Math.abs(parseFloat(insuranceValue?.value) || 0);

                    // محاسبات نهایی
                    let insurable = base + seniority + marriage + food + housing + child + overtime + both;
                    let taxable = base + seniority + marriage + food + housing + child + overtime + onlyTx + both;
                    let totalGross = insurable + unusedLeaveAmountValue;

                    // نمایش مشمول مالیات
                    const totalInsuranceSubject = document.getElementById('total_insurance_subject');
                    if (totalInsuranceSubject) {
                        totalInsuranceSubject.innerText = formatNumber(taxable);
                    }
                    const totalInsuranceSubjectHidden = document.getElementById('total_insurance_subject2');
                    if (totalInsuranceSubjectHidden) {
                        totalInsuranceSubjectHidden.value = taxable;
                    }

                    // دریافت مالیات از دیتابیس
                    let tax = await calculateTaxWithAjax();

                    // اصلاح محاسبه خالص پرداختی
                    let totalLegalDed = adv + ln + otherDed + delayAmountValue;
                    let totalDeductions = insurance + tax + totalLegalDed;
                    let netFinal = Math.max(0, Math.floor(totalGross + bonusAli + severanceAli - totalDeductions));

                    // نمایش نتایج
                    const results = [
                        { id: 'totalInsurable', value: insurable },
                        { id: 'total_salary_benefits', value: totalGross },
                        { id: 'loansAdv', value: adv + ln },
                        { id: 'otherDeds', value: otherDed + delayAmountValue },
                        { id: 'total_deductions', value: totalLegalDed },
                        { id: 'bonusFinal', value: bonusAli },
                        { id: 'severanceFinal', value: severanceAli },
                        { id: 'net_payable', value: netFinal }
                    ];

                    const hiddenFields = {
                        total_salary_benefits2: totalGross,
                        net_payable2: netFinal,
                        loansAdv2: adv + ln,
                        total_deductions2: totalLegalDed
                    };

                    for (const [id, value] of Object.entries(hiddenFields)) {
                        const el = document.getElementById(id);
                        if (el) el.value = value;
                    }

                    results.forEach(result => {
                        const element = document.getElementById(result.id);
                        if (element) element.innerText = formatNumber(result.value);
                    });

                } catch (error) {
                    console.error('خطا در محاسبه:', error);
                } finally {
                    isCalculating = false;
                }
            }, 300);
        }

        // ========== Event Listeners ==========
        document.addEventListener('DOMContentLoaded', function () {
            // دریافت المان‌ها
            workDays = document.getElementById('workDays');
            baseSalary = document.getElementById('baseSalary');
            includeSeniority = document.getElementById('includeSeniority');
            marriageAllowance = document.getElementById('marriageAllowance');
            foodAllowance = document.getElementById('foodAllowance');
            housingAllowance = document.getElementById('housingAllowance');
            childAllowance = document.getElementById('childAllowance');
            overtimeHours = document.getElementById('overtimeHours');
            overtimeAmount = document.getElementById('overtimeAmount');
            onlyTax = document.getElementById('onlyTax');
            bothInsTax = document.getElementById('bothInsTax');
            unusedLeave = document.getElementById('unusedLeave');
            unusedLeaveAmount = document.getElementById('unusedLeaveAmount');
            delayHours = document.getElementById('delayHours');
            delayAmount = document.getElementById('delayAmount');
            advance = document.getElementById('advance');
            loan = document.getElementById('loan');
            otherDeductions = document.getElementById('otherDeductions');
            bonusTemp = document.getElementById('bonusTemp');
            severanceTemp = document.getElementById('severanceTemp');
            insuranceValue = document.getElementById('insuranceValue');
            seniorityCalculated = document.getElementById('seniorityCalculated');
            seniorityDisplay = document.getElementById('seniorityDisplay');
            yearSelect = document.getElementById('year');

            // مقداردهی اولیه مقادیر
            if (foodAllowance) foodAllowance.value = foodAllowanceValue;
            if (marriageAllowance) marriageAllowance.value = marriageAllowanceValue;
            if (housingAllowance) housingAllowance.value = housingValue;

            // جلوگیری از ورود اعداد منفی در تمام فیلدهای number
            const allNumberInputs = document.querySelectorAll('input[type="number"]');
            allNumberInputs.forEach(input => {
                input.addEventListener('keydown', function (e) {
                    if (e.key === '-' || e.key === 'Minus' || e.key === 'e' || e.key === 'E') {
                        e.preventDefault();
                        return false;
                    }
                });
                input.addEventListener('input', function () {
                    if (this.value < 0) this.value = 0;
                    calculateAll();
                });
                input.addEventListener('change', function () {
                    if (this.value < 0) this.value = 0;
                    calculateAll();
                });
            });

            // Event listener برای تغییر سال
            if (yearSelect) {
                yearSelect.addEventListener('change', function () {
                    if (this.value) {
                        fetchDataByYear(this.value);
                    }
                });
            }

            // Event listener برای چک باکس سنوات
            if (includeSeniority) {
                includeSeniority.addEventListener('change', calculateAll);
            }

            // جلوگیری از submit فرم در حین محاسبات
            const form = document.getElementById('invoice');
            if (form) {
                form.addEventListener('submit', function (e) {
                    if (isCalculating) {
                        e.preventDefault();
                        alert('لطفاً چند لحظه صبر کنید، در حال محاسبه است...');
                    }
                });
            }

            // اجرای اولیه محاسبات
            setTimeout(() => {
                calculateAll();
            }, 100);
        });
    </script>
@endsection