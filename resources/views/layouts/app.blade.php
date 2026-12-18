<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Bantay Baybay')</title>
    <link rel="stylesheet" href="{{ asset('css/bantaybaybay.css') }}">
</head>
<body>
@yield('content')
<script src="{{ asset('js/bantays.js') }}"></script>
</body>
</html>
