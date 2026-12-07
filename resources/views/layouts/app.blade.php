<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'INTERVENTION PRO')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-100 font-sans text-slate-800">

    <div class="flex min-h-screen">

        <!-- Barre latérale -->
        <aside class="hidden w-64 shrink-0 bg-slate-900 text-white md:flex md:flex-col">
            <div class="border-b border-slate-700 px-6 py-6">
                <h1 class="text-2xl font-bold tracking-wide">INTERVENTION</h1>
                <p class="mt-1 text-sm text-slate-400">PRO · Gestion technique</p>
            </div>


<nav class="flex-1 space-y-2 px-4 py-6">

    {{-- Tableau de bord --}}
    <a href="{{ route('dashboard') }}"
        class="block rounded-lg px-4 py-3 font-medium transition
        {{ request()->routeIs('dashboard') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
        Tableau de bord
    </a>

    {{-- Liste des interventions --}}
    @can('voir interventions')
        <a href="{{ route('interventions.index') }}"
            class="block rounded-lg px-4 py-3 font-medium transition
            {{ request()->routeIs('interventions.index') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
            Tableau des interventions
        </a>
    @endcan

    {{-- Création d'une intervention --}}
    @can('creer interventions')
        <a href="{{ route('interventions.create') }}"
            class="block rounded-lg px-4 py-3 font-medium transition
            {{ request()->routeIs('interventions.create') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
            Nouvelle intervention
        </a>
    @endcan

</nav>


            <div class="border-t border-slate-700 p-5 text-sm text-slate-400">
                Application de gestion<br>
                Version 1.0
            </div>
        </aside>

        <!-- Contenu principal -->
        <main class="min-w-0 flex-1">
            <header class="border-b border-slate-200 bg-white px-6 py-5 shadow-sm">

                <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-4">
                    <div>
                        <h2 class="text-xl font-bold text-slate-800">

                            @yield('header', 'Gestion des interventions')
                        </h2>
                        <p class="mt-1 text-sm text-slate-500">
                            Suivi et administration des interventions
                        </p>
                    </div>

                    @auth
                        <div class="flex flex-wrap items-center gap-3">
@php
    $notificationsNonLues = auth()->user()->unreadNotifications()->count();
@endphp

<a href="{{ route('notifications.index') }}"
    class="relative flex items-center gap-2 rounded-lg border border-slate-200 bg-slate-50 px-4 py-3 font-semibold text-slate-700 transition hover:bg-slate-100">

    <span class="text-xl">🔔</span>
    <span>Notifications</span>

    @if($notificationsNonLues > 0)
        <span class="absolute -right-2 -top-2 flex h-6 min-w-6 items-center justify-center rounded-full bg-red-600 px-1 text-xs font-bold text-white">
            {{ $notificationsNonLues }}
        </span>
    @endif
</a>
                            <div class="rounded-lg border border-slate-200 bg-slate-50 px-4 py-2">
                                <p class="text-xs text-slate-500">Connecté en tant que</p>
                                <p class="font-bold text-slate-800">
                                    {{ auth()->user()->name }}
                                </p>
                            </div>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                    class="flex items-center gap-2 rounded-lg bg-red-600 px-5 py-3 font-bold text-white shadow-md transition hover:bg-red-700 focus:outline-none focus:ring-4 focus:ring-red-200">
                                    <span>Déconnexion</span>
                                </button>
                            </form>
                        </div>
                    @endauth
                </div>

            </header>

            <section class="mx-auto max-w-7xl p-6">
                @yield('content')
            </section>
        </main>

    </div>
</body>

</html>
