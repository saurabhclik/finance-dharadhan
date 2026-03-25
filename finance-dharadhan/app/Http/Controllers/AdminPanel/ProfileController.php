<?php

namespace App\Http\Controllers\AdminPanel;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Session;

class ProfileController extends Controller
{

    public function edit()
    {
        $userId = session::get('user_id');
        $users = User::find($userId);
        return view('admin-panel.profile.edit', compact('users'));
    }

    public function update(Request $request, $id)
    {
        $users = User::find($id);

        $users->name = $request->name;
        $users->email = $request->email;

        $users->save();

        return redirect()->back()->with('success','Profile Updated Successfully');
    }
}
