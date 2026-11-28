<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'SchoolHub') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=fraunces:500,600,700|plus-jakarta-sans:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-ink-800 antialiased">
    <div class="relative flex min-h-screen flex-col items-center justify-center overflow-hidden bg-ink-900 px-4 py-10">
        <div class="pointer-events-none absolute inset-0 bg-mesh opacity-70"></div>
        <div class="pointer-events-none absolute -left-24 top-10 h-72 w-72 animate-float rounded-full bg-brand-500/20 blur-3xl"></div>
        <div class="pointer-events-none absolute -right-16 bottom-10 h-80 w-80 animate-float rounded-full bg-amber-400/15 blur-3xl" style="animation-delay:1s"></div>

        <div class="relative z-10 mb-8 text-center">
            <a href="/" class="inline-block">
                <p class="font-display text-4xl font-semibold text-white">SchoolHub</p>
                <p class="mt-2 text-xs font-semibold uppercase tracking-[0.25em] text-brand-200">Modern campus management</p>
            </a>
        </div>

        <div class="relative z-10 w-full max-w-md rounded-3xl border border-white/20 bg-white/95 p-8 shadow-glow backdrop-blur">
            {{ $slot }}
        </div>
    </div>
</body>
</html>
