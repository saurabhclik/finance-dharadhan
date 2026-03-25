<?php

namespace App\Http\Controllers\AdminPanel;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

    class AuthController extends Controller
    {
        public function login()
        {
            try {

            

                return view('admin-panel.login');

            } catch (\Exception $e) {
                return back()->with('error', $e->getMessage());
            }
        }

        public function login_submit(Request $request)
        {
            try {

                $request->validate([
                    'email' => 'required|email',
                    'password' => 'required'
                ]);

                $user = DB::table('users')
                    ->where('email', $request->email)
                    ->first();

                if (!$user) {
                    return back()->with('error', 'Email not found');
                }

                if (Hash::check($request->password, $user->password)) {

                    $remember_token = Str::random(60);

                    DB::table('users')
                        ->where('id', $user->id)
                        ->update(['remember_token' => $remember_token]);

                    session()->put('remember_token', $remember_token);
                    session()->put('user_id', $user->id);

                    return redirect()->route('admin-panel.dashboard');
                }

                return back()->with('error', 'Invalid Password');

            } catch (\Exception $e) {
                return back()->with('error', 'Something went wrong : ' . $e->getMessage());
            }
        }

        public function logout()
        {
            try {

                session()->flush();

                return redirect()->route('admin.login');

            } catch (\Exception $e) {
                return back()->with('error', $e->getMessage());
            }
        }

        
    }
