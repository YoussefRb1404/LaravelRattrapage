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
    @vite(['resources/css/app.css', 'resources/js/profile.js'])
</head>
<body class="min-h-screen bg-surface-container-low text-on-surface font-body antialiased">
    <main class="min-h-screen flex items-center justify-center px-4 py-10 sm:px-6">
        <div class="w-full max-w-md">
            <a href="{{ route('home') }}" class="mb-6 flex items-center justify-center gap-2.5" aria-label="Retour à l'accueil TraceVerte">
                <span class="flex h-10 w-10 items-center justify-center rounded-full bg-primary-container text-primary">
                    <svg width="24" height="24" viewBox="0 0 36 36" fill="none" aria-hidden="true">
                        <path d="M6 30C6 16 15 6 30 6C30 21 20 30 6 30Z" fill="currentColor" opacity=".35"/>
                        <path d="M7 29C12 24 16 19 20 15C23 12 26 9 29 7" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/>
                    </svg>
                </span>
                <span class="font-display text-[22px] font-bold text-forest-green">Trace<span class="text-primary">Verte</span></span>
            </a>

            <section class="rounded-2xl border border-outline-variant bg-surface p-6 shadow-[0_16px_40px_rgba(27,67,50,0.10)] sm:p-8">
                @yield('content')
            </section>

            <p class="mt-5 text-center text-xs text-on-surface-variant">
                Transparence de la ferme à l'assiette
            </p>
        </div>
    </main>
</body>
</html>
