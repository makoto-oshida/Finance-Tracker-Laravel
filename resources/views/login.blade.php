<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Finance-Tracker-Login</title>
</head>

<body>
    <h1>logintest</h1>
    @if (session('success'))
        <p class="success-message">
            {{ session('success') }}
        </p>
    @endif
    <a href="{{ route('register') }}">新規登録</a>

    <form method="post" action="{{ route('authenticate') }}">
        @csrf
        <div class="authenticate-id">
            <label for="userId">ユーザーID
                <input type="text" name="name" id="userId">
            </label>
            @error('name')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div class="authenticate-pass">
            <label for="password">パスワード
                <input type="password" name="password" id="password">
            </label>
            @error('password')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <button type="submit">ログイン</button>

    </form>
</body>

</html>
