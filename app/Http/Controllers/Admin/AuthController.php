<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | LOGIN FORM
    |--------------------------------------------------------------------------
    */
    public function form()
    {
        return view('admin.login');
    }


    /*
    |--------------------------------------------------------------------------
    | LOGIN PROCESS
    |--------------------------------------------------------------------------
    */
    public function login(Request $r)
    {
        $credentials = $r->only('email','password');

        if (Auth::guard('admin')->attempt($credentials)) {

            $user = Auth::guard('admin')->user();

            // ✅ ROLE REDIRECT
            switch ($user->role) {

                case 'kasir':
                    return redirect()->route('kasir.dashboard');

                case 'admin':
                default:
                    return redirect()->route('admin.dashboard');
            }
        }

        return back()->with('error','Email / Password salah');
    }


    /*
    |--------------------------------------------------------------------------
    | LOGOUT
    |--------------------------------------------------------------------------
    */
    public function logout()
    {
        Auth::guard('admin')->logout();
        return redirect()->route('admin.login');
    }


    /*
    |--------------------------------------------------------------------------
    | REGISTER FORM
    |--------------------------------------------------------------------------
    */
    public function registerForm()
    {
        return view('admin.register');
    }


    /*
    |--------------------------------------------------------------------------
    | REGISTER PROCESS
    |--------------------------------------------------------------------------
    */
    public function registerStore(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:admins,email',
            'password' => 'required|min:6'
        ]);

        Admin::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'admin' // default admin
        ]);

        return redirect()->route('admin.login')
            ->with('success','Akun berhasil dibuat');
    }
}
