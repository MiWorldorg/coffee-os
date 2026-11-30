<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/png" href="{{ asset('images/coffeeos-logo.png') }}">
    <title>{{ config('app.name', 'CoffeeOS') }}</title>
    @vite(['resources/js/app.css', 'resources/js/coffeeos.js'])
</head>
<body>
    <div id="coffeeos-app"></div>
</body>
</html>
