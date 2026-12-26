<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function ShowForm()
    {
        return view("auth.loginForm");
    }

    public function login(Request $request)
    {

        $inputs = $request->validate([
            'phone_number' => 'required',
            'password' => 'required',
        ]);
        $user = User::where('phone_number', $inputs['phone_number'])->first();

        if ($user && $user->type === 'admin' && Auth::attempt($inputs)) {
            $request->session()->regenerate();

            return to_route('admin.dashboard');
        }

        return back()
            ->withErrors(['phone_number' => 'These credentials do not match an administrator account.'])
            ->onlyInput('phone_number');
    }
}
