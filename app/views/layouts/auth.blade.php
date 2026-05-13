<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="icon" type="image/x-icon" href="{{ assets('img/favicon.ico') }}">
    <title>@yield('title', 'ItapeCare')</title>
    @vite('app/views/css/app.css')
</head>
<body class="bg-slate-50 min-h-screen flex items-center justify-center px-4">
    @yield('content')
</body>
</html>
