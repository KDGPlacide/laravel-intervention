<?php

namespace App\Filament\Widgets;

use App\Filament\Widgets\Concerns\HasScopedInterventions;
use App\Models\Intervention;
use Filament\Widgets\ChartWidget;

class InterventionPriorityChart extends ChartWidget
{
    use HasScopedInterventions;
    protected static ?int $sort = 3;

    protected int|string|array $columnSpan = 1;

    protected ?string $heading = 'Répartition des interventions par priorité';

    protected function getData(): array
    {
        $stats = $this->getInterventionsQuery()
            ->select('priorite')
            ->selectRaw('COUNT(*) as total')
            ->groupBy('priorite')
            ->pluck('total', 'priorite');

        return [
            'datasets' => [
                [
                    'label' => 'Nombre d’interventions',
                    'data' => [
                        (int) ($stats['basse'] ?? 0),
                        (int) ($stats['normale'] ?? 0),
                        (int) ($stats['haute'] ?? 0),
                        (int) ($stats['urgente'] ?? 0),
                    ],
                    'backgroundColor' => [
                        '#9CA3AF',
                        '#3B82F6',
                        '#F59E0B',
                        '#EF4444',
                    ],
                ],
            ],

            'labels' => [
                'Basse',
                'Normale',
                'Haute',
                'Urgente',
            ],
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
