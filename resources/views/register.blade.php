<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>register</title>
</head>

<body>
    <h1>register test</h1>

    <form method="post" action="{{ route('register.store') }}">
        @csrf
        <div class="register-id">
            <label for="userId">ユーザーID
                <input type="text" name="name" id="userId">
            </label>
            @error('name')
                <p>{{ $message }}</p>
            @enderror
        </div>
        <div class="register-email">
            <label for="email">メールアドレス
                <input type="text" name="email" id="email">
            </label>
            @error('email')
                <p>{{ $message }}</p>
            @enderror
        </div>
        <div class="register-pass">
            <label for="password">パスワード
                <input type="password" name="password" id="password">
            </label>
            @error('password')
                <p>{{ $message }}</p>
            @enderror
        </div>
        <div class="confirmation">
            <label for="confirmation">パスワード確認
                <input type="password" name="password_confirmation" id="confirmation">
            </label>
            @error('password_confirmation')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <button type="submit">登録</button>

    </form>
</body>

</html>
