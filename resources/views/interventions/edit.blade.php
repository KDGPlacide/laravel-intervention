@extends('layouts.app')

@section('title', 'Modifier une intervention')
@section('header', 'Modifier une intervention')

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
                    Modification de {{ $intervention->reference }}
                </h3>
                <p class="mt-1 text-sm text-slate-500">
                    Modifiez les informations de cette intervention.
                </p>
            </div>

            <form action="{{ route('interventions.update', $intervention) }}" method="POST" class="space-y-6 p-6">

                @csrf
                @method('PUT')

                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700">
                        Référence
                    </label>
                    <input type="text" value="{{ $intervention->reference }}" disabled
                        class="w-full cursor-not-allowed rounded-lg border border-slate-200 bg-slate-100 px-4 py-3 text-slate-500">
                    <p class="mt-1 text-xs text-slate-400">
                        La référence ne peut pas être modifiée.
                    </p>
                </div>

                <div>
                    <label for="titre" class="mb-2 block text-sm font-semibold text-slate-700">
                        Titre *
                    </label>
                    <input type="text" id="titre" name="titre" value="{{ old('titre', $intervention->titre) }}"
                        required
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
                        class="w-full rounded-lg border border-slate-300 px-4 py-3 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">{{ old('description', $intervention->description) }}</textarea>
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
                            @foreach (['basse', 'normale', 'haute', 'urgente'] as $priorite)
                                <option value="{{ $priorite }}" @selected(old('priorite', $intervention->priorite) === $priorite)>
                                    {{ ucfirst($priorite) }}
                                </option>
                            @endforeach
                        </select>
                        @error('priorite')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="statut" class="mb-2 block text-sm font-semibold text-slate-700">
                            Statut *
                        </label>
                        <select id="statut" name="statut" required
                            class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                            @foreach (['en_attente', 'en_cours', 'terminee', 'annulee'] as $statut)
                                <option value="{{ $statut }}" @selected(old('statut', $intervention->statut) === $statut)>
                                    {{ ucfirst(str_replace('_', ' ', $statut)) }}
                                </option>
                            @endforeach
                        </select>
                        @error('statut')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                </div>

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <label for="date_intervention" class="mb-2 block text-sm font-semibold text-slate-700">
                            Date d'intervention
                        </label>
                        <input type="date" id="date_intervention" name="date_intervention"
                            value="{{ old('date_intervention', $intervention->date_intervention?->format('Y-m-d')) }}"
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
                            value="{{ old('date_limite', $intervention->date_limite?->format('Y-m-d')) }}"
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
                        Enregistrer les modifications
                    </button>
                </div>

            </form>
        </div>
    </div>

@endsection
