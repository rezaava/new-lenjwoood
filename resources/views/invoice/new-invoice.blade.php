@extends('layout.master')
@section('content')
    <div class="card">
        <div class="card-body">
            <div class="card-title d-flex justify-content-between align-items-center">
                ثبت فاکتور جدید
            </div>

            <form class="" action="/invoice/save" method="post" id="invoice">
                @csrf
                <div class="row">
                    <div class="col-md-12 mb-3">
                        <label for="validationCustom01">مشتری</label>
                        <input name="fullname" type="text" class="form-control" id="validationCustom01" placeholder="نام"
                            value="" autofocus required>

                    </div>
                    <div class="col-md-12 mb-3">
                        <label for="validationCustom01">نوع کابینت</label>
                        <input name="type" type="text" class="form-control" id="validationCustom01" placeholder="نام"
                            value="" required="">

                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="validationCustom01">متراژ ورق درب مصرفی</label>
                        <input name="vdm" onkeyup="changehkvdm()" type="number" step="0.01" class="form-control"
                            id="vdm" value="1.95" required="">

                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="validationCustom01">قیمت 1متر درب </label>
                        <input name="hvdm" onkeyup="changehkvdm()" type="text" class="form-control price-input" id="hvdm"
                            value="0" required="">

                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="validationCustom01">هزینه کل ورق درب مصرفی</label>
                        <input name="hkvdm" onkeyup="changehkvdm()" type="text" class="ashar form-control"
                            id="hkvdm" readonly value="0" required="">

                    </div>
                    <script>
                        function changehkvdm() {
                            var price = parseInt(document.getElementById('hvdm').value.replace(/,/g, ''))
                            document.getElementById('hkvdm').value = document.getElementById('vdm').value * price
                            round2(document.getElementById('hkvdm'))
                            jam()
                        }
                    </script>
                    <div class="col-md-4 mb-3">
                        <label for="validationCustom01">متراژ ورق بدنه </label>
                        <input name="vb" onkeyup="changehkvb()" type="number" step="0.01" class="form-control"
                            id="vb" value="5.20" required="">

                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="validationCustom01">قیمت 1متر ورق بدنه </label>
                        <input name="hvb" onkeyup="changehkvb()" type="text" class="form-control price-input" id="hvb"
                            value="0" required="">

                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="validationCustom01">هزینه کل ورق بدنه مصرفی</label>
                        <input name="hkvb" onkeyup="changehkvb()" type="text" class="ashar form-control"
                            id="hkvb" readonly value="0" required="">

                    </div>
                    <script>
                        function changehkvb() {
                            document.getElementById('hkvb').value = document.getElementById('vb').value * parseInt(document.getElementById('hvb').value.replace(/,/g, ''))
                            round2(document.getElementById('hkvb'))

                            jam()
                        }
                    </script>
                    <div class="col-md-4 mb-3">
                        <label for="validationCustom01">متراژ فیبر </label>
                        <input name="f" onkeyup="changehkf()" type="number" step="0.01" class="form-control"
                            id="f" value="1.60" required="">

                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="validationCustom01">قیمت 1متر فیبر </label>
                        <input name="hf" onkeyup="changehkf()" type="text" class="form-control price-input" id="hf"
                            value="0" required="">

                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="validationCustom01">هزینه کل فیبر </label>
                        <input name="hkf" onkeyup="changehkf()" type="text" class="ashar form-control"
                            id="hkf" readonly value="0" required="">

                    </div>

                    <script>
                        function changehkf() {
                            document.getElementById('hkf').value = document.getElementById('f').value * parseInt(document.getElementById('hf').value.replace(/,/g, ''))
                            round2(document.getElementById('hkf'))

                            jam()
                        }
                    </script>

                    <div class="col-md-4 mb-3">
                        <label for="validationCustom01">متراژ صفحه 3 سانت </label>
                        <input name="s3c" onkeyup="changes3c()" type="number" step="0.01" class="form-control"
                            id="s3c" value="1" required="">

                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="validationCustom01">قیمت 1متر صفحه 3 سانت </label>
                        <input name="hs3c" onkeyup="changes3c()" type="text" class="form-control price-input" id="hs3c"
                            value="0" required="">

                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="validationCustom01">هزینه کل صفحه 3 سانت </label>
                        <input name="hks3c" onkeyup="changes3c()" type="text" class="ashar form-control"
                            id="hks3c" readonly value="0" required="">

                    </div>

                    <script>
                        function changes3c() {
                            document.getElementById('hks3c').value = document.getElementById('s3c').value * parseInt(document.getElementById('hs3c').value.replace(/,/g, ''))
                            round2(document.getElementById('hks3c'))

                            jam()
                        }
                    </script>
                    <div class="col-md-4 mb-3">
                        <label for="validationCustom01">متراژ قرنیز </label>
                        <input name="gh" onkeyup="changegh()" type="number" step="0.01" class="form-control"
                            id="gh" value="1" required="">

                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="validationCustom01">قیمت 1متر قرنیز </label>
                        <input name="hgh" onkeyup="changegh()" type="text" class="form-control price-input" id="hgh"
                            value="0" required="">

                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="validationCustom01">هزینه کل قرنیز </label>
                        <input name="hkgh" onkeyup="changegh()" type="text" class="ashar  form-control"
                            id="hkgh" readonly value="0" required="">

                    </div>
                    <script>
                        function changegh() {
                            document.getElementById('hkgh').value = document.getElementById('gh').value * parseInt(document.getElementById('hgh').value.replace(/,/g, ''))
                            round2(document.getElementById('hkgh'))

                            jam()
                        }
                    </script>
                    <div class="col-md-12 mb-3">
                        <label for="validationCustom01">جمع </label>
                        <input name="j" type="text" class="ashar form-control" id="j" readonly
                            value="0" required="">

                    </div>

                    <script>
                        function jam() {
                            document.getElementById('j').value =
                                Number(document.getElementById('hkvdm').value.replaceAll(',', '')) +
                                Number(document.getElementById('hkvb').value.replaceAll(',', '')) +
                                Number(document.getElementById('hkf').value.replaceAll(',', '')) +
                                Number(document.getElementById('hks3c').value.replaceAll(',', '')) +
                                Number(document.getElementById('hkgh').value.replaceAll(',', ''))
                            round2(document.getElementById('j'))

                            ht25d()
                        }
                    </script>
                    <script>
                        function ht25d() {
                            document.getElementById('ht25d').value =
                                Number(document.getElementById('j').value.replaceAll(',', '')) * Number(document.getElementById('hht25d')
                                    .value.replaceAll(',', '')) / 100
                            round2(document.getElementById('ht25d'))

                            jbya()
                        }

                        function ht25da() {
                            ht25d()
                        }
                    </script>
                    <div class="col-md-12 mb-3">
                        <label for="validationCustom01">درصد هزینه تولید </label>
                        <input name="hht25d" onkeyup="ht25da()" type="number" class="form-control" id="hht25d"
                            value="25" required="">

                    </div>
                    <div class="col-md-12 mb-3">
                        <label for="validationCustom01">هزینه تولید ... درصد </label>
                        <input name="ht25d" type="text" class="ashar form-control" id="ht25d" readonly
                            value="0" required="">

                    </div>



                    <div class="col-md-4 mb-3">
                        <label for="validationCustom01">تعداد پین طبقه </label>
                        <input name="bt" onkeyup="changebt()" type="number" class="form-control" id="bt"
                            value="18" required="">

                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="validationCustom01">قیمت 1عدد پین طبقه </label>
                        <input name="hbt" onkeyup="changebt()" type="text" class="form-control price-input" id="hbt"
                            value="0" required="">

                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="validationCustom01">هزینه کل پین طبقه </label>
                        <input name="khbt" onkeyup="changebt()" type="text" class="ashar form-control"
                            id="hkbt" readonly value="0" required="">

                    </div>
                    <script>
                        function changebt() {
                            document.getElementById('hkbt').value = document.getElementById('bt').value * parseInt(document.getElementById('hbt').value.replace(/,/g, ''))
                            round2(document.getElementById('hkbt'))

                            jbya()
                        }
                    </script>
                    <div class="col-md-4 mb-3">
                        <label for="validationCustom01">تعداد پیچ مصرفی </label>
                        <input name="pm" onkeyup="changepm()" type="number" class="form-control" id="pm"
                            value="130" required="">

                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="validationCustom01">قیمت 1عدد پیچ </label>
                        <input name="hpm" onkeyup="changepm()" type="text" class="form-control price-input" id="hpm"
                            value="0" required="">

                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="validationCustom01">هزینه کل پیچ مصرفی </label>
                        <input name="hkpm" onkeyup="changepm()" type="text" class="ashar form-control"
                            id="hkpm" readonly value="0" required="">

                    </div>
                    <script>
                        function changepm() {
                            document.getElementById('hkpm').value = document.getElementById('pm').value * parseInt(document.getElementById('hpm').value.replace(/,/g, ''))
                            round2(document.getElementById('hkpm'))

                            jbya()
                        }
                    </script>

                    <div class="col-md-4 mb-3">
                        <label for="validationCustom01">متراژ نوار </label>
                        <input name="n" onkeyup="changen()" type="number" step="0.01" class="form-control"
                            id="n" value="26" required="">

                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="validationCustom01">قیمت 1متر نوار </label>
                        <input name="hn" onkeyup="changen()" type="text" class="form-control price-input" id="hn"
                            value="0" required="">

                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="validationCustom01">هزینه کل نوار </label>
                        <input name="hkn" onkeyup="changen()" type="text" class="ashar form-control"
                            id="hkn" readonly value="0" required="">

                    </div>

                    <script>
                        function changen() {
                            document.getElementById('hkn').value = document.getElementById('n').value * parseInt(document.getElementById('hn').value.replace(/,/g, ''))
                            round2(document.getElementById('hkn'))

                            jbya()
                        }
                    </script>
                    <div class="col-md-4 mb-3">
                        <label for="validationCustom01">تعداد دستگیره </label>
                        <input name="d" onkeyup="changed()" type="number" class="form-control" id="d"
                            value="6" required="">

                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="validationCustom01">قیمت 1عدد دستگیره </label>
                        <input name="hd" onkeyup="changed()" type="text" class="form-control price-input" id="hd"
                            value="0" required="">

                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="validationCustom01">هزینه کل دستگیره </label>
                        <input name="hkd" onkeyup="changed()" type="text" class="ashar form-control"
                            id="hkd" readonly value="0" required="">

                    </div>

                    <script>
                        function changed() {
                            document.getElementById('hkd').value = document.getElementById('d').value * parseInt(document.getElementById('hd').value.replace(/,/g, ''))
                            round2(document.getElementById('hkd'))

                            jbya()
                        }
                    </script>
                    <div class="col-md-4 mb-3">
                        <label for="validationCustom01">تعداد لولا معمولی </label>
                        <input name="lm" onkeyup="changelm()" type="number" class="form-control" id="lm"
                            value="12" required="">

                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="validationCustom01">قیمت 1عدد لولا معمولی </label>
                        <input name="hlm" onkeyup="changelm()" type="text" class="form-control price-input" id="hlm"
                            value="0" required="">

                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="validationCustom01">هزینه کل لولا معمولی </label>
                        <input name="hklm" onkeyup="changelm()" type="text" class="ashar form-control"
                            id="hklm" readonly value="0" required="">

                    </div>
                    <script>
                        function changelm() {
                            document.getElementById('hklm').value = document.getElementById('lm').value * parseInt(document.getElementById('hlm').value.replace(/,/g, ''))
                            round2(document.getElementById('hklm'))

                            jbya()
                        }
                    </script>
                    <div class="col-md-4 mb-3">
                        <label for="validationCustom01">تعداد پایه </label>
                        <input name="p" onkeyup="changep()" type="number" class="form-control" id="p"
                            value="6" required="">

                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="validationCustom01">قیمت 1عدد پایه </label>
                        <input name="hp" onkeyup="changep()" type="text" class="form-control price-input" id="hp"
                            value="0" required="">

                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="validationCustom01">هزینه کل پایه </label>
                        <input name="hkp" onkeyup="changep()" type="text" class="ashar form-control"
                            id="hkp" readonly value="0" required="">

                    </div>

                    <script>
                        function changep() {
                            document.getElementById('hkp').value = document.getElementById('p').value * parseInt(document.getElementById('hp').value.replace(/,/g, ''))
                            round2(document.getElementById('hkp'))

                            jbya()
                        }
                    </script>
                    <div class="col-md-12 mb-3">
                        <label for="validationCustom01"> جمع با یراق آلات</label>
                        <input name="jbya" type="text" class="ashar form-control" id="jbya" readonly
                            value="0" required="">

                    </div>

                    <script>
                        function jbya() {
                            document.getElementById('jbya').value =
                                Number(document.getElementById('j').value.replaceAll(',', '')) +
                                Number(document.getElementById('ht25d').value.replaceAll(',', '')) +
                                Number(document.getElementById('hkbt').value.replaceAll(',', '')) +
                                Number(document.getElementById('hkpm').value.replaceAll(',', '')) +
                                Number(document.getElementById('hkn').value.replaceAll(',', '')) +
                                Number(document.getElementById('hkd').value.replaceAll(',', '')) +
                                Number(document.getElementById('hklm').value.replaceAll(',', '')) +
                                Number(document.getElementById('hkp').value.replaceAll(',', ''))

                            round2(document.getElementById('jbya'))

                            s20d()
                        }
                    </script>
                    <script>
                        function s20d() {

                            document.getElementById('s20d').value =
                                Number(document.getElementById('jbya').value.replaceAll(',', '')) * Number(document.getElementById('hs20d')
                                    .value.replaceAll(',', '')) / 100
                            round2(document.getElementById('s20d'))

                            jk()
                        }

                        function s20da() {
                            s20d()
                        }
                    </script>
                    <div class="col-md-12 mb-3">
                        <label for="validationCustom01"> حاشیه درصد سود</label>
                        <input name="hs20d" onkeyup="s20da()" type="number" class="form-control" id="hs20d"
                            value="20" required="">

                    </div>
                    <div class="col-md-12 mb-3">
                        <label for="validationCustom01"> مبلغ درصد سود</label>
                        <input name="s20d" type="text" class="ashar form-control" id="s20d" readonly
                            value="0" required="">
                    </div>

                    <div class="col-md-12 mb-3">
                        <label for="validationCustom01"> جمع کل</label>
                        <input name="jk" type="text" class="ashar form-control" id="jk" readonly
                            value="0" required="">

                    </div>

                    <script>
                        function jk() {

                            document.getElementById('jk').value =
                                Number(document.getElementById('s20d').value.replaceAll(',', '')) +
                                Number(document.getElementById('jbya').value.replaceAll(',', ''))
                            round2(document.getElementById('jk'))

                        }
                    </script>
                </div>

                <button class="btn btn-primary" type="submit">ذخیره فاکتور</button>
            </form>

        </div>
    </div>
    <div class="card">
        <div class="row">
            <div class="col-md-12">
                <style>
                    li {
                        margin-bottom: 10px;
                        margin-right: 10px;
                        margin-left: 10px;
                    }
                </style>
                <li>
                    قیمت کار بر اساس دیواری ارتفاع 70 لحاظ گردیده است
                </li>
                <li>
                    مابه تفاوت ارتفاع دیواری به ازاء هر سانت یونیت 1/5 درصد به متراژ دیواری اضافه میشود قیمت(مترمربع)
                </li>
                <li>
                    محاسبه ارتفاع 30سانتیمتر=1/5 درصد ضربدر 20 سانتیمتر مابه التفاوت ارتفاع 70 تا 90
                    یعنی به ازای هر یک متر کابینت دیواری ارتفاع 90 - سی سانتیمتر به متراژ دیواری اضافه میشود
                </li>
                <li>
                    نماکاری بر اساس مترمربع قیمت گذاری شود به روش زیر

                    قیمت پایه ورق با نوارکاری ضربدر 1/5 ممبران ، بدون نوارکاری الی 1/5 ام دی اف با نوارکاری
                </li>
                <li>
                    کمد قدی ایستادی به عمق دیواری 3 برابر دیواری و به عمق زمینی 3 برابر زمینی محاسبه میشود
                </li>
                <li>
                    کمد قدی از زمین تا زیر دیواری یا بلعکس ، دیواری تاروی صفحه 2 برابر دیواری یا زمینی بر مینای عمق کمد
                    محاسبه میشود
                </li>
                <li>
                    بالا یخچالی به عمق 55 به متراژ زمینی محابه شود
                </li>
                <li>
                    در انواع کابینت کلاسیک ستون ها جداگانه محاسبه شود
                </li>
                <li>
                    در انواع قیمت گذاری ، کابینت برمینای تاج ف پاخور و زیر چراغی محاسبه گردیده مگر در کارهای کلاسیک که تاج
                    های خاص و چند پله نصب که با مشتری توافق حاصل شود
                </li>
                <li>
                    اپن ساده بر اساس 1/5 برابر کابینت زمینی و نماهای پهلو جداگانه محاسبه شود
                </li>
                <li>
                    کمدال کنج ، مجموع دو ضلع منهای 30سانتی متر محاسبه شود
                </li>
                <li>
                    لینتل های حجمی بزرگ 1/9قیمت ورق و لینتل های کوچک 2/2 قیمت ورق محاسبه می گردد
                </li>
                <li>
                    مابه تفاوت صفحه 3 به 5 به ازای هر متر طول 100،000 تومان لحاظ گردد و در صفحه های خاص قیمت توافقی میباشد
                </li>
                <li>
                    صفحه اضافه 3 سانتی هر متر طول 400،000 تومان لحاظ گردد
                </li>
                <li>
                    هزینه ریل جداگانه محاسبه می گردد
                </li>

            </div>
        </div>
    </div>
    <script>
        function round2(elems) {
            // elems = document.getElementsByClassName('ashar')[0]
            // alert(elems.value)
            // for(i=0;i<=elems.length;i++){
            //     if(i==0)
            x = Math.floor(Number(elems.value))
            // alert(x)


            var str = x.toString().split('.');
            // alert(str)
            if (str[0].length >= 4) {
                str[0] = str[0].replaceAll(/(\d)(?=(\d{3})+$)/g, '$1,');
            }
            if (str[1] && str[1].length >= 5) {
                str[1] = str[1].replaceAll(/(\d{3})/g, '$1 ');
            }
            ff = str.join('.')
            // alert(ff)



            elems.value = ff
            // }
        }

        document.querySelectorAll('.price-input').forEach(input => {
            input.addEventListener('input', function() {
                let value = this.value.replace(/,/g, '').replace(/\D/g,
                ''); // حذف کاماها و کاراکترهای غیرعددی
                this.value = new Intl.NumberFormat('en-US').format(value); // فرمت هزارگان
            });
        });

        document.getElementById('invoice').addEventListener('submit', function(e) {
            document.querySelectorAll('.price-input').forEach(input => {
                input.value = input.value.replace(/,/g, ''); // حذف کاماها قبل از ارسال به سرور
            });
        });
    </script>
@endsection
