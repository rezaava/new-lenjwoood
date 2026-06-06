
<div class="navigation"
style="box-shadow:-4px 0 10px #e7e7e7 ;"    >
    <div class="navigation-icon-menu ">
        <ul>
            <li class="active" data-toggle="tooltip" title="داشبورد">
                <a href="#navigationDashboards" title="داشبوردها">
                    <i class="icon ti-pie-chart"></i>
                    <span class="badge badge-warning">2</span>
                </a>
            </li>

        </ul>
        <ul>
            @if (\Illuminate\Support\Facades\Auth::user())
                <li data-toggle="tooltip" title="ویرایش پروفایل">
                    <a href="/profile" class="go-to-page">
                        <i class="icon ti-settings"></i>
                    </a>
                </li>

                <li data-toggle="tooltip" title="خروج">
                    <a href="/logout" class="go-to-page">
                        <i class="icon ti-power-off"></i>
                    </a>
                </li>
            @else
                <li data-toggle="tooltip" title="ورود">
                    <a href="/login" class="go-to-page">
                        <i class="icon ti-power-off"></i>
                    </a>
                </li>
            @endif
        </ul>
    </div>
    <div class="navigation-menu-body mt-4">
        <ul id="navigationDashboards" class="navigation-active">
            @if (Auth::user())
                <li class="">
                    <a href="/profile" @if (Route::is('profile')) class="active" @endif>
                        <img src="{{ asset('user.svg') }}" alt="profile" class="mr-3" width="45px">
                        @if (Auth::user()->name)
                            {{ Auth::user()->name . ' ' . Auth::user()->family }}
                        @else
                            تکمیل پروفایل
                        @endif
                    </a>
                </li>
            @endif
            <li class="">
                <a href="/" @if (Route::is('dashboard')) class="active" @endif>
                    صفحه اصلی
                </a>
            </li>

            @yield('li')


            @if (\Illuminate\Support\Facades\Auth::user() && \Illuminate\Support\Facades\Auth::user()->hasRole('admin'))

                <li>
                    <a @if (Route::is('invoice.list')) class="active" @endif href="/invoice/list">لیست فاکتور ها</a>
                </li>

                <li>
                    <a @if (Route::is('users.list')) class="active" @endif href="/users/list">لیست کاربران</a>
                </li>
            @else
                <!-- <li>
                    <a class="active" href="/#invoice">ایجاد فاکتور</a>
                </li> -->
                @if (\Illuminate\Support\Facades\Auth::user())
                    <li>
                        <a @if (Route::is('invoice.list')) class="active" @endif href="/invoice/list">
                            لیست فاکتور های من</a>
                    </li>
                    <!-- <li>
                    <a class="" href="/profile">پروفایل</a>
                </li> -->
                @endif

            @endif
            <!-- <li>
                    <a class="" href="/search">جست و جوی مشاغل</a>
                </li> -->
           
                <li>
                <a @if (Route::is('invoice')) class="active" @endif href="/invoice">ثبت فاکتور</a>
            </li>
            <li>
                <a @if (Route::is('bank')) class="active" @endif href="/search">بانک اطلاعات</a>

            </li>

            <li>
                <a  class="active"  href="/#">فروشگاه <span style="color: red;">(به زودی)</span></a>

            </li>
          

        </ul>
    <div
    style="position:relative;bottom:0;text-align:center"
    >
        <!-- <a referrerpolicy='origin' target='_blank' href='https://trustseal.enamad.ir/?id=364534&Code=iEeaL4DoIsMZikOXih8Y'><img referrerpolicy='origin' src='https://trustseal.enamad.ir/logo.aspx?id=364534&Code=iEeaL4DoIsMZikOXih8Y' alt='' style='cursor:pointer' code='iEeaL4DoIsMZikOXih8Y'></a> -->
    </div>
    </div>
</div>
