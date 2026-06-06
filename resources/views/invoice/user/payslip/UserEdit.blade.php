

<!-- //////////////////////// -->

@extends('layout.master')
@section('content')
<style>.datepicker-container {
            position: relative;
            width: 100%;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-weight: 600;
            color: #333;
            font-size: 13px;
        }

        .form-control {
            width: 100%;
            padding: 8px 12px;
            font-size: 14px;
            border: 1.5px solid #e0e0e0;
            border-radius: 8px;
            transition: all 0.3s ease;
            background: white;
            cursor: pointer;
            font-family: inherit;
        }

        .form-control:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 2px rgba(102, 126, 234, 0.1);
        }

        .datepicker-box {
            position: absolute;
            top: 100%;
            right: 0;
            background: white;
            border: 1px solid #ddd;
            z-index: 1000;
            display: none;
            width: 280px;
            padding: 12px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
            margin-top: 5px;
        }

        .form-row {
            display: flex;
            gap: 8px;
            margin-bottom: 12px;
        }

        .form-row .col {
            flex: 1;
        }

        .form-row select {
            width: 100%;
            padding: 6px 8px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 12px;
            cursor: pointer;
            background: white;
        }

        .days-grid {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 3px;
            text-align: center;
            margin-top: 8px;
        }

        .day,
        .weekday {
            padding: 5px 0;
            border-radius: 6px;
            font-size: 11px;
        }

        .weekday {
            font-weight: bold;
            background: #f5f5f5;
            color: #333;
        }

        .day {
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .day:hover {
            background: #667eea;
            color: white;
        }

        h3 {
            color: #333;
            margin-bottom: 16px;
            text-align: center;
            font-size: 18px;
        }</style>
    <div class="card">
        <div class="card-body">
            <div class="card-title d-flex justify-content-between align-items-center">
                ثبت کاربر جدید
            </div>
            <form class="" action="/UserEditPost/{{ $user->id }}" method="post" id="invoice">
                @csrf
                <div class="row">
                    <div class="col-md-12 mb-3">
                        <label for="mobile">شماره تماس</label>
                        <input name="mobile" type="text" class="form-control" id="mobile" placeholder="شماره تماس"
                            value="{{ $user->mobile }}">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="name"> نام </label>
                        <input name="name" type="text" class="form-control" value="{{ $user->name }}" id="name">
                        @error('name')
                            <small style="color: red;">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="family"> نام خانوادگی </label>
                        <input name="family" type="text" class="form-control" value="{{ $user->family }}" id="family">
                        @error('family')
                            <small style="color: red;">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="national"> کد ملی </label>
                        <input name="national" type="number" class="form-control" value="{{$user->national}}" id="national">
                        @error('national')
                            <small style="color: red;">{{ $message }}</small>
                        @enderror
                    </div>
                    <!-- ////////////// -->
                         <div class="col-md-4 mb-3">
                        <label for="Children"> تعداد فرزند</label>
                        <input name="Children" type="number" class="form-control" value="{{$user->children}}" id="Children">
                        @error('Children')
                            <small style="color: red;">{{ $message }}</small>
                        @enderror
                    </div>
                        <div class="col-md-4 mb-3">
                        <label for="name_father"> نام پدر  </label>
                        <input name="name_father" type="text" class="form-control" value="{{$user->name_father}}" id="name_father">
                        @error('name_father')
                            <small style="color: red;">{{ $message }}</small>
                        @enderror
                    </div>
                    
                    <div class="col-md-4">
                      <div class="datepicker-container">
            <label> تاریخ استخدام</label>
            <input type="text" name="date" id="datepicker-input-2" class="form-control"
                placeholder="انتخاب تاریخ" readonly style="cursor: pointer">
            <div class="datepicker-box" id="datepicker-box-2"></div>
        </div>
            </div>
                    
<div class="col-md-4 mb-3">
    <label class="form-label d-block"> وضعیت تأهل </label>
    <div class="form-check form-check-inline">
        <input class="form-check-input" type="radio" name="marriage" id="married" value="1"
            {{ old('marriage', $user->marriage ?? '') == '1' ? 'checked' : '' }}>
        <label class="form-check-label" for="married"> متأهل </label>
    </div>
    <div class="form-check form-check-inline">
        <input class="form-check-input" type="radio" name="marriage" id="single" value="0"
            {{ old('marriage', $user->marriage ?? '') == '0' ? 'checked' : '' }}>
        <label class="form-check-label" for="single"> مجرد </label>
    </div>
    @error('marriage')
        <small class="text-danger d-block">{{ $message }}</small>
    @enderror
</div>

                </div>
                <button class="btn "  style="background-color: #249720; color: white;    border: none;" type="submit">ذخیره </button>
            </form>
        </div>
    </div>
    <script>

        document.getElementById('mobile').addEventListener('input', function () {
            const mobile = this.value;

            if (mobile.length === 11) {

                fetch('/check-user-by-mobile?mobile=' + mobile)
                    .then(res => res.json())
                    .then(data => {

                        if (data.exists) {
                            document.getElementById('name').value = data.user.name ?? '';
                            document.getElementById('email').value = data.user.email ?? '';
                            document.getElementById('address').value = data.user.address ?? '';
                            document.getElementById('status').innerText = 'کاربر پیدا شد و اطلاعات پر شد.';
                        } else {
                            document.getElementById('status').innerText =
                                'کاربری با این شماره وجود ندارد، لطفاً اطلاعات را وارد کنید.';
                        }

                    });
            }
        });

    </script>
  
    <script>
    const monthNames = ['فروردین', 'اردیبهشت', 'خرداد', 'تیر', 'مرداد', 'شهریور',
        'مهر', 'آبان', 'آذر', 'دی', 'بهمن', 'اسفند'
    ];
    const daysInMonth = [31, 31, 31, 31, 31, 31, 30, 30, 30, 30, 30, 29];

    function j2g(jy, jm, jd) {
        jy += 1595;
        let days = -355668 + (365 * jy) + parseInt(jy / 33) * 8 + parseInt(((jy % 33) + 3) / 4) +
            jd + (jm < 7 ? (jm - 1) * 31 : ((jm - 7) * 30) + 186);
        let gy = 400 * parseInt(days / 146097);
        days %= 146097;
        if (days > 36524) {
            gy += 100 * parseInt(--days / 36524);
            days %= 36524;
            if (days >= 365) days++;
        }
        gy += 4 * parseInt(days / 1461);
        days %= 1461;
        if (days > 365) {
            gy += parseInt((days - 1) / 365);
            days = (days - 1) % 365;
        }
        let gd = days + 1;
        const sal = [0, 31, ((gy % 4 == 0 && gy % 100 != 0) || (gy % 400 == 0)) ? 29 : 28, 31, 30, 31, 30, 31, 31, 30,
            31, 30, 31
        ];
        let gm = 0;
        for (gm = 1; gm <= 12 && gd > sal[gm]; gm++) gd -= sal[gm];
        return [gy, gm, gd];
    }

    function g2j(gy, gm, gd) {
        const gdm = [0, 31, 59, 90, 120, 151, 181, 212, 243, 273, 304, 334];
        let jy = (gy > 1600 ? 979 : 0),
            gy2 = gy - (gy > 1600 ? 1600 : 621);
        let days = 365 * gy2 + parseInt((gy2 + 3) / 4) - parseInt((gy2 + 99) / 100) +
            parseInt((gy2 + 399) / 400) - 80 + gd + gdm[gm - 1];
        jy += 33 * parseInt(days / 12053);
        days %= 12053;
        jy += 4 * parseInt(days / 1461);
        days %= 1461;
        if (days > 365) {
            jy += parseInt((days - 1) / 365);
            days = (days - 1) % 365;
        }
        let jm = (days < 186) ? 1 + parseInt(days / 31) : 7 + parseInt((days - 186) / 30);
        let jd = 1 + ((days < 186) ? (days % 31) : ((days - 186) % 30));
        return [jy, jm, jd];
    }

    function buildDatePicker(boxId, inputId) {
        const container = document.getElementById(boxId);
        const input = document.getElementById(inputId);
        
        if (!container || !input) {
            console.error(`عنصر پیدا نشد: ${boxId} یا ${inputId}`);
            return;
        }

        const yearSelect = document.createElement('select');
        const monthSelect = document.createElement('select');

        const row = document.createElement('div');
        row.className = 'form-row';
        const col1 = document.createElement('div');
        const col2 = document.createElement('div');
        col1.className = col2.className = 'col';
        col1.appendChild(yearSelect);
        col2.appendChild(monthSelect);
        row.appendChild(col1);
        row.appendChild(col2);

        const weekdayRow = document.createElement('div');
        weekdayRow.className = 'days-grid';
        ['ش', 'ی', 'د', 'س', 'چ', 'پ', 'ج'].forEach(d => {
            const el = document.createElement('div');
            el.className = 'weekday';
            el.textContent = d;
            weekdayRow.appendChild(el);
        });

        const daysGrid = document.createElement('div');
        daysGrid.className = 'days-grid';

        container.innerHTML = '';
        container.appendChild(row);
        container.appendChild(weekdayRow);
        container.appendChild(daysGrid);

        function fillYearMonth() {
            for (let y = 1398; y <= 1405; y++) {
                const opt = document.createElement('option');
                opt.value = y;
                opt.textContent = y;
                yearSelect.appendChild(opt);
            }

            monthNames.forEach((name, i) => {
                const opt = document.createElement('option');
                opt.value = i + 1;
                opt.textContent = name;
                monthSelect.appendChild(opt);
            });
        }

        function buildCalendar(jy, jm) {
            daysGrid.innerHTML = '';
            const [gy, gm, gd] = j2g(jy, jm, 1);
            const firstDay = new Date(gy, gm - 1, gd).getDay();
            let offset = (firstDay + 1) % 7;

            for (let i = 0; i < offset; i++) {
                const empty = document.createElement('div');
                daysGrid.appendChild(empty);
            }

            for (let d = 1; d <= daysInMonth[jm - 1]; d++) {
                const day = document.createElement('div');
                day.className = 'day';
                day.textContent = d;
                day.onclick = () => {
                    const formattedDate = `${jy}/${String(jm).padStart(2, '0')}/${String(d).padStart(2, '0')}`;
                    input.value = formattedDate;
                    container.style.display = 'none';
                };
                daysGrid.appendChild(day);
            }
        }

        input.addEventListener('click', (e) => {
            e.stopPropagation();
            container.style.display = 'block';
        });

        document.addEventListener('click', (e) => {
            if (!container.contains(e.target) && e.target !== input) {
                container.style.display = 'none';
            }
        });

        yearSelect.addEventListener('change', () => {
            buildCalendar(+yearSelect.value, +monthSelect.value);
        });

        monthSelect.addEventListener('change', () => {
            buildCalendar(+yearSelect.value, +monthSelect.value);
        });

        fillYearMonth();
        
        const today = new Date();
        const [jy, jm, jd] = g2j(today.getFullYear(), today.getMonth() + 1, today.getDate());
        yearSelect.value = jy;
        monthSelect.value = jm;
        buildCalendar(jy, jm);
    }

    buildDatePicker('datepicker-box-2', 'datepicker-input-2');
    </script>
            
@endsection
