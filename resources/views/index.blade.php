<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Finance-Tracker</title>
</head>

<body>
    <div class="transaction-list">
        <table>
            <tr>
                <th>date</th>
                <th>category</th>
                <th>income</th>
                <th>expense</th>

            </tr>
            @foreach ($transactions as $t)
                <tr>
                    <td>{{ $t['date'] }}</td>
                    <td>{{ $t['category'] }}</td>

                    @if ($t['type'] === 'income')
                        <td>{{ $t['amount'] }}</td>
                        <td></td>
                    @else
                        <td></td>
                        <td>{{ $t['amount'] }}</td>
                    @endif
                </tr>
            @endforeach

        </table>
    </div>
</body>

</html>


