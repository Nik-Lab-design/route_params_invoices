<!doctype html>
<html lang="nl">
<head>
    <meta charset="utf-8">
    <title>Offerte {{ $offerte['offertenummer'] }}</title>
</head>
<body>
    <h1>Offerte: {{ $offerte['offertenummer'] }}</h1>

    <p><strong>Klant:</strong> {{ $offerte['klant'] }}</p>
    <p><strong>Bedrag:</strong> €{{ number_format($offerte['bedrag'], 2, ',', '.') }}</p>

    <p><a href="{{ route('invoices.index') }}">Terug naar offertes</a></p>
</body>
</html>
