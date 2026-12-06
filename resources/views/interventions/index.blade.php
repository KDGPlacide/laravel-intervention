@extends('layouts.app')

@section('title', 'Liste des interventions')
@section('header', 'Gestion des interventions')

@section('content')

    <!-- En-tête de la page -->
    <div class="mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h3 class="text-2xl font-bold text-slate-900">Interventions</h3>
            <p class="mt-1 text-sm text-slate-500">
                Consultez et gérez toutes les interventions enregistrées.
            </p>
        </div>

        <a href="{{ route('interventions.create') }}"
            class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-5 py-3 font-semibold text-white shadow-sm transition hover:bg-blue-700">
            + Nouvelle intervention
        </a>
    </div>

    <!-- Message de confirmation -->
    @if (session('success'))
        <div class="mb-6 rounded-lg border border-green-200 bg-green-50 px-5 py-4 text-green-800">
            {{ session('success') }}
        </div>
    @endif



    <!-- Tableau -->
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-200 px-6 py-5">
            <h3 class="font-bold text-slate-900">Liste des interventions</h3>
            <p class="mt-1 text-sm text-slate-500">
                Historique des interventions enregistrées
            </p>
        </div>
        <div class="mb-6">
            <livewire:search-interventions />
        </div>

        <div class="overflow-x-auto">

        </div>
    </div>

@endsection
