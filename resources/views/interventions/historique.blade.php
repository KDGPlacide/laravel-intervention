@extends('layouts.app')

@section('title', 'Historique de l’intervention')

@section('content')
<div class="mx-auto max-w-5xl px-4 py-8">

    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">
                Historique de l’intervention
            </h1>
            <p class="mt-1 text-slate-600">
                Référence : {{ $intervention->reference }}
            </p>
        </div>

        <a href="{{ route('interventions.index') }}"
           class="rounded-lg bg-slate-700 px-4 py-2 text-white hover:bg-slate-800">
            Retour
        </a>
    </div>

    <div class="rounded-xl bg-white p-6 shadow-sm">

        @forelse ($historiques as $historique)
            <div class="border-b border-slate-200 py-5 last:border-0">

                <div class="flex flex-wrap items-center justify-between gap-2">
                    <span class="font-semibold text-slate-800">
                        {{ $historique->ancien_statut ?? 'Création' }}
                        →
                        {{ $historique->nouveau_statut }}
                    </span>

                    <span class="text-sm text-slate-500">
                        {{ $historique->created_at->format('d/m/Y à H:i') }}
                    </span>
                </div>

                <p class="mt-2 text-sm text-slate-600">
                    {{ $historique->description ?? 'Modification du statut' }}
                </p>

                <p class="mt-1 text-sm text-slate-500">
                    Modifié par :
                    {{ $historique->user?->name ?? 'Utilisateur inconnu' }}
                </p>

            </div>
        @empty
            <p class="py-6 text-center text-slate-500">
                Aucun historique disponible pour cette intervention.
            </p>
        @endforelse

    </div>
</div>
@endsection
