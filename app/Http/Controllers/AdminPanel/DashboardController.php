<?php

namespace App\Http\Controllers\AdminPanel;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function dashboard()
    {
        if (!session()->has('token')) {
            return redirect()->route('v1');
        }

        return view('admin-panel.dashboard');
    }
}
