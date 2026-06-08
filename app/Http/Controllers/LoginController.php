<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    // ログイン画面
    public function showLogin()
    {
        return view('login');
    }
    // 登録画面
    public function showRegister()
    {
        return view('register');
    }
    // 登録処理
    public function register(Request $request)
    {

        $validated = $request->validate([
            'name' => 'required|string|min:4|max:20|alpha_num|unique:users,name',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed'
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password'])
        ]);

        return redirect()->route('login');
    }
}
