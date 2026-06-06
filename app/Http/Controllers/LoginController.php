<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    // ログイン画面
    public function showLogin() {
        return view('login');
    }
    // 登録画面
    public function showRegister() {
        return view('register');
    }
}
