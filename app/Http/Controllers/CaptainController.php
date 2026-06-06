<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\cat_project;
use App\Models\Design;
use App\Models\File;
use App\Models\Measure_user;
use App\Models\project;
use App\Models\Measurement;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CaptainController extends Controller
{
    public function captain(){
        $cats=cat_project::get();
        return view('captain.captain',compact('cats'));
    }
    public function cat_project($id){
        $cat=cat_project::find($id);
        $projects=project::where('cat_project_id',$cat->id)->where('user_id',Auth::user()->id)->get();
        return view('captain.cat_project',compact('cat','projects'));
    }
    public function project($id){
        $cat=cat_project::find($id);
        $projects=project::where('cat_project_id',$cat->id)->get();
        return view('captain.cat_project',compact('cat'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'cat_project_id' => 'required|integer|exists:cat_projects,id',
        ]);
    
        $project = new Project();
        $project->name = $request->name;
        $project->cat_project_id = $request->cat_project_id;
        $project->user_id=Auth::user()->id;
        $project->save();
    
        return response()->json([
            'success' => true,
            'message' => 'پروژه با موفقیت اضافه شد.',
            'project' => $project
        ]);
    }
    
    public function measurement($id){
        $project=project::find($id);
        return view('captain.measurement',compact('project'));
    }
    public function measurementpost(Request $req, $id)
{
    // return $req->file('files');
    // ذخیره اطلاعات اندازه‌گیری
    $measurement = new Measurement();
    $measurement->mobile = $req->mobile;
    $measurement->desc = $req->desc;
    $measurement->address = $req->address;
    $measurement->tul = $req->tul;
    $measurement->arz = $req->arz;
    $measurement->project_id = $id;
    $measurement->save();

    // ذخیره تصاویر (اگر آپلود شده باشند)
    if ($req->hasFile('files')) {
        foreach ($req->file('files') as $file) {
            if ($file->isValid()) {

                // مسیر و نام فایل
                $file_name = rand(1111, 9999) . time() . '.' . $file->getClientOriginalExtension();
                $address = 'files/Measurement';

                // ساخت مسیر در صورت عدم وجود
                if (!file_exists(public_path($address))) {
                    mkdir(public_path($address), 0777, true);
                }

                // انتقال فایل به پوشه public/files/Measurement
                $file->move(public_path($address), $file_name);

                // ذخیره در دیتابیس
                $t_file = new \App\Models\File();
                $t_file->image = $address . '/' . $file_name;
                $t_file->project_id = $measurement->id;
                $t_file->save();
            }
        }
    } else {
        \Log::warning('No files uploaded.');
    }
    $selectedUsers = $req->input('selected_users');

    // بررسی اینکه آیا مقدار آمده یا نه
    if (!$selectedUsers || !is_array($selectedUsers)) {
        return back()->withErrors(['selected_users' => 'هیچ کاربری انتخاب نشده است.']);
    }
    
    // حلقه برای درج در جدول measure_user
    foreach ($selectedUsers as $cabinetId => $userId) {
        if (!empty($userId)) {
            DB::table('measure_users')->insert([
                'measure_id' => $measurement->id,
                'cabinet_id' => $cabinetId,
                'user_id' => $userId,
                'sender_id' => Auth::user()->id,
            ]);
        }
    }
    
    
    // \Log::info('measurement saved', [
    //     'mobile' => $req->mobile,
    //     'users' => $req->input('selected_users'),
    // ]);
    

    return redirect()->back()->with('success', 'اطلاعات و تصاویر با موفقیت ثبت شدند.');
}
   
public function design($id){
    $project=project::find($id);
    $measurement=Measurement::where('project_id',$id)->first();
    if ($measurement) {
        return view('captain.design',compact('project','measurement'));
    }else{
        return view('captain.design',compact('project'));
    }
}
public function designpost(Request $req,$id){

    $design=new Design();
    $design->specs=$req->specs;
    $design->p_measurements=$req->p_measurements;
    $design->form=$req->form;
    $design->desc=$req->desc;
    $design->project_id=$id;
    $design->save();

    if ($req->hasFile('files')) {
        foreach ($req->file('files') as $file) {
            if ($file->isValid()) {

                // مسیر و نام فایل
                $file_name = rand(1111, 9999) . time() . '.' . $file->getClientOriginalExtension();
                $address = 'files/Design';

                // ساخت مسیر در صورت عدم وجود
                if (!file_exists(public_path($address))) {
                    mkdir(public_path($address), 0777, true);
                }

                // انتقال فایل به پوشه public/files/Measurement
                $file->move(public_path($address), $file_name);

                // ذخیره در دیتابیس
                $t_file = new \App\Models\File();
                $t_file->image = $address . '/' . $file_name;
                $t_file->project_id = $design->id;
                $t_file->save();
            }
        }
    } else {
        \Log::warning('No files uploaded.');
    }

    $selectedUsers = $req->input('selected_users');

    // بررسی اینکه آیا مقدار آمده یا نه
    if (!$selectedUsers || !is_array($selectedUsers)) {
        return back()->withErrors(['selected_users' => 'هیچ کاربری انتخاب نشده است.']);
    }
    
    // حلقه برای درج در جدول measure_user
    foreach ($selectedUsers as $cabinetId => $userId) {
        if (!empty($userId)) {
            DB::table('design_users')->insert([
                'design_id' => $design->id,
                'cabinet_id' => $cabinetId,
                'user_id' => $userId,
                'sender_id' => Auth::user()->id,
            ]);
        }
    }
    return redirect()->back()->with('success', 'اطلاعات و تصاویر با موفقیت ثبت شدند.');
}
    public function measure_list($id){
        $project=project::find($id);

        $measurements=Measurement::where('project_id',$project->id)->get();

        return view('captain.measure_list',compact('measurements'));
    }
    public function design_list($id){
        $project=project::find($id);
       
        $designs=Design::where('project_id',$project->id)->get();
            
        
        return view('captain.design_list',compact('designs'));
    }
    public function form_measure($id){
        $images=File::where('project_id',$id)->get();
        $measurement=Measurement::find($id);
       return view('captain.form_measure',compact('measurement','images'));
    }
    public function form_design($id){
        $images=File::where('project_id',$id)->get();
       $design=Design::find($id);
       return view('captain.form_design',compact('design','images'));
    }
    public function request_user($id){
         $measure_users=Measure_user::where('user_id',$id)->get();
         foreach ($measure_users as $measure_user) {
            $sender=User::find($measure_user->sender_id);
            $measure_user['sender']=$sender;
            $measurement=Measurement::find($measure_user->measure_id);
            $project=project::find($measurement->project_id);
            $measure_user['project']=$project;
        }
       
         return view('captain.request_user',compact('measure_users'));
    }
    
}
