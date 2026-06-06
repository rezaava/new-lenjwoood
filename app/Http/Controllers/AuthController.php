<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Role;
use App\Models\City;

use Illuminate\Support\Facades\Auth;
use Ipe\Sdk\Facades\SmsIr;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    //
    public function sms($req, $code)
    {
        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
            'Accept' => 'text/plain',
            'x-api-key' => "N2zRP8RqCO92bEs1V6VsgnnfVd8csxGfvNubyK78NdvIbEAQ",
        ])->post('https://api.sms.ir/v1/send/verify', [
                    'mobile' => $req,
                    'templateId' => 986101,
                    'parameters' => [
                        [
                            'name' => 'code',
                            'value' => $code,
                        ],
                    ],
                ]);
        // return $response->body();
    }

    public function login()
    {
        return view('invoice.user.login');
    }
    public function loginPost(Request $request)
    {
        $mobile = $request->mobile;
        $user = user::where('mobile', $request->mobile)->first();

        // if ($user && Hash::check($request->password, $user->password)) {
        // $user->password='';
        // $user->save();
        // Auth::login($user);

        // if (!$user) {
        //     $user = new User();
        //     $code = rand(11111, 99999);
        //     $user->code = $code;
        //     $user->mobile = $request->mobile;
        //     $user->save();
        //     $this->sms($request->mobile, $code);
        // } elseif ($user) {
        //     $code = rand(11111, 99999);
        //     $user->code = $code;
        //     $user->save();
        //     $this->sms($request->mobile, $code);
        // }
        if (!$user) {
            $user = new User();
            // $code = 12345;
            $user->code = 12345;
            $user->mobile = $request->mobile;
            $user->save();
        } elseif ($user) {
            $user->code = 12345;
            $user->save();

        }
        return view('invoice.user.newreg', compact('user', 'mobile'));
        // }

    }

    public function newreg()
    {
        return view('invoice.user.newreg');
    }
    public function loginPost2(Request $req)
    {
        $user = user::where('mobile', $req->mobile)->first();
        if ($user) {
            // if ($user->active == 1) {
            //     if (Hash::check($req->password, $user->password)) {
            //         Auth::login($user);
            //         return redirect('/');
            //     } else {

            //         return redirect('/login')->with('fail', 'رمز یا موبایل اشتباه است');
            //     }
            // } else {
            if ($req->code == $user->code) {


                $user->password = bcrypt($req->password);

                $user->active = 1;
                $user->save();

                Auth::login($user);
                return redirect('/');
            } else {
                return redirect()->back()->with('fail', 'کد اشتباه است');
            }
            // }
        }
        return redirect('/login')->with('fail', 'موبایل اشتباه است');
    }

    public function register()
    {

        return view('invoice.user.register');
    }
    public function registerForm(Request $request)
    {

        $valid = validator::make(
            request()->all(),
            [

                'mobile' => 'required|numeric',
                'password' => 'required|min:8|confirmed',
                //    'password_confirmation' => 'required|min:8',

            ],
            [

                'mobile.required' => 'شماره موبایل  را وارد کنید',
                'password.required' => ' رمز عبور باید درست وارد شود'
            ]
        );
        // return $request;
        if ($valid->fails()) {
            return redirect()->back()->witherrors($valid);
        }

        $user = new User();
        $user->mobile = $request->mobile;
        // $newpass = rand(1111, 9999);
        // $user->password = bcrypt($newpass);
        // $this->sms($user->mobile, $newpass);
        $user->password = bcrypt($request->password);
        $user->save();


        $role = Role::where('name', 'user')->first();
        if (!$role) {
            $role = new Role();
            $role->name = 'user';
            $role->save();
        }
        $user->addRole($role);
        Auth::login($user);
        return redirect('/');
    }
    public function logout()
    {
        Auth::logout();
        return redirect('/login');
    }
    public function profile()
    {
        $user = Auth::user();
        $states = City::whereNull('parent')->get();
        foreach ($states as $state) {
            $cities = City::where('parent', $state->id)->get();
            $state['cities'] = $cities;
        }
        return view('invoice.user.profile', compact('user', 'states'));
    }

    public function profileSave(Request $request)
    {
        $user = User::find(Auth::user()->id);
        $user->name = $request->name;
        $user->family = $request->family;
        $user->mobile = $request->mobile;
        $user->province = $request->province;
        $user->city = $request->city;
        $user->address = $request->address;
        $user->explain = $request->explain;
        $user->national = $request->national;
        if ($request->password) {
            $user->password = bcrypt($request->password);
        }
        $user->save();
        return redirect()->back();
    }
    public function code()
    {

        return view('invoice.user.code');
    }
    public function password(Request $req)
    {


        $user = User::where('mobile', $req->mobile)->where('national', $req->national)->first();
        // sms

        if ($user) {
            $newpass = rand(1111, 9999);
            $user->password = bcrypt($newpass);
            $this->sms($user->mobile, $newpass);
            $user->code = $newpass;
            $user->save();
            // return $user;
            // send sms

            return redirect('/login');
        } else {
            return redirect()->back();
        }
    }

    public function measurement_request()
    {
        return view('invoice.user.measurement_request');
    }
    public function search2()
    {
        return view('invoice.user.search2');
    }
    // search info
    public function info(Request $req)
    {
        if (!Auth::user() or Auth::user()->hasRole('user')) {

            $states = City::whereNull('parent')->get();
            foreach ($states as $state) {
                $cities = City::where('parent', $state->id)->get();
                $state['cities'] = $cities;
            }
            // return $req;
            $users = User::where('id', '>', 1)->where('show', 1);
            if (isset($req->key)) {
                $users = $users->where([['explain', 'like', '%' . $req->key . '%'], ['show', 1]])
                    ->orWhere([['name', 'like', '%' . $req->key . '%'], ['show', 1]])
                    ->orWhere([['family', 'like', '%' . $req->key . '%'], ['show', 1]])
                    ->orWhere([['address', 'like', '%' . $req->key . '%'], ['show', 1]]);
            }
            if (isset($req->city)) {
                $users = $users->where('city', $req->city);
            }

            if (!isset($req->city) && isset($req->province)) {
                $users = $users->where('province', $req->province);
            }
            $users = $users->get();

            foreach ($users as $item) {
                $province = City::find($item->province);
                if ($province)
                    $item['provinceName'] = $province->title;
                else
                    $item['provinceName'] = '----';
                $city = City::find($item->city);
                if ($city)
                    $item['cityName'] = $city->title;
                else
                    $item['cityName'] = '----';
            }
            return view('invoice.user.search', compact('states', 'users'));

        } else {
            return view('invoice.user.search2');
        }

    }
    // user info
    public function userInformation(Request $req, $id)
    {

        $user = User::find($id);
        $city = City::find($user->city);
        $state = City::find($user->province);
        return view('invoice.user.information', compact('user', 'city', 'state'));
    }

    // user list
    public function list()
    {
        $users = User::get();
        return view('invoice.user.list', compact('users'));
    }

    // user show
    public function show(Request $req, $id)
    {

        $user = User::find($id);
        if ($user->show == 0)
            $user->show = 1;
        else
            $user->show = 0;
        $user->save();
        return redirect()->back();
    }
}
