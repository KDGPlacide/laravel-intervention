<?php

namespace App\Http\Controllers;

use App\Models\Intervention;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();

        // Déterminer les interventions visibles selon le rôle
        $query = Intervention::query();

        if ($user->hasRole('Administrateur')) {
            // L'administrateur voit toutes les interventions
            $usersCount = User::count();

        } elseif ($user->hasRole('Technicien')) {
            // Le technicien voit uniquement les interventions qui lui sont affectées
            $query->where('technicien_id', $user->id);
            $usersCount = null;

        } else {
            // L'utilisateur voit uniquement ses propres interventions
            $query->where('user_id', $user->id);
            $usersCount = null;
        }

        // Calculer les statistiques
        $stats = [
            'total' => (clone $query)->count(),

            'en_attente' => (clone $query)
                ->where('statut', 'en_attente')
                ->count(),

            'en_cours' => (clone $query)
                ->where('statut', 'en_cours')
                ->count(),

            'terminee' => (clone $query)
                ->where('statut', 'terminee')
                ->count(),

            'annulee' => (clone $query)
                ->where('statut', 'annulee')
                ->count(),
        ];

        // Récupérer les cinq interventions les plus récentes
        $interventions = (clone $query)
            ->with(['user', 'technicien'])
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard.index', compact(
            'stats',
            'interventions',
            'usersCount'
        ));
    }
}
