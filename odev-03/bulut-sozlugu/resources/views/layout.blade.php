<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title')</title>
    <meta name="description" content="AWS, Azure ve Google Cloud'daki eşdeğer servislerin sözlüğü.">
    <link rel="icon" href="/favicon.ico">
    <link rel="stylesheet" href="/css/app.css">
</head>
<body>
@yield('content')
<footer>
    <p>Bulut Altyapısı Tasarımı ve Yönetimi Atölyesi, Ödev 03 · Onur Kangal</p>
    <p>API: <a href="/api/services">/api/services</a> <span id="runtime"></span></p>
</footer>
<script src="/js/app.js" defer></script>
</body>
</html>
