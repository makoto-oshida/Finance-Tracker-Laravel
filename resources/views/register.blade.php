<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css'])
    <title>register</title>
</head>

<body>
    <main class="auth-page">
        <h1>ユーザー登録</h1>

        <form class="auth-form" method="post" action="{{ route('register.store') }}">
            @csrf
            <div class="auth-id form-field">
                <label for="userId">ユーザーID
                    <input type="text" name="name" id="userId">
                </label>
                @error('name')
                    <p>{{ $message }}</p>
                @enderror
            </div>
            <div class="register-email form-field">
                <label for="email">メールアドレス
                    <input type="text" name="email" id="email">
                </label>
                @error('email')
                    <p>{{ $message }}</p>
                @enderror
            </div>
            <div class="auth-pass form-field">
                <label for="password">パスワード
                    <input type="password" name="password" id="password">
                </label>
                @error('password')
                    <p>{{ $message }}</p>
                @enderror
            </div>
            <div class="confirmation form-field">
                <label for="confirmation">パスワード確認
                    <input type="password" name="password_confirmation" id="confirmation">
                </label>
                @error('password_confirmation')
                    <p>{{ $message }}</p>
                @enderror
            </div>

            <button type="submit">登録</button>

        </form>
    </main>
</body>

</html>
