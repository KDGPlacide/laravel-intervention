
@extends('layouts.app')

@section('header', 'Tableau de bord')

@section('content')
<div class="space-y-8">

    {{-- Présentation --}}
    <div>
        <h2 class="text-2xl font-bold text-slate-800">
            Bienvenue, {{ auth()->user()->name }} !
        </h2>

        <p class="mt-1 text-sm text-slate-500">
            Voici un aperçu de vos activités et de vos interventions.
        </p>
    </div>

    {{-- Statistiques --}}
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">

        <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
            <p class="text-sm font-medium text-slate-500">Total des interventions</p>
            <p class="mt-3 text-3xl font-bold text-slate-800">
                {{ $stats['total'] }}
            </p>
        </div>

        <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
            <p class="text-sm font-medium text-amber-600">En attente</p>
            <p class="mt-3 text-3xl font-bold text-amber-600">
                {{ $stats['en_attente'] }}
            </p>
        </div>

        <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
            <p class="text-sm font-medium text-blue-600">En cours</p>
            <p class="mt-3 text-3xl font-bold text-blue-600">
                {{ $stats['en_cours'] }}
            </p>
        </div>

        <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
            <p class="text-sm font-medium text-green-600">Terminées</p>
            <p class="mt-3 text-3xl font-bold text-green-600">
                {{ $stats['terminee'] }}
            </p>
        </div>

    </div>

    {{-- Informations complémentaires --}}
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

        <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
            <p class="text-sm font-medium text-red-600">Interventions annulées</p>
            <p class="mt-3 text-2xl font-bold text-red-600">
                {{ $stats['annulee'] }}
            </p>
        </div>

        @if(auth()->user()->hasRole('Administrateur'))
            <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                <p class="text-sm font-medium text-slate-500">Utilisateurs inscrits</p>
                <p class="mt-3 text-2xl font-bold text-slate-800">
                    {{ $usersCount }}
                </p>
            </div>
        @endif

    </div>

    {{-- Interventions récentes --}}
    <div class="overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-slate-200">

        <div class="flex flex-col gap-3 border-b border-slate-200 px-6 py-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h3 class="text-lg font-semibold text-slate-800">
                    Interventions récentes
                </h3>
                <p class="mt-1 text-sm text-slate-500">
                    Les cinq dernières interventions accessibles.
                </p>
            </div>

            <a href="{{ route('interventions.index') }}"
               class="text-sm font-semibold text-blue-600 hover:text-blue-800">
                Voir toutes les interventions →
            </a>
        </div>

        @if($interventions->isEmpty())

            <div class="px-6 py-12 text-center">
                <p class="font-medium text-slate-700">
                    Aucune intervention disponible.
                </p>
                <p class="mt-1 text-sm text-slate-500">
                    Les interventions apparaîtront ici lorsqu'elles seront créées ou affectées.
                </p>
            </div>

        @else

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200">

                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-slate-500">
                                Référence
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-slate-500">
                                Titre
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-slate-500">
                                Technicien
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-slate-500">
                                Statut
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-slate-500">
                                Date
                            </th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-200 bg-white">

                        @foreach($interventions as $intervention)
                            <tr class="hover:bg-slate-50">

                                <td class="whitespace-nowrap px-6 py-4 text-sm font-semibold text-slate-800">
                                    {{ $intervention->reference }}
                                </td>

                                <td class="px-6 py-4 text-sm text-slate-700">
                                    {{ $intervention->titre }}
                                </td>

                                <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-600">
                                    {{ $intervention->technicien?->name ?? 'Non affecté' }}
                                </td>

                                <td class="whitespace-nowrap px-6 py-4">
                                    @php
                                        $statusStyles = [
                                            'en_attente' => 'bg-amber-100 text-amber-700',
                                            'en_cours' => 'bg-blue-100 text-blue-700',
                                            'terminee' => 'bg-green-100 text-green-700',
                                            'annulee' => 'bg-red-100 text-red-700',
                                        ];

                                        $statusLabels = [
                                            'en_attente' => 'En attente',
                                            'en_cours' => 'En cours',
                                            'terminee' => 'Terminée',
                                            'annulee' => 'Annulée',
                                        ];
                                    @endphp

                                    <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $statusStyles[$intervention->statut] ?? 'bg-slate-100 text-slate-600' }}">
                                        {{ $statusLabels[$intervention->statut] ?? $intervention->statut }}
                                    </span>
                                </td>

                                <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-600">
                                    {{ $intervention->created_at?->format('d/m/Y') }}
                                </td>

                            </tr>
                        @endforeach

                    </tbody>
                </table>
            </div>

        @endif
    </div>

</div>
@endsection

