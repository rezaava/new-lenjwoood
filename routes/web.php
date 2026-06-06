<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
// use App\Http\Controllers\AuthController:
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
Route::get('/logout', [\App\Http\Controllers\AuthController::class, 'logout']);
Route::get('/login', [\App\Http\Controllers\AuthController::class, 'login'])->name('login');
Route::post('/login', [\App\Http\Controllers\AuthController::class, 'loginPost']);
Route::post('/login2', [\App\Http\Controllers\AuthController::class, 'loginPost2']);
// 



// بخش کاپیتان
Route::middleware(['auth'])->group(function () {

    Route::get('/users/list2', [App\Http\Controllers\UserController::class, 'getUsers'])->name('users.list');
    Route::get('/', [\App\Http\Controllers\InvoiceController::class, 'home'])->name('dashboard');

    Route::get('/UserList', [UserController::class, 'UserList']);
    Route::get('/UserAddControl', [UserController::class, 'UserAddControl']);
    Route::get('/UserAdd', [UserController::class, 'UserAdd']);
    Route::post('/UserAddPost', [UserController::class, 'UserAddPost']);
    Route::get('/UserEdit/{id}', [UserController::class, 'UserEdit']);
    Route::post('/UserEditPost/{id}', [UserController::class, 'UserEditPost']);
    Route::get('/UserDelete/{id}', [UserController::class, 'UserDelete']);

    Route::get('/payslip/{id}', [UserController::class, 'payslip']);
    Route::get('/payslipAdd/{mid}/{uid}', [UserController::class, 'payslipAdd']);
    Route::post('/payslipAddPost/{mid}/{uid}', [UserController::class, 'payslipAddPost']);
    Route::get('/payslipShow/{uid}', [UserController::class, 'payslipShow']);
    Route::get('/payslipEdit/{id}', [UserController::class, 'payslipEdit']);
    Route::post('/payslipEditPost/{id}', [UserController::class, 'payslipEditPost']);
    Route::get('/payslipDelete/{id}', [UserController::class, 'payslipDelete']);
    Route::get('/get-data-by-year/{year}', [UserController::class, 'getData']);
// Route::post('/get-tax/{year}', [UserController::class, 'getTax'])->name('get.tax');
Route::post('/calculate-tax', [UserController::class, 'calculateTax']);

    Route::get('/package/{id}', [UserController::class, 'package']);
    // Route::get('/check-user-by-mobile', [UserController::class, 'checkByMobile']);

    // 
    Route::get('/invoice', [\App\Http\Controllers\InvoiceController::class, 'newInvoice'])->name('invoice');
    Route::post('/invoice/save', [\App\Http\Controllers\InvoiceController::class, 'save'])->middleware('auth');
    Route::get('/invoice/list', [\App\Http\Controllers\InvoiceController::class, 'list'])->name('invoice.list');

    Route::get('/invoice/show/{id}', [\App\Http\Controllers\InvoiceController::class, 'show'])->name('invoice.show');


    Route::get('/users/list', [\App\Http\Controllers\AuthController::class, 'list'])->name('users.list');

    Route::get('/show/{id}', [\App\Http\Controllers\AuthController::class, 'show']);


    Route::get('/new', [\App\Http\Controllers\AuthController::class, 'newreg']);
    Route::post('/new', [\App\Http\Controllers\AuthController::class, 'newregForm']);

    Route::get('/register', [\App\Http\Controllers\AuthController::class, 'register']);
    Route::post('/register', [\App\Http\Controllers\AuthController::class, 'registerForm']);
    Route::get('/new-code', [\App\Http\Controllers\AuthController::class, 'code']);
    Route::post('/new-password', [\App\Http\Controllers\AuthController::class, 'password']);
    // Route::post('/check-passeord',[\App\Http\Controllers\AuthController::class,'checkpassword']);
    Route::get('/profile', [\App\Http\Controllers\AuthController::class, 'profile']);
    Route::post('/profile', [\App\Http\Controllers\AuthController::class, 'profileSave']);
    Route::get('/search', [\App\Http\Controllers\AuthController::class, 'info'])->name('bank');
    Route::get('/test', [\App\Http\Controllers\AuthController::class, 'sms']);
    Route::get('/user-information/{id}', [\App\Http\Controllers\AuthController::class, 'userInformation'])->middleware('auth')->name('bank.show');

    Route::get('/measurement_request', [\App\Http\Controllers\AuthController::class, 'measurement_request']);

    //////////////
    Route::get('/captain', [\App\Http\Controllers\CaptainController::class, 'captain']);
    Route::get('/cat_project/{id}', [\App\Http\Controllers\CaptainController::class, 'cat_project']);
    Route::post('/project/store', [\App\Http\Controllers\CaptainController::class, 'store'])->name('project.store');
    Route::get('/project/{id}', [\App\Http\Controllers\CaptainController::class, 'project']);
    Route::get('/project/{id}/measure', [\App\Http\Controllers\CaptainController::class, 'measurement']);
    Route::post('/project/{id}/measure', [\App\Http\Controllers\CaptainController::class, 'measurementpost']);

    Route::get('/project/{id}/measure_list', [\App\Http\Controllers\CaptainController::class, 'measure_list']);
    Route::get('/project/{id}/design_list', [\App\Http\Controllers\CaptainController::class, 'design_list']);

    Route::get('/project/{id}/design', [\App\Http\Controllers\CaptainController::class, 'design']);
    Route::post('/project/{id}/design', [\App\Http\Controllers\CaptainController::class, 'designpost']);

    Route::get('/status_project', [\App\Http\Controllers\CaptainController::class, 'status_project']);
    Route::get('/form_measure/{id}', [\App\Http\Controllers\CaptainController::class, 'form_measure']);
    Route::get('/form_design/{id}', [\App\Http\Controllers\CaptainController::class, 'form_design']);

    Route::get('/request_user/{id}', [\App\Http\Controllers\CaptainController::class, 'request_user']);



});