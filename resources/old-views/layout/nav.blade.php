<div class="navigation">
    <div class="navigation-icon-menu">
        <ul>
            <li class="active" data-toggle="tooltip" title="داشبورد">
                <a href="#navigationDashboards" title="داشبوردها">
                    <i class="icon ti-pie-chart"></i>
                    <span class="badge badge-warning">2</span>
                </a>
            </li>

        </ul>
        <ul>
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
        </ul>
    </div>
    <div class="navigation-menu-body">
        <ul id="navigationDashboards" class="navigation-active">
            <li class="navigation-divider">داشبورد</li>

            @if(\Illuminate\Support\Facades\Auth::user()&& \Illuminate\Support\Facades\Auth::user()->hasRole('admin'))
                <li>
                    <a class="active" href="/">ایجاد فاکتور</a>
                </li>
                <li>
                    <a class="" href="/invoice/list">لیست فاکتور ها</a>
                </li>
                
            @else
                <li>
                    <a class="active" href="/#invoice">ایجاد فاکتور</a>
                </li>
                @if(\Illuminate\Support\Facades\Auth::user())
                <li>
                    <a class="" href="/invoice/list">لیست فاکتور ها</a>
                </li>

                
                <li>
                    <a class="" href="/profile">پروفایل</a>
                </li>
                @endif

            @endif
            <li>
                    <a class="" href="/search">جست و جوی مشاغل</a>
                </li>



        </ul>

    </div>
</div>
