<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'TraceVerte')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@600;700&family=Source+Code+Pro:wght@500&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css'])
    @stack('head')
</head>
<body class="flex min-h-screen flex-col overflow-x-hidden bg-surface font-body text-on-surface antialiased">
    <x-navbar />

    <main class="flex-1 bg-surface-container-low">
        @if (session('status'))
            <div class="mx-auto max-w-[1280px] px-6 pt-6 lg:px-8">
                <x-alert>{{ session('status') }}</x-alert>
            </div>
        @endif
        @if (session('error'))
            <div class="mx-auto max-w-[1280px] px-6 pt-6 lg:px-8">
                <x-alert type="error">{{ session('error') }}</x-alert>
            </div>
        @endif

        @yield('content')
    </main>

    <x-footer />
    <x-chat-widget />
</body>
</html>
