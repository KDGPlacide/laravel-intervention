
<?php

use App\Models\Intervention;
use App\Models\InterventionHistorique;
use App\Notifications\InterventionNotification;
use Illuminate\Support\Facades\Gate;
use Livewire\Component;

new class extends Component {
    public string $search = '';

    public string $priorite = '';

    public string $statut = '';

    // Supprimer une intervention
    public function deleteIntervention(int $id): void
    {
        $intervention = Intervention::findOrFail($id);

        Gate::authorize('delete', $intervention);

        $intervention->delete();

        session()->flash('success', 'Intervention supprimée avec succès.');
    }

    // Modifier le statut d'une intervention
    public function updateStatus(int $id, string $status): void
    {
        if (!in_array($status, ['en_attente', 'en_cours', 'terminee', 'annulee'])) {
            return;
        }

        $intervention = Intervention::findOrFail($id);

        Gate::authorize('update', $intervention);

        $ancienStatut = $intervention->statut;

        if ($ancienStatut === $status) {
            return;
        }

        $intervention->update([
            'statut' => $status,
        ]);

        // Enregistrer le changement dans l'historique
        InterventionHistorique::create([
            'intervention_id' => $intervention->id,
            'user_id' => auth()->id(),
            'ancien_statut' => $ancienStatut,
            'nouveau_statut' => $status,
            'description' => 'Changement de statut de l’intervention',
        ]);

        // Notifier le propriétaire de l'intervention
        if ($intervention->user) {
            $intervention->user->notify(
                new InterventionNotification(
                    'Le statut de votre intervention a été modifié.',
                    $intervention->id,
                    $intervention->reference,
                    'changement_statut'
                )
            );
        }

        session()->flash('success', 'Statut de l’intervention mis à jour.');
    }

    // Récupérer uniquement les interventions autorisées
    public function with(): array
    {
        $query = Intervention::query();

        if (!auth()->user()->hasRole('Administrateur')) {
            $query->where('user_id', auth()->id());
        }

        $interventions = (clone $query)
            ->when($this->search, function ($query) {
                $query->where(function ($query) {
                    $query->where('reference', 'like', '%' . $this->search . '%')
                        ->orWhere('titre', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->priorite, function ($query) {
                $query->where('priorite', $this->priorite);
            })
            ->when($this->statut, function ($query) {
                $query->where('statut', $this->statut);
            })
            ->latest()
            ->get();

        return [
            'interventions' => $interventions,

            'totalInterventions' => (clone $query)->count(),

            'pendingInterventions' => (clone $query)
                ->where('statut', 'en_attente')->count(),

            'inProgressInterventions' => (clone $query)
                ->where('statut', 'en_cours')->count(),

            'completedInterventions' => (clone $query)
                ->where('statut', 'terminee')->count(),
        ];
    }
};
?>


<div wire:poll.15s class="space-y-5">
    @if (session()->has('success'))
        <div class="rounded-lg border border-green-200 bg-green-50 px-5 py-4 text-green-800">
            {{ session('success') }}
        </div>
    @endif

    <!-- Statistiques dynamiques -->
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">

        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <p class="text-sm font-medium text-slate-500">Total des interventions</p>
            <p class="mt-3 text-3xl font-bold text-slate-900">
                {{ $totalInterventions }}
            </p>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <p class="text-sm font-medium text-slate-500">En attente</p>
            <p class="mt-3 text-3xl font-bold text-amber-600">
                {{ $pendingInterventions }}
            </p>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <p class="text-sm font-medium text-slate-500">En cours</p>
            <p class="mt-3 text-3xl font-bold text-blue-600">
                {{ $inProgressInterventions }}
            </p>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <p class="text-sm font-medium text-slate-500">Terminées</p>
            <p class="mt-3 text-3xl font-bold text-green-600">
                {{ $completedInterventions }}
            </p>
        </div>

    </div>

    <!-- Barre de recherche -->
    <div class="rounded-xl bg-white p-5 shadow-sm">
        <label for="search" class="mb-2 block text-sm font-semibold text-gray-700">
            Rechercher une intervention
        </label>

        <input id="search" type="search" wire:model.live.debounce.300ms="search"
            placeholder="Rechercher par référence ou par titre..."
            class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200">

        <p class="mt-2 text-xs text-gray-500">
            La recherche s'effectue automatiquement pendant la saisie.
        </p>
    </div>

    <!-- Filtres -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

        <div>
            <label class="mb-2 block text-sm font-semibold text-gray-700">
                Filtrer par priorité
            </label>

            <select wire:model.live="priorite"
                class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200">
                <option value="">Toutes les priorités</option>
                <option value="basse">Basse</option>
                <option value="normale">Normale</option>
                <option value="haute">Haute</option>
                <option value="urgente">Urgente</option>
            </select>
        </div>

        <div>
            <label class="mb-2 block text-sm font-semibold text-gray-700">
                Filtrer par statut
            </label>

            <select wire:model.live="statut"
                class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200">
                <option value="">Tous les statuts</option>
                <option value="en_attente">En attente</option>
                <option value="en_cours">En cours</option>
                <option value="terminee">Terminée</option>
                <option value="annulee">Annulée</option>
            </select>
        </div>

    </div>

    <!-- Tableau -->
    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

        <div class="border-b border-gray-200 px-6 py-4">
            <h2 class="text-lg font-semibold text-gray-800">
                Liste des interventions
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                {{ $interventions->count() }} intervention(s) trouvée(s)
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full whitespace-nowrap text-left text-sm">

                <thead class="bg-gray-50 text-xs uppercase tracking-wider text-gray-500">
                    <tr>
                        <th class="px-6 py-4">Référence</th>
                        <th class="px-6 py-4">Titre</th>
                        <th class="px-6 py-4">Priorité</th>
                        <th class="px-6 py-4">Statut</th>
                        <th class="px-6 py-4">Date</th>
                        <th class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse ($interventions as $intervention)
                        <tr wire:key="intervention-{{ $intervention->id }}" class="transition hover:bg-gray-50">

                            <td class="px-6 py-4 font-semibold text-indigo-600">
                                {{ $intervention->reference }}
                            </td>

                            <td class="px-6 py-4 font-medium text-gray-800">
                                {{ $intervention->titre }}
                            </td>

                            <td class="px-6 py-4">
                                <span @class([
                                    'rounded-full px-3 py-1 text-xs font-semibold',
                                    'bg-green-100 text-green-700' => $intervention->priorite === 'basse',
                                    'bg-blue-100 text-blue-700' => $intervention->priorite === 'normale',
                                    'bg-orange-100 text-orange-700' => $intervention->priorite === 'haute',
                                    'bg-red-100 text-red-700' => $intervention->priorite === 'urgente',
                                ])>
                                    {{ ucfirst($intervention->priorite) }}
                                </span>
                            </td>

                            <!-- Modification directe du statut -->
                            <td class="px-6 py-4">
                                <select wire:change="updateStatus({{ $intervention->id }}, $event.target.value)"
                                    wire:loading.attr="disabled"
                                    class="rounded-lg border border-gray-300 px-3 py-2 text-sm font-medium focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200">
                                    <option value="en_attente" @selected($intervention->statut === 'en_attente')>
                                        En attente
                                    </option>

                                    <option value="en_cours" @selected($intervention->statut === 'en_cours')>
                                        En cours
                                    </option>

                                    <option value="terminee" @selected($intervention->statut === 'terminee')>
                                        Terminée
                                    </option>

                                    <option value="annulee" @selected($intervention->statut === 'annulee')>
                                        Annulée
                                    </option>
                                </select>
                            </td>

                            <td class="px-6 py-4 text-gray-600">
                                {{ $intervention->date_intervention ? $intervention->date_intervention->format('d/m/Y') : 'Non définie' }}
                            </td>

                            <td class="px-6 py-4 text-right">
                                <div class="flex justify-end gap-3">
                                   <a href="{{ route('interventions.historique', $intervention) }}"
    class="font-medium text-blue-600 hover:text-blue-800">
    Historique
</a> 

                                    <a href="{{ route('interventions.edit', $intervention) }}"
                                        class="font-medium text-indigo-600 hover:text-indigo-800">
                                        Modifier
                                    </a>

                                    <button type="button" wire:click="deleteIntervention({{ $intervention->id }})"
                                        wire:confirm="Voulez-vous vraiment supprimer cette intervention ?"
                                        wire:loading.attr="disabled"
                                        class="font-medium text-red-600 hover:text-red-800 disabled:opacity-50">
                                        Supprimer
                                    </button>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                                Aucune intervention trouvée.
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>
    </div>
</div>
