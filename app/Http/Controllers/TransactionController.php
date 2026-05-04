<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index() {
    
    $transactions = [
        [
         'date'=>'2026-05-05',
         'category'=>'給与',
         'type'=>'income',
         'amount'=>200000
         ],

         [
         'date'=>'2026-05-05',
         'category'=>'車両',
         'type'=>'expense',
         'amount'=>40000
         ]

    ];
    return view('index', compact('transactions'));
}
}
