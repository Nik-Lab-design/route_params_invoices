<!doctype html>
<html lang="nl">
<head>
    <meta charset="utf-8">
    <title>Offertes</title>
</head>
<body>
    <h1>Offertes</h1>
    <ul>
        @foreach($offertes as $key => $data)
            <li>
                <a href="{{ route('invoices.show', ['id' => $key]) }}">
                    {{ $data['offertenummer'] }} — {{ $data['klant'] }} — €{{ number_format($data['bedrag'], 2, ',', '.') }}
                </a>
            </li>
        @endforeach
    </ul>
</body>
</html>
