<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view("auth.login");
    }

    public function Login(Request $request)
    {
        $credentials = $request->validate([
            "email" => "required|email",
            "password" => "required|string|min:8",
        ]);

        if(Auth::attempt($credentials)){
            $request->session()->regenerate();
            return redirect()->route("posts.index");
        }

        return back()->withErrors(["messsage" => "invalid email or password"] );
    }

    public function showRegisterationForm()
    {
        return view("auth.register");
    }

    public function register(Request $request)
    {
        $validationData = $request->validate([
            "email" => "required|email|unique:users",
            "name" => "required|string|max:100",
            "password" => "required|string|min:8|confirmed"
        ]);
        $user = User::create([
            "name" => $request->name,
            "email" => $request->email,
            "password" => Hash::make($request->password)
        ]);
        Auth::login($user);
        return redirect()->route("posts.index");
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route("login");
    }
}
