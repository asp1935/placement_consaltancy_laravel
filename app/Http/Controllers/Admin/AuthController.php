<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    //
     public function showLoginForm()
    {
        return view('admin.adminLogin');
    }

    
    public function Login(Request $request)
    {
        $credentials = $request->only('email', 'password');
        if (Auth::guard('web')->attempt($credentials)) {
            return redirect()->intended('/admin');
        }
        return back()->withErrors(['email' => 'Invalid credentials'])->onlyInput('email');
    }

}


