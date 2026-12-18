<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Bantay Baybay')</title>
    <link rel="stylesheet" href="/css/bantay.css?v={{ filemtime(public_path('css/bantay.css')) }}">
</head>
<body>
@yield('content')
<script src="/js/bantay.js?v={{ filemtime(public_path('js/bantay.js')) }}"></script>
</body>
</html>