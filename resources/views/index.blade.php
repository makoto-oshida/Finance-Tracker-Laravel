<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Finance-Tracker</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>
    <main class="page">
        <form method="POST" action="{{ route('logout') }}">
             @csrf
            <div class="logout">
                <button type="submit">ログアウト</button>
            </div>
        </form>

        <div class="balance">
            <p class="total-income">収入&nbsp;{{ $total_income }}</p>
            <p class="total-expense">支出&nbsp;{{ $total_expense }}</p>
            <p class="total">合計&nbsp;{{ $total_balance }}</p>
        </div>
        <div class="month">
            <a class= "button previousMonth-button"
                href="{{ route('transactions.index', ['month' => $previousMonth]) }}">前月</a>
            <span class="current-month">{{ $month }}</span>
            <a class= "button nextMonth-button" href="{{ route('transactions.index', ['month' => $nextMonth]) }}">次月</a>
        </div>
        <div class="create">
            <a href="{{ route('transactions.create') }}">＋取引追加</a>
        </div>
        <div class="transaction-list">
            <table>
                <tr>
                    <th>date</th>
                    <th>category</th>
                    <th>income</th>
                    <th>expense</th>
                    <th>edit</th>
                    <th>delete</th>

                </tr>
                @foreach ($transactions as $t)
                    <tr>
                        <td>{{ $t->date }}</td>
                        <td>{{ $t->category }}</td>

                        @if ($t->type === 'income')
                            <td>{{ $t->amount }}</td>
                            <td></td>
                        @else
                            <td></td>
                            <td>{{ $t->amount }}</td>
                        @endif
                        <td>
                            <a class="button edit-button" href="{{ route('transactions.edit', $t->id) }}">edit</a>
                        </td>
                        <td>
                            <form method="POST" action=" {{ route('transactions.destroy', $t->id) }} "
                                onsubmit="return confirm('本当に消去しますか？')">
                                @csrf
                                @method('DELETE')
                                <button type="submit">delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach

            </table>
        </div>
    </main>
</body>


</html>
