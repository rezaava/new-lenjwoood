<?php

namespace App\Http\Controllers;

use App\Models\company;
use App\Models\Invoice;
use App\Models\packag_user;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    //
    public function home()
    {
        $user = Auth::user();
        // return $user;
        // $chek = company::where('user_id', $user->id)->first();
        // if ($chek) {
        //     $role = "modir";
        // } else {
        //     $role = "user";
        // }
        // return $user;
        //   $pakages = package::get();
        $date = Carbon::now();
        $packeg_user = packag_user::orderBy('id', 'desc')->where('user_id', $user->id)->first();
        if ($packeg_user) {
            $date2 = Carbon::parse($packeg_user->date);
            $diffDays = $date2->diffInDays($date); // 5
        } else {
            $diffDays = '0'; // 5
        }

        if ($diffDays == 0) {
            $role = "user";
        } else {
            $role = "modir";
        }
// return $role;
        return view('invoice.home', compact('role', 'user'));
    }

    public function newInvoice()
    {
        return view('invoice.new-invoice');
    }



    public function save(Request $request)
    {
        $inv = new Invoice();
        $inv->fullname = $request->fullname;
        $inv->type = $request->type;
        $inv->vdm = $request->vdm;
        $inv->hvdm = $request->hvdm;
        $inv->hkvdm = $request->hkvdm;
        $inv->vb = $request->vb;
        $inv->hvb = $request->hvb;
        $inv->hkvb = $request->hkvb;
        $inv->f = $request->f;
        $inv->hf = $request->hf;
        $inv->hkf = $request->hkf;
        $inv->s3c = $request->s3c;
        $inv->hs3c = $request->hs3c;
        $inv->hks3c = $request->hks3c;
        $inv->gh = $request->gh;
        $inv->hgh = $request->hgh;
        $inv->hkgh = $request->hkgh;
        $inv->bt = $request->bt;
        $inv->hbt = $request->hbt;
        $inv->hkbt = $request->khbt;
        $inv->pm = $request->pm;
        $inv->hpm = $request->hpm;
        $inv->hkpm = $request->hkpm;
        $inv->n = $request->n;
        $inv->hn = $request->hn;
        $inv->hkn = $request->hkn;
        $inv->d = $request->d;
        $inv->hd = $request->hd;
        $inv->hkd = $request->hkd;
        $inv->lm = $request->lm;
        $inv->hlm = $request->hlm;
        $inv->hklm = $request->hklm;
        $inv->p = $request->p;
        $inv->hp = $request->hp;
        $inv->hkp = $request->hkp;
        $inv->j = $request->j;
        $inv->hht25d = $request->hht25d;
        $inv->ht25d = $request->ht25d;
        $inv->jbya = $request->jbya;
        $inv->hs20d = $request->hs20d;
        $inv->s20d = $request->s20d;
        $inv->jk = $request->jk;
        $inv->user_id = Auth::user()->id;
        $inv->save();
        return redirect()->back();
    }

    public function list()
    {
        $user = Auth::user();
        if ($user->hasRole('admin')) {
            $invoices = Invoice::orderBy('id', 'desc')->get();
        } else {
            $invoices = Invoice::orderBy('id', 'desc')->where('user_id', $user->id)->get();
        }

        return view('invoice.list', compact('invoices'));
    }

    public function show($id)
    {
        $invoice = Invoice::find($id);
        return view('invoice.show', compact('invoice'));
    }
}
