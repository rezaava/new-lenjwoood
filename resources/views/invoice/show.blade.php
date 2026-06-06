@extends('layout.master')
@section('content')
    <div class="card">
        <div class="card-body">
            <div class="card-title d-flex justify-content-between align-items-center">
                مشاهده فاکتور {{ $invoice->id }}
            </div>


            <div class="row">
                <div class="col-md-12 mb-3">
                    <label for="validationCustom01">مشتری</label>
                    <input name="fullname" type="text" class="form-control" id="validationCustom01" placeholder="نام"
                        value="{{ $invoice->fullname }}" required="">

                </div>
                <div class="col-md-12 mb-3">
                    <label for="validationCustom01">نوع کابینت</label>
                    <input name="type" type="text" class="form-control" id="validationCustom01" placeholder="نام"
                        value="{{ $invoice->type }}" required="">

                </div>
                <div class="col-md-4 mb-3">
                    <label for="validationCustom01">متراژ ورق درب مصرفی</label>
                    <input name="vdm" onkeyup1="changehkvdm()" type="text" class="form-control" id="vdm"
                        value="{{ $invoice->vdm }}" required="">

                </div>

                <div class="col-md-4 mb-3">
                    <label for="validationCustom01">قیمت 1متر ورق درب </label>
                    <input name="hvdm" onkeyup1="changehkvdm()" type="text" class="form-control" id="hvdm"
                        value="{{ number_format($invoice->hvdm) }}" required="">

                </div>
                <div class="col-md-4 mb-3">
                    <label for="validationCustom01">هزینه کل ورق درب مصرفی</label>
                    <input name="hkvdm" onkeyup1="changehkvdm()" type="text" class="form-control" id="hkvdm"
                        readonly value="{{ $invoice->hkvdm }}" required="">

                </div>
                <script>
                    function changehkvdm() {
                        document.getElementById('hkvdm').value = document.getElementById('vdm').value * document.getElementById('hvdm')
                            .value
                        jam()
                    }
                </script>
                <div class="col-md-4 mb-3">
                    <label for="validationCustom01">متراژ ورق بدنه </label>
                    <input name="vb" onkeyup1="changehkvb()" type="text" class="form-control" id="vb"
                        value="{{ $invoice->vb }}" required="">

                </div>

                <div class="col-md-4 mb-3">
                    <label for="validationCustom01">قیمت 1متر ورق بدنه </label>
                    <input name="hvb" onkeyup1="changehkvb()" type="text" class="form-control" id="hvb"
                        value="{{ number_format($invoice->hvb) }}" required="">

                </div>
                <div class="col-md-4 mb-3">
                    <label for="validationCustom01">هزینه کل ورق بدنه </label>
                    <input name="hkvb" onkeyup1="changehkvb()" type="text" class="form-control" id="hkvb"
                        readonly value="{{ $invoice->hkvb }}" required="">

                </div>
                <script>
                    function changehkvb() {
                        document.getElementById('hkvb').value = document.getElementById('vb').value * document.getElementById('hvb')
                            .value
                        jam()
                    }
                </script>
                <div class="col-md-4 mb-3">
                    <label for="validationCustom01">متراژ فیبر</label>
                    <input name="f" onkeyup1="changehkf()" type="text" class="form-control" id="f"
                        value="{{ $invoice->f }}" required="">

                </div>

                <div class="col-md-4 mb-3">
                    <label for="validationCustom01">قیمت 1متر فیبر </label>
                    <input name="hf" onkeyup1="changehkf()" type="text" class="form-control" id="hf"
                        value="{{ number_format($invoice->hf) }}" required="">

                </div>
                <div class="col-md-4 mb-3">
                    <label for="validationCustom01">هزینه کل فیبر </label>
                    <input name="hkf" onkeyup1="changehkf()" type="text" class="form-control" id="hkf"
                        readonly value="{{ $invoice->hkf }}" required="">

                </div>

                <script>
                    function changehkf() {
                        document.getElementById('hkf').value = document.getElementById('f').value * document.getElementById('hf').value
                        jam()
                    }
                </script>

                <div class="col-md-4 mb-3">
                    <label for="validationCustom01">متراژ صفحه 3 سانت </label>
                    <input name="s3c" onkeyup1="changes3c()" type="text" class="form-control" id="s3c"
                        value="{{ $invoice->s3c }}" required="">

                </div>

                <div class="col-md-4 mb-3">
                    <label for="validationCustom01">قیمت 1متر صفحه 3 سانت </label>
                    <input name="hs3c" onkeyup1="changes3c()" type="text" class="form-control" id="hs3c"
                        value="{{ number_format($invoice->hs3c) }}" required="">

                </div>
                <div class="col-md-4 mb-3">
                    <label for="validationCustom01">هزینه کل صفحه 3 سانت </label>
                    <input name="hks3c" onkeyup1="changes3c()" type="text" class="form-control" id="hks3c"
                        readonly value="{{ $invoice->hks3c }}" required="">

                </div>

                <script>
                    function changes3c() {
                        document.getElementById('hks3c').value = document.getElementById('s3c').value * document.getElementById('hs3c')
                            .value
                        jam()
                    }
                </script>
                <div class="col-md-4 mb-3">
                    <label for="validationCustom01">متراژ قرنیز </label>
                    <input name="gh" onkeyup1="changegh()" type="text" class="form-control" id="gh"
                        value="{{ $invoice->gh }}" required="">

                </div>

                <div class="col-md-4 mb-3">
                    <label for="validationCustom01">قیمت 1متر قرنیز </label>
                    <input name="hgh" onkeyup1="changegh()" type="text" class="form-control" id="hgh"
                        value="{{ number_format($invoice->hgh) }}" required="">

                </div>
                <div class="col-md-4 mb-3">
                    <label for="validationCustom01">هزینه کل قرنیز </label>
                    <input name="hkgh" onkeyup1="changegh()" type="text" class="form-control" id="hkgh"
                        readonly value="{{ $invoice->hkgh }}" required="">

                </div>
                <script>
                    function changegh() {
                        document.getElementById('hkgh').value = document.getElementById('gh').value * document.getElementById('hgh')
                            .value
                        jam()
                    }
                </script>
                <div class="col-md-12 mb-3">
                    <label for="validationCustom01">جمع </label>
                    <input name="j" type="text" class="form-control" id="j" readonly
                        value="{{ $invoice->j }}" required="">

                </div>

                <script>
                    function jam() {
                        document.getElementById('j').value =
                            Number(document.getElementById('hkvdm').value) +
                            Number(document.getElementById('hkvb').value) +
                            Number(document.getElementById('hkf').value) +
                            Number(document.getElementById('hks3c').value) +
                            Number(document.getElementById('hkgh').value)
                        ht25d()
                    }
                </script>
                <div class="col-md-12 mb-3">
                    <label for="validationCustom01">درصد سربار تولید </label>
                    <input name="ht25d" type="text" class="form-control" id="ht25d" readonly
                        value="{{ $invoice->hht25d }}" required="">

                </div>
                <div class="col-md-12 mb-3">
                    <label for="validationCustom01">هزینه تولید ... درصد </label>
                    <input name="ht25d" type="text" class="form-control" id="ht25d" readonly
                        value="{{ $invoice->ht25d }}" required="">

                </div>

                <script>
                    function ht25d() {
                        document.getElementById('ht25d').value =
                            Number(document.getElementById('j').value) * 25 / 100
                        jbya()
                    }
                </script>

                <div class="col-md-4 mb-3">
                    <label for="validationCustom01">تعداد پین طبقه </label>
                    <input name="bt" onkeyup1="changebt()" type="text" class="form-control" id="bt"
                        value="{{ $invoice->bt }}" required="">

                </div>

                <div class="col-md-4 mb-3">
                    <label for="validationCustom01">قیمت 1عدد پین طبقه </label>
                    <input name="hbt" onkeyup1="changebt()" type="text" class="form-control" id="hbt"
                        value="{{ number_format($invoice->hbt) }}" required="">

                </div>
                <div class="col-md-4 mb-3">
                    <label for="validationCustom01">هزینه کل پین طبقه </label>
                    <input name="khbt" onkeyup1="changebt()" type="text" class="form-control" id="hkbt"
                        readonly value="{{ $invoice->hkbt }}" required="">

                </div>
                <script>
                    function changebt() {
                        document.getElementById('hkbt').value = document.getElementById('bt').value * document.getElementById('hbt')
                            .value
                        jbya()
                    }
                </script>
                <div class="col-md-4 mb-3">
                    <label for="validationCustom01">تعداد پیچ مصرفی </label>
                    <input name="pm" onkeyup1="changepm()" type="text" class="form-control" id="pm"
                        value="{{ $invoice->pm }}" required="">

                </div>

                <div class="col-md-4 mb-3">
                    <label for="validationCustom01">قیمت 1عدد پیچ </label>
                    <input name="hpm" onkeyup1="changepm()" type="text" class="form-control" id="hpm"
                        value="{{ number_format($invoice->hpm) }}" required="">

                </div>
                <div class="col-md-4 mb-3">
                    <label for="validationCustom01">هزینه کل پیچ مصرفی </label>
                    <input name="hkpm" onkeyup1="changepm()" type="text" class="form-control" id="hkpm"
                        readonly value="{{ $invoice->hkpm }}" required="">

                </div>
                <script>
                    function changepm() {
                        document.getElementById('hkpm').value = document.getElementById('pm').value * document.getElementById('hpm')
                            .value
                        jbya()
                    }
                </script>

                <div class="col-md-4 mb-3">
                    <label for="validationCustom01">قیمت 1متر نوار </label>
                    <input name="n" onkeyup1="changen()" type="text" class="form-control" id="n"
                        value="{{ number_format($invoice->n) }}" required="">

                </div>

                <div class="col-md-4 mb-3">
                    <label for="validationCustom01">هزینه نوار </label>
                    <input name="hn" onkeyup1="changen()" type="text" class="form-control" id="hn"
                        value="{{ number_format($invoice->hn) }}" required="">

                </div>
                <div class="col-md-4 mb-3">
                    <label for="validationCustom01">هزینه کل نوار </label>
                    <input name="hkn" onkeyup1="changen()" type="text" class="form-control" id="hkn"
                        readonly value="{{ $invoice->hkn }}" required="">

                </div>

                <script>
                    function changen() {
                        document.getElementById('hkn').value = document.getElementById('n').value * document.getElementById('hn').value
                        jbya()
                    }
                </script>
                <div class="col-md-4 mb-3">
                    <label for="validationCustom01">تعداد دستگیره </label>
                    <input name="d" onkeyup1="changed()" type="text" class="form-control" id="d"
                        value="{{ $invoice->d }}" required="">

                </div>

                <div class="col-md-4 mb-3">
                    <label for="validationCustom01">قیمت 1عدد دستگیره </label>
                    <input name="hd" onkeyup1="changed()" type="text" class="form-control" id="hd"
                        value="{{ number_format($invoice->hd) }}" required="">

                </div>
                <div class="col-md-4 mb-3">
                    <label for="validationCustom01">هزینه کل دستگیره </label>
                    <input name="hkd" onkeyup1="changed()" type="text" class="form-control" id="hkd"
                        readonly value="{{ $invoice->hkd }}" required="">

                </div>

                <script>
                    function changed() {
                        document.getElementById('hkd').value = document.getElementById('d').value * document.getElementById('hd').value
                        jbya()
                    }
                </script>
                <div class="col-md-4 mb-3">
                    <label for="validationCustom01">تعداد لولا معمولی </label>
                    <input name="lm" onkeyup1="changelm()" type="text" class="form-control" id="lm"
                        value="{{ $invoice->lm }}" required="">

                </div>

                <div class="col-md-4 mb-3">
                    <label for="validationCustom01">قیمت 1عدد لولا معمولی </label>
                    <input name="hlm" onkeyup1="changelm()" type="text" class="form-control" id="hlm"
                        value="{{ number_format($invoice->hlm) }}" required="">

                </div>
                <div class="col-md-4 mb-3">
                    <label for="validationCustom01">هزینه کل لولا معمولی </label>
                    <input name="hklm" onkeyup1="changelm()" type="text" class="form-control" id="hklm"
                        readonly value="{{ $invoice->hklm }}" required="">

                </div>
                <script>
                    function changelm() {
                        document.getElementById('hklm').value = document.getElementById('lm').value * document.getElementById('hlm')
                            .value
                        jbya()
                    }
                </script>
                <div class="col-md-4 mb-3">
                    <label for="validationCustom01">تعداد پایه </label>
                    <input name="p" onkeyup1="changep()" type="text" class="form-control" id="p"
                        value="{{ $invoice->p }}" required="">

                </div>

                <div class="col-md-4 mb-3">
                    <label for="validationCustom01">قیمت 1عدد پایه </label>
                    <input name="hp" onkeyup1="changep()" type="text" class="form-control" id="hp"
                        value="{{ number_format($invoice->hp) }}" required="">

                </div>
                <div class="col-md-4 mb-3">
                    <label for="validationCustom01">هزینه کل پایه </label>
                    <input name="hkp" onkeyup1="changep()" type="text" class="form-control" id="hkp"
                        readonly value="{{ $invoice->hkp }}" required="">

                </div>

                <script>
                    function changep() {
                        document.getElementById('hkp').value = document.getElementById('p').value * document.getElementById('hp').value
                        jbya()
                    }
                </script>
                <div class="col-md-12 mb-3">
                    <label for="validationCustom01"> جمع با یراق آلات</label>
                    <input name="jbya" type="text" class="form-control" id="jbya" readonly
                        value="{{ $invoice->jbya }}" required="">

                </div>

                <script>
                    function jbya() {
                        document.getElementById('jbya').value =
                            Number(document.getElementById('j').value) +
                            Number(document.getElementById('ht25d').value) +
                            Number(document.getElementById('hkbt').value) +
                            Number(document.getElementById('hkpm').value) +
                            Number(document.getElementById('hkn').value) +
                            Number(document.getElementById('hkd').value) +
                            Number(document.getElementById('hklm').value) +
                            Number(document.getElementById('hkp').value)

                        s20d()
                    }
                </script>
                <div class="col-md-12 mb-3">
                    <label for="validationCustom01">حاشیه سود</label>
                    <input name="hs20d" type="text" class="form-control" id="s20d" readonly
                        value="{{ $invoice->hs20d }}" required="">

                </div>
                <div class="col-md-12 mb-3">
                    <label for="validationCustom01"> سود ...درصد</label>
                    <input name="s20d" type="text" class="form-control" id="s20d" readonly
                        value="{{ $invoice->s20d }}" required="">

                </div>
                <script>
                    function s20d() {
                        document.getElementById('s20d').value =
                            Number(document.getElementById('jbya').value) * 20 / 100
                        jk()
                    }
                </script>
                <div class="col-md-12 mb-3">
                    <label for="validationCustom01"> جمع کل</label>
                    <input name="jk" type="text" class="form-control" id="jk" readonly
                        value="{{ $invoice->jk }}" required="">

                </div>
                <div class="col-md-12 mb-3">
                    <label for="validationCustom01"> جمع کل با مالیات 10درصد</label>
                    <input name="" type="text" class="form-control" id="tax" readonly
                        value="{{ floor(str_replace(',', '', $invoice->jk) * 1.1) }}" required="">

                </div>

                <script>
                    function jk() {
                        document.getElementById('jk').value =
                            Number(document.getElementById('s20d').value) +
                            Number(document.getElementById('jbya').value)

                    }
                </script>
            </div>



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
        elems = document.getElementById('tax')

        x = Math.floor(Number(elems.value))
        var str = x.toString().split('.');
        if (str[0].length >= 4) {
            str[0] = str[0].replaceAll(/(\d)(?=(\d{3})+$)/g, '$1,');
        }
        if (str[1] && str[1].length >= 5) {
            str[1] = str[1].replaceAll(/(\d{3})/g, '$1 ');
        }
        ff = str.join('.')
        elems.value = ff
    </script>
@endsection
