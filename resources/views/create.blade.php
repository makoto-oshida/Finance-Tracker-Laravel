<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>
    <h1>作成</h1>
    <main class="page form-page">
        <form class="transaction-form" method="POST" action="{{ route('transactions.store') }}">
            @csrf

            <div class="form-field">
                <label for="date">日付
                    <input type="date" id="date" name="date" value="{{ old('date') }}">
                </label>
                @error('date')
                    <p class="error-message">{{ $message }}</p>
                @enderror
            </div>
            <div class="form-field">
                <label for="category">カテゴリー
                    <input type="text" id="category" name="category" value="{{ old('category') }}">
                </label>
                @error('category')
                    <p class="error-message">{{ $message }}</p>
                @enderror
            </div>
            <div class="form-field">
                <label for="income">収入
                    <input type="radio" id="income" name="type"
                        value="income" {{ old('type') === 'income' ? 'checked' : '' }}>
                </label>
                <label for="expense">支出
                    <input type="radio" id="expense" name="type"
                        value="expense" {{ old('type') === 'expense' ? 'checked' : '' }}>
                </label>
                @error('type')
                    <p class="error-message">{{ $message }}</p>
                @enderror
            </div>
            <div class="form-field">
                <label for="amount">金額
                    <input type="text" id="amount" name="amount" value="{{ old('amount') }}">
                </label>
                @error('amount')
                    <p class="error-message">{{ $message }}</p>
                @enderror
            </div>
            <div class="form-actions">
                <button type="submit">登録</button>
            </div>



        </form>
        <a class="back-link" href="{{ route('transactions.index') }}">一覧へ</a>
    </main>
</body>

</html>
