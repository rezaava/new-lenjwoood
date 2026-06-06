<?php

namespace App\Http\Controllers;

use App\Models\company;
use App\Models\companyUser;
use App\Models\defaultt;
use App\Models\packag_user;
use App\Models\package;
use App\Models\payslip;
use App\Models\severance;
use App\Models\tax_tables;
use Carbon\Carbon;
use DB;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Auth;
use function PHPUnit\Framework\returnSelf;
use Illuminate\Support\Facades\Validator; // برای استفاده از Validator


class UserController extends Controller
{
    public function getUsers()
    {
        $users = \App\Models\User::select('id', 'name', 'family')
            ->whereNotNull('name')
            ->whereNotNull('family') // اگر فقط کاربرانی که فامیل دارند می‌خواهی
            ->orderBy('name')
            ->get()
            ->map(function ($user) {
                $user->full_name = trim("{$user->name} {$user->family}");
                return $user;
            });

        return response()->json($users);
    }

    public function UserList()
    {
        $user = Auth::user();
        $payslips = payslip::where('user_id', $user->id)->where('status', '1')->get();
        // $chek = company::where('user_id', $user->id)->first();
        // if ($chek) {
        //     $karbarCompany = companyUser::where('company_id', $chek->id)->get();
        //     foreach ($karbarCompany as $key => $value) {
        //         $value['user'] = User::where('id', $value->user_id)->first();
        //     }
        //     // return $karbarCompany;
        //     return view('invoice.user.payslip.UserList', compact('karbarCompany', 'user'));
        // } elseif (!$chek) {

        //     return view('invoice.user.payslip.payslip', compact('id'));
        // }
        $pakages = package::get();
        $packeg_user = packag_user::orderBy('id', 'desc')->where('user_id', $user->id)->first();
        if ($packeg_user) {

            $dateFromDatabase = Carbon::parse($packeg_user->date);
            $now = Carbon::now();
            if ($dateFromDatabase->isPast()) {
                $diffDays = $dateFromDatabase->diffInDays($now);
                $diffDays = 0;
            } else {
                $diffDays = $now->diffInDays($dateFromDatabase);
            }
        } else {
            $diffDays = '0'; // 5
        }
        if ($diffDays > 0) {
            $karbarCompany = companyUser::where('company_id', $user->id)->get();
            foreach ($karbarCompany as $key => $value) {
                $value['user'] = User::where('id', $value->user_id)->first();
            }

            $role = 'modir';
            $karbar = $user;
            // return $karbar;
            return view('invoice.user.payslip.UserList', compact('karbarCompany', 'user', 'karbar', 'role', 'payslips', 'diffDays'));
        } elseif ($diffDays == 0) {
            $id = $user->id;

            $karbar = $user;
            $role = 'user';
            return view('invoice.user.payslip.payslip', compact('id', 'diffDays', 'pakages', 'karbar', 'role', 'payslips'));
        }
    }
    public function UserAddControl()
    {
        return view('invoice.user.payslip.UserAddControl');
    }
    public function UserAdd(Request $request)
    {


        $validator = Validator::make($request->all(), [
            'mobile' => [
                'required',                 // اجباری است
                'numeric',                   // باید عدد باشد
                'digits:11',                    // حداقل طول 3 کاراکتر      
            ],
        ], [
            // پیام‌های خطا به فارسی (دلخواه)
            'mobile.required' => 'فیلد الزامی است.',
            'mobile.numeric' => 'شماره تماس باید به صورت عدد وارد شود.',
            'mobile.digits' => 'شماره تماس باید 11 کاراکتر باشد.',
        ]);
        // اگر اعتبارسنجی ناموفق بود، کاربر را به صفحه قبل برگردان با خطاها
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $user = User::where('mobile', $request->mobile)->first();
        if (!$user) {
            $user = new User();
            $user->mobile = $request->mobile;
            $user->save();
        }
        // return $user;
        return view('invoice.user.payslip.UserAdd', compact('user'));
    }

    public function UserAddPost(Request $request)
    {
        // return $request;
        $validator = Validator::make($request->all(), [
            'name' => [
                'required',
                'string',
            ],
            'national' => [
                'numeric',
            ],
            'family' => [
                'required',
                'string',
            ],
        ], [
            'name.required' => 'فیلد الزامی است.',
            'name.string' => 'نام باید به صورت متن وارد شود',

            'family.required' => 'فیلد الزامی است.',
            'family.string' => 'نام خانوادگی باید به صورت متن وارد شود',

            'national.numeric' => 'کد ملی باید به صورت عدد وارد شود',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }
        $modir = Auth::user();
        $user = User::where('mobile', $request->mobile)->first();
        $user->name = $request->name;
        $user->family = $request->family;
        $user->national = $request->national;
        $user->mobile = $request->mobile;
        // return $request;
        $user->Marriage = $request->marriage;
        // Marriage برای متاهل 1 و برای مجرد 0
        $user->Children = $request->Children;
        $user->name_father = $request->name_father;

        // $carbonDate = Carbon::createFromFormat('Y-m-d', $request->date);
        // return $carbonDate;
        $user->Employment = $request->date;
        $user->save();
        // $chek = company::where('user_id', $modir->id)->first();
        $company = companyUser::where('company_id', $modir->id)->where('user_id', $user->id)->first();
        if ($company) {
            return redirect('/UserList')->with('fail', 'کارمند قبلا عضو شده است ');
        } else {
            $company = new companyUser();
            $company->user_id = $user->id;
            $company->company_id = $modir->id;
            $company->save();

            return redirect('/UserList')->with('fail', 'کارمند عضو شد  ');
        }

        // $role = Role::where('name', 'user')->first();
        // $user->addRole($role);

        // $users = User::all();


    }
    public function UserEdit($id)
    {
        $user = User::where('id', $id)->first();
        // return $user;
        return view('invoice.user.payslip.UserEdit', compact('user'));
    }

    public function UserEditPost(Request $request, $id)
    {
        // return $request;
        $user = User::where('id', $id)->first();
        $user->name = $request->name;
        $user->family = $request->family;
        $user->national = $request->national;
        $user->mobile = $request->mobile;
        $user->Marriage = $request->marriage;
        // Marriage برای متاهل 1 و برای مجرد 0
        $user->Children = $request->Children;
        $user->name_father = $request->name_father;
        $user->Employment = $request->date;
        $user->save();

        return redirect('/UserList')->with('fail', 'ویرایش با موفقیت انجام شد');


    }

    public function UserDelete($id)
    {
        // $user = User::find($id);
        // $user->delete();
        $company = companyUser::where('user_id', $id)->first();
        $company->delete();
        return redirect()->back();
    }
    public function checkByMobile(Request $request)
    {
        $request->validate([
            'mobile' => 'required|digits:11'
        ]);

        $user = User::where('mobile', $request->mobile)->first();

        if ($user) {
            return response()->json([
                'exists' => true,
                'user' => [
                    'name' => $user->name,
                    'email' => $user->email,
                    'address' => $user->address,
                ]
            ]);
        }

        return response()->json([
            'exists' => false
        ]);
    }

    public function payslipShow($id)
    {
        $payslip = payslip::where('id', $id)->first();
        $company = company::where('id', $payslip->company_id)->first();
        $user = User::where('id', $payslip->user_id)->first();
        // return $user;
        return view('invoice.user.payslip.showPayslip', compact('payslip', 'user', 'company'));
    }
    public function payslip($id)
    {
        $user = Auth::user();
        $karbar = User::where('id', $id)->first();
        $pakages = package::get();
        $date = Carbon::now();
        $packeg_user = packag_user::orderBy('id', 'desc')->where('user_id', $user->id)->first();
        if ($packeg_user) {
            $date2 = Carbon::parse($packeg_user->date);
            $diffDays = $date2->diffInDays($date); // 5
        } else {
            $diffDays = '0'; // 5
        }


        // return $diffDays;
        if ($diffDays == 0) {
            $role = "user";
            $payslips = payslip::where('user_id', $user->id)->where('status', '1')->get();
            foreach ($payslips as $key => $value) {
                // $value['company'] = company::where('id', $value->company_id)->first();
                $value['modir'] = User::where('id', $value->modir_id)->first();

            }
        } else {
            $role = "modir";
            // $chek = company::where('user_id', $user->id)->first();
            $payslips = payslip::where('user_id', $id)->where('modir_id', $user->id)->get();
            foreach ($payslips as $key => $value) {
                $value['modir'] = user::where('id', $value->modir_id)->first();
            }
        }
        // return $payslips;
        return view('invoice.user.payslip.payslip', compact('role', 'payslips', 'user', 'karbar', 'pakages', 'packeg_user', 'diffDays'));
    }
    public function getData($year)
    {
        $data = defaultt::where('years', $year)->first();
        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }
    public function payslipAdd($mid, $uid)
    {
        $user = Auth::user();

        $karbar = User::where('id', $uid)->first();
        // return $karbar;
        $defaultt = defaultt::where('id', 1)->first();
        $defaultt['children'] = $defaultt->Child_llowance * $karbar->children;
        // $defaultt['daily_salary2'] = $defaultt->daily_salary * 30;
        if ($karbar->marriage == 1) {
            $defaultt['marriage'] = $defaultt->Marriage_allowance;
            $defaultt['home'] = $defaultt->home;
        } else {
            $defaultt['marriage'] = 0;
            $defaultt['home'] = 0;
        }

        // $defaultt['marriage'] = $defaultt->Marriage_allowance * $karbar->marriage;
        //   return $mid;
        // return $defaultt;
        $sanavat = DB::table('users')
            ->select('*', DB::raw('YEAR(employment) as year_only'))->where('id', $karbar->id)
            ->first();
        $employment = severance::where('years', $sanavat->year_only)->first();
        // return $employment;
        return view('invoice.user.payslip.payslipAdd', compact('user', 'karbar', 'defaultt', 'employment'));
    }
    public function payslipAddPost(Request $request, $mid, $uid)
    {
        // برگردوندن خطاها به صورت JSON برای دیباگ (اختیاری)
        // return response()->json($request->all());


        $validator = Validator::make($request->all(), [
            // فیلدهای الزامی
            'year' => 'required|numeric|min:1398|max:1405',
            'month' => 'required|numeric|min:1|max:12',

            // فیلدهای جدید فیش حقوقی
            'work_days' => 'nullable|numeric|min:0|max:31',
            'daily_wage_rate' => 'nullable|numeric|min:0',
            'marriage_allowance_amount' => 'nullable|numeric|min:0',  // اصلاح نام
            'food_allowance_amount' => 'nullable|numeric|min:0',     // اصلاح نام
            'seniority_rate' => 'nullable|numeric|min:0',
            'housing_allowance_amount' => 'nullable|numeric|min:0',  // اصلاح نام
            'child_allowance_amount' => 'nullable|numeric|min:0',    // اصلاح نام
            'overtime_hours' => 'nullable|numeric|min:0',
            'overtime_amount' => 'nullable|numeric|min:0',
            'remaining_leave_balance' => 'nullable|numeric|min:0',
            'delay_hours' => 'nullable|numeric|min:0',
            'delay_amount' => 'nullable|numeric|min:0',
            'only_tax' => 'nullable|numeric|min:0',
            'both_ins_tax' => 'nullable|numeric|min:0',
            'advance_payment' => 'nullable|numeric|min:0',
            'loan_installment' => 'nullable|numeric|min:0',
            'insuranceValue' => 'nullable|numeric|min:0',
            'other_deductions' => 'nullable|numeric|min:0',
            'bonus' => 'nullable|numeric|min:0',
            'severance' => 'nullable|numeric|min:0',

            // فیلدهای محاسباتی
            'total_salary_benefits' => 'nullable|numeric|min:0',     // اضافه شد
            'total_insurance_subject' => 'nullable|numeric|min:0',   // اضافه شد
            'net_payable' => 'nullable|numeric|min:0',               // اضافه شد
            'total_deductions' => 'nullable|numeric|min:0',          // اضافه شد

            // فیلد status (چک‌باکس)
            'status' => 'nullable|in:on,off,0,1',

        ], [
            // پیام‌های خطای فارسی
            'year.required' => 'فیلد سال الزامی است.',
            'year.numeric' => 'سال باید به صورت عدد وارد شود.',
            'year.min' => 'سال باید بین 1398 تا 1405 باشد.',
            'year.max' => 'سال باید بین 1398 تا 1405 باشد.',

            'month.required' => 'فیلد ماه الزامی است.',
            'month.numeric' => 'ماه باید به صورت عدد وارد شود.',
            'month.min' => 'ماه باید بین 1 تا 12 باشد.',
            'month.max' => 'ماه باید بین 1 تا 12 باشد.',

            'work_days.numeric' => 'روزهای کاری باید عدد باشد.',
            'work_days.min' => 'روزهای کاری نمی‌تواند منفی باشد.',
            'work_days.max' => 'روزهای کاری حداکثر 31 روز است.',

            'daily_wage_rate.numeric' => 'نرخ دستمزد روزانه باید عدد باشد.',

            'marriage_allowance_amount.numeric' => 'مبلغ حق تاهل باید عدد باشد.',
            'food_allowance_amount.numeric' => 'مبلغ بن کارگری باید عدد باشد.',
            'seniority_rate.numeric' => 'نرخ پایه سنوات باید عدد باشد.',
            'housing_allowance_amount.numeric' => 'مبلغ حق مسکن باید عدد باشد.',
            'child_allowance_amount.numeric' => 'مبلغ حق اولاد باید عدد باشد.',

            'overtime_hours.numeric' => 'ساعات اضافه کار باید عدد باشد.',
            'overtime_amount.numeric' => 'مبلغ اضافه کار باید عدد باشد.',
            'delay_hours.numeric' => 'ساعات تاخیر باید عدد باشد.',
            'delay_amount.numeric' => 'مبلغ تاخیر باید عدد باشد.',

            'advance_payment.numeric' => 'مبلغ مساعده باید عدد باشد.',
            'loan_installment.numeric' => 'قسط وام باید عدد باشد.',
            'insuranceValue.numeric' => 'مبلغ بیمه باید عدد باشد.',
            'bonus.numeric' => 'مبلغ پاداش باید عدد باشد.',
            'severance.numeric' => 'مبلغ سنوات باید عدد باشد.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        // دریافت مقادیر پیش‌فرض با مدیریت خطا
        $defalt = defaultt::where('id', 1)->first();

        if (!$defalt) {
            return redirect()->back()->with('error', 'مقادیر پیش‌فرض سیستم یافت نشد. لطفاً با پشتیبانی تماس بگیرید.')->withInput();
        }
        $user = Auth::user();
        $payslip = new payslip();

        // اطلاعات پایه
        $payslip->year = $request->year;
        $payslip->month = $request->month;
        $payslip->user_id = $uid;
        $payslip->date = Carbon::now();

        // مزایا
        $payslip->work_days = $request->work_days;
        $payslip->daily_wage_rate = $defalt->daily_salary;
        $payslip->marriage_allowance_amount = $request->marriage_allowance_amount;
        $payslip->food_allowance_amount = $request->food_allowance_amount ?? 0;
        $payslip->seniority_rate = $request->seniority_rate ?? 0;
        $payslip->housing_allowance_amount = $request->housing_allowance_amount ?? 0;
        $payslip->child_allowance_amount = $request->child_allowance_amount ?? 0;
        $payslip->basic_salary_amount = $request->daily_wage_rate;
        // اضافه کاری و تاخیر
        $payslip->overtime_hours = $request->overtime_hours ?? 0;
        $payslip->overtime_amount = $request->overtime_amount ?? 0;
        $payslip->overtime_rate = $defalt->Overtime ?? 0;
        $payslip->delay_hours = $request->delay_hours ?? 0;
        $payslip->delay_amount = $request->delay_amount ?? 0;

        // سایر موارد
        $payslip->remaining_leave_balance = $request->remaining_leave_balance ?? 0;
        $payslip->only_tax = $request->only_tax ?? 0;
        $payslip->both_ins_tax = $request->both_ins_tax ?? 0;

        // کسورات
        $payslip->advance_payment = $request->advance_payment ?? 0;
        $payslip->loan_installment = $request->loan_installment ?? 0;
        $payslip->insuranceValue = $request->insuranceValue ?? 0;
        $payslip->other_deductions = $request->other_deductions ?? 0;

        // علی‌الحساب
        $payslip->bonus = $request->bonus ?? 0;
        $payslip->severance = $request->severance ?? 0;

        // فیلدهای محاسباتی (از جاوااسکریپت میاد)
        $payslip->total_salary_benefits = $request->total_salary_benefits ?? 0;
        $payslip->total_insurance_subject = $request->total_insurance_subject ?? 0;
        $payslip->net_payable = $request->net_payable ?? 0;
        $payslip->total_deductions = $request->total_deductions ?? 0;


        // پردازش وضعیت چک‌باکس

        if ($request->status == 'on' || $request->status == '1' || $request->status === true) {
            $payslip->status = 1;
        } else {
            $payslip->status = 0;
        }

        // ذخیره شرکت
        // $chek = company::where('user_id', $mid)->first();

        // if (!$chek) {
        //     return redirect()->back()->with('error', 'شرکت مورد نظر یافت نشد.')->withInput();
        // }


        // $payslip->company_id = $chek->id;
        $payslip->modir_id = $user->id;

        // ذخیره نهایی
        try {
            $payslip->save();
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'خطا در ذخیره اطلاعات: ' . $e->getMessage())->withInput();
        }

        // ری‌دایرکت به صفحه لیست فیش‌ها
        $karbar = User::where('id', $uid)->first();
        return redirect('/payslip/' . $karbar->id)->with('success', 'فیش حقوقی با موفقیت ثبت شد.');
    }
    public function payslipEdit($id)
    {
        $user = Auth::user();

        $payslip = payslip::where('id', $id)->first();
        $defaultt = defaultt::where('id', 1)->first();

        $karbar = User::where('id', $payslip->user_id)->first();
        $defaultt = defaultt::where('id', 1)->first();
        $defaultt['children'] = $defaultt->Child_llowance * $karbar->children;

        $defaultt['marriage'] = $defaultt->Marriage_allowance * $karbar->marriage;
        $defaultt['home'] = $defaultt->home * $karbar->marriage;

        $sanavat = DB::table('users')
            ->select('*', DB::raw('YEAR(employment) as year_only'))->where('id', $karbar->id)
            ->first();
        $employment = severance::where('years', $sanavat->year_only)->first();



        return view('invoice.user.payslip.payslipEdit', compact('user', 'karbar', 'defaultt', 'employment', 'payslip'));
    }
    public function payslipEditPost(Request $request, $id)
    {

        // برگردوندن خطاها به صورت JSON برای دیباگ (اختیاری)
        // return response()->json($request->all());


        $validator = Validator::make($request->all(), [
            // فیلدهای الزامی
            'year' => 'required|numeric|min:1398|max:1405',
            'month' => 'required|numeric|min:1|max:12',

            // فیلدهای جدید فیش حقوقی
            'work_days' => 'nullable|numeric|min:0|max:31',
            'daily_wage_rate' => 'nullable|numeric|min:0',
            'marriage_allowance_amount' => 'nullable|numeric|min:0',  // اصلاح نام
            'food_allowance_amount' => 'nullable|numeric|min:0',     // اصلاح نام
            'seniority_rate' => 'nullable|numeric|min:0',
            'housing_allowance_amount' => 'nullable|numeric|min:0',  // اصلاح نام
            'child_allowance_amount' => 'nullable|numeric|min:0',    // اصلاح نام
            'overtime_hours' => 'nullable|numeric|min:0',
            'overtime_amount' => 'nullable|numeric|min:0',
            'remaining_leave_balance' => 'nullable|numeric|min:0',
            'delay_hours' => 'nullable|numeric|min:0',
            'delay_amount' => 'nullable|numeric|min:0',
            'only_tax' => 'nullable|numeric|min:0',
            'both_ins_tax' => 'nullable|numeric|min:0',
            'advance_payment' => 'nullable|numeric|min:0',
            'loan_installment' => 'nullable|numeric|min:0',
            'insuranceValue' => 'nullable|numeric|min:0',
            'other_deductions' => 'nullable|numeric|min:0',
            'bonus' => 'nullable|numeric|min:0',
            'severance' => 'nullable|numeric|min:0',

            // فیلدهای محاسباتی
            'total_salary_benefits' => 'nullable|numeric|min:0',     // اضافه شد
            'total_insurance_subject' => 'nullable|numeric|min:0',   // اضافه شد
            'net_payable' => 'nullable|numeric|min:0',               // اضافه شد
            'total_deductions' => 'nullable|numeric|min:0',          // اضافه شد

            // فیلد status (چک‌باکس)
            'status' => 'nullable|in:on,off,0,1',

        ], [
            // پیام‌های خطای فارسی
            'year.required' => 'فیلد سال الزامی است.',
            'year.numeric' => 'سال باید به صورت عدد وارد شود.',
            'year.min' => 'سال باید بین 1398 تا 1405 باشد.',
            'year.max' => 'سال باید بین 1398 تا 1405 باشد.',

            'month.required' => 'فیلد ماه الزامی است.',
            'month.numeric' => 'ماه باید به صورت عدد وارد شود.',
            'month.min' => 'ماه باید بین 1 تا 12 باشد.',
            'month.max' => 'ماه باید بین 1 تا 12 باشد.',

            'work_days.numeric' => 'روزهای کاری باید عدد باشد.',
            'work_days.min' => 'روزهای کاری نمی‌تواند منفی باشد.',
            'work_days.max' => 'روزهای کاری حداکثر 31 روز است.',

            'daily_wage_rate.numeric' => 'نرخ دستمزد روزانه باید عدد باشد.',

            'marriage_allowance_amount.numeric' => 'مبلغ حق تاهل باید عدد باشد.',
            'food_allowance_amount.numeric' => 'مبلغ بن کارگری باید عدد باشد.',
            'seniority_rate.numeric' => 'نرخ پایه سنوات باید عدد باشد.',
            'housing_allowance_amount.numeric' => 'مبلغ حق مسکن باید عدد باشد.',
            'child_allowance_amount.numeric' => 'مبلغ حق اولاد باید عدد باشد.',

            'overtime_hours.numeric' => 'ساعات اضافه کار باید عدد باشد.',
            'overtime_amount.numeric' => 'مبلغ اضافه کار باید عدد باشد.',
            'delay_hours.numeric' => 'ساعات تاخیر باید عدد باشد.',
            'delay_amount.numeric' => 'مبلغ تاخیر باید عدد باشد.',

            'advance_payment.numeric' => 'مبلغ مساعده باید عدد باشد.',
            'loan_installment.numeric' => 'قسط وام باید عدد باشد.',
            'insuranceValue.numeric' => 'مبلغ بیمه باید عدد باشد.',
            'bonus.numeric' => 'مبلغ پاداش باید عدد باشد.',
            'severance.numeric' => 'مبلغ سنوات باید عدد باشد.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }


        $payslip = payslip::where('id', $id)->first();
        // اطلاعات پایه
        $payslip->year = $request->year;
        $payslip->month = $request->month;
        // مزایا
        $payslip->work_days = $request->work_days ?? 0;
        $payslip->daily_wage_rate = $request->daily_wage_rate ?? 0;
        $payslip->marriage_allowance_amount = $request->marriage_allowance_amount ?? 0;
        $payslip->food_allowance_amount = $request->food_allowance_amount ?? 0;
        $payslip->seniority_rate = $request->seniority_rate ?? 0;
        $payslip->housing_allowance_amount = $request->housing_allowance_amount ?? 0;
        $payslip->child_allowance_amount = $request->child_allowance_amount ?? 0;

        // اضافه کاری و تاخیر
        $payslip->overtime_hours = $request->overtime_hours ?? 0;
        $payslip->overtime_amount = $request->overtime_amount ?? 0;
        $payslip->overtime_rate = $defalt->Overtime ?? 0;
        $payslip->delay_hours = $request->delay_hours ?? 0;
        $payslip->delay_amount = $request->delay_amount ?? 0;

        // سایر موارد
        $payslip->remaining_leave_balance = $request->remaining_leave_balance ?? 0;
        $payslip->only_tax = $request->only_tax ?? 0;
        $payslip->both_ins_tax = $request->both_ins_tax ?? 0;

        // کسورات
        $payslip->advance_payment = $request->advance_payment ?? 0;
        $payslip->loan_installment = $request->loan_installment ?? 0;
        $payslip->insuranceValue = $request->insuranceValue ?? 0;
        $payslip->other_deductions = $request->other_deductions ?? 0;

        // علی‌الحساب
        $payslip->bonus = $request->bonus ?? 0;
        $payslip->severance = $request->severance ?? 0;

        // فیلدهای محاسباتی (از جاوااسکریپت میاد)
        $payslip->total_salary_benefits = $request->total_salary_benefits ?? 0;
        $payslip->total_insurance_subject = $request->total_insurance_subject ?? 0;
        $payslip->net_payable = $request->net_payable ?? 0;
        $payslip->total_deductions = $request->total_deductions ?? 0;

        // پردازش وضعیت چک‌باکس
        if ($request->status == 'on' || $request->status == '1' || $request->status === true) {
            $payslip->status = 1;
        } else {
            $payslip->status = 0;
        }

        // ذخیره نهایی
        try {
            $payslip->save();
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'خطا در ویرایش اطلاعات: ' . $e->getMessage())->withInput();
        }

        // ری‌دایرکت به صفحه لیست فیش‌ها
        $karbar = User::where('id', $payslip->user_id)->first();
        return redirect('/payslip/' . $karbar->id)->with('success', 'فیش حقوقی با موفقیت ویرایش  شد.');



        // return view('invoice.user.payslip.payslip', compact('user', 'karbar', 'role', 'payslips'));
    }
    public function payslipDelete($id)
    {
        $payslip = payslip::where('id', $id)->first();
        $payslip->delete();
        return redirect()->back();
    }
    public function package($id)
    {
        $user = Auth::user();
        $package = package::where('id', $id)->first();
        $pak = new packag_user();
        $pak->user_id = $user->id;
        // فقط تاریخ

        $date = Carbon::now()->addDays($package->day + 1)->format('Y-m-d');
        $pak->date = $date;

        $pak->pakage_id = $id;
        $pak->save();

        // return $pak;
        ////////////


        // $pakages = package::get();
        $packeg_user = $pak;

        $dateFromDatabase = Carbon::parse($packeg_user->date);
        $now = Carbon::now();

        $diffDays = $now->diffInDays($dateFromDatabase);
        $karbarCompany = companyUser::where('company_id', $user->id)->get();
        foreach ($karbarCompany as $key => $value) {
            $value['user'] = User::where('id', $value->user_id)->first();
        }

        $role = 'modir';
        $karbar = $user;

        $payslips = payslip::where('user_id', $user->id)->get();
        foreach ($payslips as $key => $value) {
            $value['modir'] = user::where('id', $value->modir_id)->first();
        }

        return view('invoice.user.payslip.UserList', compact('karbarCompany', 'user', 'karbar', 'role', 'payslips', 'diffDays'));

        // return redirect()->back()->with('success', 'خرید شما با موفقیت انجام شد.');

    }
    public function calculateTax(Request $request)
    {
     
        try {
            // دریافت داده‌ها از درخواست
            $year = $request->input('year');
            $taxableIncome = $request->input('taxable_income');  // حقوق مشمول مالیات

            // اعتبارسنجی
            if (!$year) {
                return response()->json([
                    'success' => false,
                    'message' => 'سال را وارد کنید'
                ], 400);
            }

            // if (!$taxableIncome || $taxableIncome <= 0) {
            //     return response()->json([
            //         'success' => true,
            //         'tax' => 0,
            //         'formatted_tax' => '0 ریال',
            //         'message' => 'حقوق مشمول مالیات صفر است'
            //     ]);
            // }

            // دریافت پله‌های مالیاتی از دیتابیس بر اساس سال
            $taxBrackets = tax_tables::where('year', $year)->orderBy('from_amount')->get();
//    Log:: info($taxBrackets);
            if ($taxBrackets->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => "پله‌های مالیاتی برای سال {$year} یافت نشد"
                ], 404);
            }

            // محاسبه مالیات
            $tax = $this->calculateTaxAmount($taxableIncome, $taxBrackets);

            return response()->json([
                'success' => true,
                'tax' => $tax,
                'formatted_tax' => number_format($tax) . ' ریال',
                'taxable_income' => $taxableIncome,
                'year' => $year
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'خطا در محاسبه مالیات: ' . $e->getMessage()
            ], 500);
        }
    }

    private function calculateTaxAmount($income, $brackets)
    {
        $tax = 0;
        $remainingIncome = $income;

        foreach ($brackets as $bracket) {
            $from = $bracket->from_amount;
            $to = $bracket->to_amount ?? PHP_INT_MAX;
            $rate = $bracket->rate;

            // اگر درآمد کمتر از شروع پله است، دیگر مالیاتی وجود ندارد
            if ($remainingIncome <= 0) {
                break;
            }

            // محاسبه مبلغ مشمول در این پله
            $bracketAmount = min($remainingIncome, $to - $from);

            if ($bracketAmount > 0) {
                $tax += $bracketAmount * ($rate / 100);
                $remainingIncome -= $bracketAmount;
            }

            // اگر تمام درآمد محاسبه شد، خارج شو
            if ($remainingIncome <= 0) {
                break;
            }
        }

        return (int) round($tax);
    }
}


