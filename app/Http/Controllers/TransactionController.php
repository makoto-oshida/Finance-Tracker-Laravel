<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use PhpParser\Node\Expr\New_;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        // 月別表示
        $month = $request->input('month', now()->format('Y-m'));

        $currentMonth = Carbon::parse($month);
        $previousMonth = $currentMonth->copy()->subMonth()->format('Y-m');
        $nextMonth = $currentMonth->copy()->addMonth()->format('Y-m');

        $transactions = Transaction::query()
            ->where('user_id', Auth::id())
            ->whereYear('date', $currentMonth->year)
            ->whereMonth('date', $currentMonth->month)
            ->get();


        // 収入・支出・合計
        $total_balance = 0;
        $total_income = 0;
        $total_expense = 0;
        foreach ($transactions as $t) {
            if ($t->type === 'income') {
                $total_income += $t->amount;
            } else {
                $total_expense += $t->amount;
            }
        }
        $total_balance = $total_income - $total_expense;

        return view('index', compact('transactions', 'total_income', 'total_expense', 'total_balance', 'month', 'currentMonth', 'previousMonth', 'nextMonth'));
    }
    //登録画面
    public function create()
    {
        return 'test';
        return view('create');
    }
    //登録処理
    public function store(Request $request)
    {
        $request->validate([
            'date' => 'required',
            'category' => 'required|max:50',
            'type' => 'required|in:income,expense',
            'amount' => 'required|integer|min:1',
        ]);

        Transaction::create([
            'date' => $request->date,
            'category' => $request->category,
            'type' => $request->type,
            'amount' => $request->amount,
            'user_id' => Auth::id(),
        ]);
        return redirect()->route('transactions.index');
    }
    //編集画面
    public function edit(Transaction $transaction, Request $request)
    {
        if($request->user()->cannot('update', $transaction)) {
            abort(403);
        }
        return view('edit', compact('transaction'));
    }
    //編集処理
    public function update(Request $request, Transaction $transaction)
    {
         if ($request->user()->cannot('update', $transaction)) {
            abort(403);
        }

        $validated = $request->validate([
            'date' => 'required',
            'category' => 'required|max:50',
            'type' => 'required|in:income,expense',
            'amount' => 'required|integer|min:1',
        ]);
        
        $transaction->update([
            'date' => $validated['date'],
            'category' => $validated['category'],
            'type' => $validated['type'],
            'amount' => $validated['amount'],
        ]);

        return redirect()->route('transactions.index');
    }
    // 削除処理
    public function destroy(Request $request,Transaction $transaction)
    {
        if($request->user()->cannot('delete', $transaction)) {
            abort(403);
        }
        $transaction->delete();
        return redirect()->route('transactions.index');
    }
}
