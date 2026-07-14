<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css'])
    <title>Finance-Tracker-Login</title>
</head>

<body>
    <main class="auth-page">
        <h1>ログイン</h1>
        @if (session('success'))
            <p class="success-message">
                {{ session('success') }}
            </p>
        @endif
        <a class="register-link" href="{{ route('register') }}">新規登録</a>

        <form class="auth-form" method="post" action="{{ route('authenticate') }}">
            @csrf
            <div class="form-field">
                <label for="userId">ユーザーID
                    <input type="text" name="name" id="userId">
                </label>
                @error('name')
                    <p>{{ $message }}</p>
                @enderror
            </div>

            <div class="form-field">
                <label for="password">パスワード
                    <input type="password" name="password" id="password">
                </label>
                @error('password')
                    <p>{{ $message }}</p>
                @enderror
            </div>

            <button type="submit">ログイン</button>

        </form>
    </main>
</body>

</html>
