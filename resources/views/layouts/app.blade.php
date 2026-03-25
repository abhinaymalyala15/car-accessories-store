<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <title>{{ config('app.name', 'Car Accessories Store') }} - @yield('title', 'Premium Car Accessories')</title>
    <meta name="description" content="@yield('meta_description', 'Your one-stop shop for premium car accessories.')">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="min-h-screen flex flex-col bg-surface text-content-primary antialiased font-sans">
    @include('components.header')

    <main class="flex-1">
        @yield('content')
    </main>

    @include('components.footer', ['categories' => \App\Models\Category::where('status', 'active')->orderBy('name')->get()])

    @include('components.floating-utility-bar')

    @stack('scripts')
</body>
</html>
