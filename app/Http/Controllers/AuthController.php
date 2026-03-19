<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\RegisterRequest;
use App\Http\Requests\LoginRequest;

class AuthController extends Controller
{
    public function showRegister(){
        return view('auth.register');
    }
    public function register(RegisterRequest $request){
        $request->validated();
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);
        Auth::login($user);
        return redirect('tasks');
    }
    public function showLogin(){
        return view('auth.login');
    }
    public function login(LoginRequest $request){
        $request->validated();
        if(Auth::attempt($request->only('email','password'))){
            $request->session()->regenerate();
            return redirect('tasks');
        };
        return back()->withErrors(['email'=>'Email veya şifre hatalı']);
    }
    public function logout(Request $request){
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}
