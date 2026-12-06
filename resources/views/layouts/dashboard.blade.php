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
    @vite(['resources/css/app.css'])
</head>
<body class="min-h-screen bg-surface-container-low text-on-surface font-body antialiased">
    <header class="border-b border-surface-container bg-surface">
        <div class="mx-auto flex h-20 max-w-[1280px] items-center justify-between px-6 lg:px-8">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5" aria-label="Accueil TraceVerte">
                <span class="h-9 w-9 rounded-full bg-primary-container"></span>
                <span class="font-display text-[22px] font-bold text-forest-green">Trace<span class="text-primary">Verte</span></span>
            </a>

            <nav class="flex items-center gap-3 text-sm">
                <a href="{{ route('profile.edit') }}" class="rounded-full px-4 py-2 font-semibold text-on-surface hover:bg-surface-container-low">Profil</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="rounded-full border border-outline-variant px-4 py-2 font-semibold text-on-surface hover:bg-surface-container-low">Déconnexion</button>
                </form>
            </nav>
        </div>
    </header>

    <main class="mx-auto max-w-[1280px] px-6 py-10 lg:px-8">
        @if (session('status'))
            <x-alert class="mb-6">{{ session('status') }}</x-alert>
        @endif

        @yield('content')
    </main>
</body>
</html>
