<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Page not found - {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col items-center justify-center bg-surface text-content-primary antialiased px-4">
    <div class="text-center">
        <p class="text-6xl font-bold text-accent-500">404</p>
        <h1 class="mt-4 text-2xl font-bold text-content-primary">Page not found</h1>
        <p class="mt-2 text-content-secondary">The page you're looking for doesn't exist or has been moved.</p>
        <a href="{{ url('/') }}" class="btn-primary mt-8 inline-flex px-6 py-3">Back to home</a>
    </div>
</body>
</html>
