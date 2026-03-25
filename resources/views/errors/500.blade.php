<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Server error - {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col items-center justify-center bg-surface text-content-primary antialiased px-4">
    <div class="text-center">
        <p class="text-6xl font-bold text-accent-500">500</p>
        <h1 class="mt-4 text-2xl font-bold text-content-primary">Something went wrong</h1>
        <p class="mt-2 text-content-secondary">We're sorry. Please try again later.</p>
        <a href="{{ url('/') }}" class="btn-primary mt-8 inline-flex px-6 py-3">Back to home</a>
    </div>
</body>
</html>
