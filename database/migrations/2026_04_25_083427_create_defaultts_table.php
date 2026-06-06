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
        Schema::create('defaultts', function (Blueprint $table) {
            $table->id();
            $table->integer('daily_salary');
            $table->integer('Overtime ');///اضافه کاری
            $table->integer('Leavee'); ///مرخصی
            $table->integer(' Child_llowance'); ///حق اولاد
            $table->integer(' home'); ///حق مسکن
            $table->integer(' Marriage_allowance'); ///حق تاهل 
            $table->integer('delay'); /// نرخ تاخیر  
            $table->integer('foodAllowance');///بن 
            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('defaultts');
    }
};
