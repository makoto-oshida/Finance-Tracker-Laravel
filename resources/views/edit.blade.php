<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>edit</title>
</head>

<body>
   <form method="POST" action="{{ route('transactions.update', $transaction) }}">
        @csrf
        @method('PUT')
        <div>
            <label for="date">日付
                <input type="date" id="date" name="date" value="{{ $transaction->date }}">
            </label>
            @error('date')
                <p>{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label for="category">カテゴリー
                <input type="text" id="category" name="category" value="{{ $transaction->category }}">
            </label>
            @error('category')
                <p>{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label for="income">収入
                <input type="radio" id="income" name="type"  value="income" {{ $transaction->type === 'income' ? 'checked' : ''}} >
            </label>
            <label for="income">支出
                <input type="radio" id="expense" name="type" value="expense" {{ $transaction->type === 'expense' ? 'checked' : ''}} >
            </label>
            @error('type')
                <p>{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label for="amount">金額
                <input type="text" id="amount" name="amount" value="{{ $transaction->amount }}">
            </label>
            @error('amount')
                <p>{{ $message }}</p>
            @enderror
        </div>
        <div>
            <button type="submit">登録</button>
        </div>



    </form>
    <a href="{{ route('transactions.index') }}">一覧へ</a>
</body>

</html>
