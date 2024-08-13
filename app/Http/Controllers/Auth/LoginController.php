<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    /*
        Fungsi menampilkan form login
    */
    public function index()
    {
        return view('auth.login');
    }
    
    /*
        Fungsi login administrator
    */
    public function login(LoginRequest $request)
    {
        $checkAuth = Auth::guard('web')->attempt($request->only('email', 'password'), $request->remember_me);

        if (!$checkAuth) {
            return back()->with('error', 'Login gagal! Email atau Password salah!');
        }

        return redirect()->intended(route('admin.dashboard.view'));
    }

}
