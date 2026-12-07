@extends('layouts.app')

@section('title', 'Nouvelle intervention')
@section('header', 'Créer une intervention')

@section('content')

    <div class="mx-auto max-w-3xl">

        <div class="mb-6">
            <a href="{{ route('interventions.index') }}" class="text-sm font-medium text-blue-600 hover:text-blue-800">
                ← Retour aux interventions
            </a>
        </div>

        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

            <div class="border-b border-slate-200 px-6 py-5">
                <h3 class="text-lg font-bold text-slate-900">
                    Informations de l'intervention
                </h3>
                <p class="mt-1 text-sm text-slate-500">
                    Renseignez les informations nécessaires à la création.
                </p>
            </div>

            <form action="{{ route('interventions.store') }}" method="POST" class="space-y-6 p-6">
                @csrf

                <div>
                    <label for="reference" class="mb-2 block text-sm font-semibold text-slate-700">
                        Référence *
                    </label>
                    <input type="text" id="reference" name="reference" value="{{ old('reference') }}"
                        placeholder="Ex : INT-2026-003" required
                        class="w-full rounded-lg border border-slate-300 px-4 py-3 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                    @error('reference')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="titre" class="mb-2 block text-sm font-semibold text-slate-700">
                        Titre *
                    </label>
                    <input type="text" id="titre" name="titre" value="{{ old('titre') }}"
                        placeholder="Ex : Maintenance d'un ordinateur" required
                        class="w-full rounded-lg border border-slate-300 px-4 py-3 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                    @error('titre')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="description" class="mb-2 block text-sm font-semibold text-slate-700">
                        Description
                    </label>
                    <textarea id="description" name="description" rows="4"
                        placeholder="Décrivez le problème ou le travail à effectuer..."
                        class="w-full rounded-lg border border-slate-300 px-4 py-3 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">{{ old('description') }}</textarea>
                    @error('description')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <label for="priorite" class="mb-2 block text-sm font-semibold text-slate-700">
                            Priorité *
                        </label>
                        <select id="priorite" name="priorite" required
                            class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                            <option value="basse" @selected(old('priorite') === 'basse')>Basse</option>
                            <option value="normale" @selected(old('priorite', 'normale') === 'normale')>Normale</option>
                            <option value="haute" @selected(old('priorite') === 'haute')>Haute</option>
                            <option value="urgente" @selected(old('priorite') === 'urgente')>Urgente</option>
                        </select>
                        @error('priorite')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="date_intervention" class="mb-2 block text-sm font-semibold text-slate-700">
                            Date d'intervention
                        </label>
                        <input type="date" id="date_intervention" name="date_intervention"
                            value="{{ old('date_intervention') }}"
                            class="w-full rounded-lg border border-slate-300 px-4 py-3 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                        @error('date_intervention')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="date_limite" class="mb-2 block text-sm font-semibold text-slate-700">
                            Date limite de réalisation
                        </label>
                        <input type="date" id="date_limite" name="date_limite"
                            value="{{ old('date_limite') }}"
                            class="w-full rounded-lg border border-slate-300 px-4 py-3 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                        @error('date_limite')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="flex flex-col-reverse justify-end gap-3 border-t border-slate-100 pt-6 sm:flex-row">
                    <a href="{{ route('interventions.index') }}"
                        class="rounded-lg border border-slate-300 px-5 py-3 text-center font-semibold text-slate-700 transition hover:bg-slate-50">
                        Annuler
                    </a>

                    <button type="submit"
                        class="rounded-lg bg-blue-600 px-6 py-3 font-semibold text-white shadow-sm transition hover:bg-blue-700">
                        Enregistrer l'intervention
                    </button>
                </div>

            </form>
        </div>
    </div>

@endsection
