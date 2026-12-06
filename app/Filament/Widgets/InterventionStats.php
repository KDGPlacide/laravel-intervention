<?php

namespace App\Filament\Widgets;

use App\Filament\Widgets\Concerns\HasScopedInterventions;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class InterventionStats extends StatsOverviewWidget
{
    use HasScopedInterventions;

    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $stats = $this->getInterventionsQuery()
            ->selectRaw('COUNT(*) as total')
            ->selectRaw("SUM(CASE WHEN statut = 'en_attente' THEN 1 ELSE 0 END) as en_attente")
            ->selectRaw("SUM(CASE WHEN statut = 'en_cours' THEN 1 ELSE 0 END) as en_cours")
            ->selectRaw("SUM(CASE WHEN statut = 'terminee' THEN 1 ELSE 0 END) as terminees")
            ->selectRaw("SUM(CASE WHEN priorite = 'urgente' THEN 1 ELSE 0 END) as urgentes")
            ->selectRaw("SUM(CASE WHEN date_limite < ? AND statut NOT IN ('terminee', 'annulee') THEN 1 ELSE 0 END) as en_retard", [today()])
            ->first();

        $total = (int) $stats->total;
        $terminees = (int) $stats->terminees;
        $enRetard = (int) $stats->en_retard;

        $tauxResolution = $total > 0
            ? round(($terminees / $total) * 100, 1)
            : 0;

        return [
            Stat::make('Total des interventions', $total)
                ->description('Toutes les interventions enregistrées')
                ->color('primary'),

            Stat::make('En attente', (int) $stats->en_attente)
                ->description('Interventions à prendre en charge')
                ->color('gray'),

            Stat::make('En cours', (int) $stats->en_cours)
                ->description('Interventions en traitement')
                ->color('info'),

            Stat::make('Terminées', $terminees)
                ->description('Interventions achevées')
                ->color('success'),

            Stat::make('Taux de résolution', $tauxResolution . '%')
                ->description('Part des interventions terminées')
                ->color('success'),

            Stat::make('Interventions urgentes', (int) $stats->urgentes)
                ->description('Interventions de priorité urgente')
                ->color('danger'),

            Stat::make('Interventions en retard', $enRetard)
                ->description('Dates limites dépassées')
                ->color($enRetard > 0 ? 'danger' : 'success'),
        ];
    }
}

