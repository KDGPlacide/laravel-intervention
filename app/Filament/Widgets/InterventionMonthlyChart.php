<?php

namespace App\Filament\Widgets;

use App\Filament\Widgets\Concerns\HasScopedInterventions;
use App\Models\Intervention;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class InterventionMonthlyChart extends ChartWidget
{
    use HasScopedInterventions;
    protected ?string $heading = 'Évolution mensuelle des interventions';

    protected static ?int $sort = 4;

    protected int|string|array $columnSpan = 1;

    protected function getData(): array
    {
        $startDate = now()->startOfMonth()->subMonths(5);

        $monthlyStats = $this->getInterventionsQuery()
            ->selectRaw('YEAR(created_at) as annee')
            ->selectRaw('MONTH(created_at) as mois')
            ->selectRaw('COUNT(*) as total')
            ->where('created_at', '>=', $startDate)
            ->groupByRaw('YEAR(created_at), MONTH(created_at)')
            ->get()
            ->keyBy(fn($item) => $item->annee . '-' . $item->mois);

        $labels = [];
        $data = [];

        for ($i = 5; $i >= 0; $i--) {
            $month = now()->startOfMonth()->subMonths($i);

            $labels[] = $month->translatedFormat('M Y');

            $key = $month->year . '-' . $month->month;

            $data[] = (int) ($monthlyStats[$key]->total ?? 0);
        }

        return [
            'datasets' => [
                [
                    'label' => 'Interventions créées',
                    'data' => $data,
                    'borderColor' => '#3B82F6',
                    'backgroundColor' => 'rgba(59, 130, 246, 0.15)',
                    'fill' => true,
                    'tension' => 0.3,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
