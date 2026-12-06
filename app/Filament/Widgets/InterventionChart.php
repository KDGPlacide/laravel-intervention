<?php

namespace App\Filament\Widgets;

use App\Filament\Widgets\Concerns\HasScopedInterventions;
use App\Models\Intervention;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class InterventionChart extends ChartWidget
{
    use HasScopedInterventions;
    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 1;

    protected ?string $heading = 'Répartition des interventions par statut';

    protected function getData(): array
    {
        $stats = $this->getInterventionsQuery()
            ->select('statut')
            ->selectRaw('COUNT(*) as total')
            ->groupBy('statut')
            ->pluck('total', 'statut');

        return [
            'datasets' => [
                [
                    'label' => 'Nombre d’interventions',
                    'data' => [
                        (int) ($stats['en_attente'] ?? 0),
                        (int) ($stats['en_cours'] ?? 0),
                        (int) ($stats['terminee'] ?? 0),
                        (int) ($stats['annulee'] ?? 0),
                    ],
                    'backgroundColor' => [
                        '#9CA3AF',
                        '#3B82F6',
                        '#22C55E',
                        '#EF4444',
                    ],
                ],
            ],

            'labels' => [
                'En attente',
                'En cours',
                'Terminées',
                'Annulées',
            ],
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
