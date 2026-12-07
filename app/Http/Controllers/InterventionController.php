<?php

namespace App\Http\Controllers;

use App\Models\InterventionHistorique;
use App\Models\Intervention;
use Illuminate\Http\Request;
use App\Notifications\InterventionNotification;

class InterventionController extends Controller
{
    public function index()
    {
        $this->authorize('viewAny', Intervention::class);

        $user = auth()->user();

        if ($user->hasRole('Administrateur')) {
            $interventions = Intervention::latest()->get();
        } elseif ($user->hasRole('Technicien')) {
            $interventions = $user->interventionsAssignees()->latest()->get();
        } else {
            $interventions = $user->interventions()->latest()->get();
        }

        return view('interventions.index', compact('interventions'));
    }

    public function create()
    {
        $this->authorize('create', Intervention::class);

        return view('interventions.create');
    }


    public function store(Request $request)
    {
        $this->authorize('create', Intervention::class);

        $validated = $request->validate([
            'reference' => 'required|string|max:255|unique:interventions,reference',
            'titre' => 'required|string|max:255',
            'description' => 'nullable|string',
            'priorite' => 'required|in:basse,normale,haute,urgente',
            'date_intervention' => 'nullable|date',
            'date_limite' => 'nullable|date|after_or_equal:date_intervention',
        ]);

        $user = $request->user();

        $intervention = $user->interventions()->create($validated);

        $user->notify(new InterventionNotification(
            'Votre intervention a été créée avec succès.',
            $intervention->id,
            $intervention->reference,
            'creation'
        ));

        return redirect()
            ->route('interventions.index')
            ->with('success', 'Intervention créée avec succès.');
    }


    public function edit(Intervention $intervention)
    {
        $this->authorize('update', $intervention);

        return view('interventions.edit', compact('intervention'));
    }

    public function update(Request $request, Intervention $intervention)
    {
        $this->authorize('update', $intervention);

        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'nullable|string',
            'priorite' => 'required|in:basse,normale,haute,urgente',
            'statut' => 'required|in:en_attente,en_cours,terminee,annulee',
            'date_intervention' => 'nullable|date',
            'date_limite' => 'nullable|date|after_or_equal:date_intervention',
        ]);

        $ancienStatut = $intervention->statut;

        $intervention->update($validated);

        // Enregistrer le changement dans l'historique
        if ($ancienStatut !== $intervention->statut) {
            InterventionHistorique::create([
                'intervention_id' => $intervention->id,
                'user_id' => auth()->id(),
                'ancien_statut' => $ancienStatut,
                'nouveau_statut' => $intervention->statut,
                'description' => 'Changement de statut de l’intervention',
            ]);
        }

        if ($ancienStatut !== $intervention->statut && $intervention->user) {
            $intervention->user->notify(new InterventionNotification(
                'Le statut de votre intervention a été modifié : ' . $intervention->statut,
                $intervention->id,
                $intervention->reference,
                'changement_statut'
            ));
        }

        return redirect()
            ->route('interventions.index')
            ->with('success', 'Intervention modifiée avec succès.');
    }

    public function historique(Intervention $intervention)
    {
        $this->authorize('view', $intervention);

        $historiques = $intervention->historiques()
            ->with('user')
            ->latest()
            ->get();

        return view('interventions.historique', compact(
            'intervention',
            'historiques'
        ));
    }


    public function destroy(Intervention $intervention)
    {
        $this->authorize('delete', $intervention);

        $intervention->delete();

        return redirect()
            ->route('interventions.index')
            ->with('success', 'Intervention supprimée avec succès.');
    }
}
