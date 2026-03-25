<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Setting;
use App\Models\LoanApplication;
class AdminController extends Controller
{
    public function index()
    {
        $settings = Setting::where('name', 'site_info')->first();
        return view('dashboard.dashboard',compact('settings'));
    }
    public function accountSettings()
    {
        $settings = Setting::where('name', 'site_info')->first();
        return view('admin-panel.account-settings', compact('settings'));
        //  return view('dashboard.dashboard', compact('settings'));
    }

    public function updateLogo(Request $request)
    {
        if($request->hasFile('logo')){
            $logo = $request->file('logo');
            $name = time().'.'.$logo->getClientOriginalExtension();
            $logo->move(public_path('uploads/logo'), $name);
        }

        return back()->with('success','Logo Updated Successfully');
    }
    public function dashboard()
    {
        return view('dashboard.dashboard');
    }
}
