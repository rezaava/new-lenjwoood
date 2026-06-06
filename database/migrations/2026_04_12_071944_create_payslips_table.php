<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('payslips', function (Blueprint $table) {
            $table->id();

            // ========== اطلاعات پایه کارمند ==========
         
            // $table->date('employment_date');  تاریخ استخدام
            $table->tinyInteger('date'); ////تاریخ صدور
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('company_id');
            $table->string('status');

            // ========== نرخ‌ها و ضرایب ==========
            $table->integer('daily_wage_rate'); // دستمزد روزانه پایه
            $table->integer('overtime_rate'); // نرخ اضافه کاری (مثلاً 1.4 برابر)
            $table->integer('seniority_rate'); // نرخ سنوات.
            $table->integer('child_allowance_rate'); // حق اولاد
            $table->integer('marriage_allowance_rate'); // حق تاهل
            $table->integer('housing_allowance_rate'); // حق مسکن
            $table->integer('food_allowance_rate'); // بن کارگری

            // ========== عملکرد ماهیانه ==========
          $table->integer('year');
            $table->tinyInteger('month');
            $table->TinyInteger('work_days'); // کارکرد (تعداد روز)
            $table->integer('overtime_hours')->default(0); // ساعات اضافه کاری
            $table->integer('remaining_leave_balance '); // مانده مرخصی (ساعت یا روز)
            $table->integer('delay_hours')->default(0); // ساعات تاخیر

            // ========== مبالغ محاسبه‌شده ==========
            // مزایا و اضافات
            $table->integer('basic_salary_amount'); // مبلغ دستمزد پایه
            $table->integer('overtime_amount'); // مبلغ اضافه کاری
            $table->integer('seniority_amount'); // مبلغ سنوات

            $table->integer('child_allowance_amount'); // حق اولاد
            $table->integer('marriage_allowance_amount'); // حق تاهل
            $table->integer('housing_allowance_amount'); // حق مسکن
            $table->integer('food_allowance_amount'); // بن کارگری

            // ========== کسورات ==========
            $table->integer('insurance_amount')->default(0); // بیمه
            $table->integer('advance_payment')->default(0); // مساعده
            $table->integer('loan_installment')->default(0); // قسط وام
            $table->integer('other_deductions')->default(0); // سایر کسورات
            $table->integer('total_deductions'); // جمع کل کسورات

            // ========== جمع‌های نهایی ==========
            $table->integer('total_salary_benefits'); // جمع کل حقوق و مزایا (قبل از کسور)
            $table->integer('total_insurance_subject'); // جمع حقوق و مزایای مشمول بیمه
            $table->integer('total_tax_subject'); // جمع حقوق و مزایای مشمول مالیات
            $table->integer('net_payable'); // خالص پرداختی


            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payslips');
    }
};
