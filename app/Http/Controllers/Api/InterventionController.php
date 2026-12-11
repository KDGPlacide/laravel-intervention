<?php

namespace App\Http\Controllers\Api;

use App\Models\InterventionHistorique;
use App\Notifications\InterventionNotification;
use App\Http\Controllers\Controller;
use App\Models\Intervention;
use Illuminate\Http\Request;

class InterventionController extends Controller
{
    /**
     * Liste des interventions accessibles à l'utilisateur.
     */
    public function index()
    {
        $this->authorize('viewAny', Intervention::class);

        $user = auth()->user();

        if ($user->hasRole('Administrateur')) {
            $query = Intervention::query();
        } elseif ($user->hasRole('Technicien')) {
            $query = $user->interventionsAssignees();
        } else {
            $query = $user->interventions();
        }

        $interventions = $query
            ->with([
                'user:id,name',
                'technicien:id,name',
            ])
            ->latest()
            ->paginate(10);

        return response()->json([
            'message' => 'Liste des interventions récupérée avec succès.',
            'data' => $interventions,
        ], 200);
    }

    /**
     * Afficher une intervention précise.
     */
    public function show(string $id)
    {
        $intervention = Intervention::with([
            'user:id,name',
            'technicien:id,name',
        ])->findOrFail($id);

        $this->authorize('view', $intervention);

        return response()->json([
            'message' => 'Intervention récupérée avec succès.',
            'data' => $intervention,
        ], 200);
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

    $intervention->load([
        'user:id,name',
        'technicien:id,name',
    ]);

    return response()->json([
        'message' => 'Intervention créée avec succès.',
        'data' => $intervention,
    ], 201);
}

    public function update(Request $request, string $id)
{
    $intervention = Intervention::findOrFail($id);

    $this->authorize('update', $intervention);

    $validated = $request->validate([
        'reference' => 'sometimes|required|string|max:255|unique:interventions,reference,' . $intervention->id,
        'titre' => 'sometimes|required|string|max:255',
        'description' => 'sometimes|nullable|string',
        'priorite' => 'sometimes|required|in:basse,normale,haute,urgente',
        'statut' => 'sometimes|required|in:en_attente,en_cours,terminee,annulee',
        'date_intervention' => 'sometimes|nullable|date',
        'date_limite' => 'sometimes|nullable|date|after_or_equal:date_intervention',
    ]);

    $ancienStatut = $intervention->statut;

    $intervention->update($validated);

    if ($ancienStatut !== $intervention->statut) {
        InterventionHistorique::create([
            'intervention_id' => $intervention->id,
            'user_id' => $request->user()->id,
            'ancien_statut' => $ancienStatut,
            'nouveau_statut' => $intervention->statut,
            'description' => 'Changement de statut de l’intervention',
        ]);

        if ($intervention->user) {
            $intervention->user->notify(new InterventionNotification(
                'Le statut de votre intervention a été modifié : ' . $intervention->statut,
                $intervention->id,
                $intervention->reference,
                'changement_statut'
            ));
        }
    }

    $intervention->load([
        'user:id,name',
        'technicien:id,name',
    ]);

    return response()->json([
        'message' => 'Intervention modifiée avec succès.',
        'data' => $intervention,
    ], 200);
}

    public function destroy(string $id)
{
    $intervention = Intervention::findOrFail($id);

    $this->authorize('delete', $intervention);

    $intervention->delete();

    return response()->json([
        'message' => 'Intervention supprimée avec succès.',
    ], 200);
}
}
