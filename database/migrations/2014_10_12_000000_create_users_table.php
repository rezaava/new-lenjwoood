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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('family');
            $table->string('name_father'); //نام پدر
            $table->tinyInteger('marriage'); ///تاهل
            $table->tinyInteger('children'); ///فرزند
            $table->string('mobile');///شماره موبایل
            $table->string('province');////استان
            $table->text('address'); ////ادرس
            $table->string('city');
            $table->time('employment'); ///تاریخ استخدام
            $table->string('postal_code');///کد پستی
            $table->string('explain');
            $table->string('national');///کد ملی
            $table->string('password');//پسورد
            $table->text('code');//پسورد
            $table->integer('show');
            $table->integer('active');
            $table->rememberToken();
            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
