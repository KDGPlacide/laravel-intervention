<?php

namespace App\Filament\Resources\Interventions\Pages;

use App\Filament\Resources\Interventions\InterventionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Builder;

class ListInterventions extends ListRecords
{
    protected static string $resource = InterventionResource::class;

    protected function getTableQuery(): ?Builder
    {
        $query = parent::getTableQuery();
        $user = auth()->user();

        if ($query !== null && $user !== null && ! $user->hasRole('Administrateur')) {
            $query->where('user_id', $user->id);
        }

        return $query;
    }

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Nouvelle intervention')
                ->icon('heroicon-o-plus')
                ->color('primary'),
        ];
    }

    public function getTitle(): string
    {
        return 'Gestion des interventions';
    }

    public function getSubheading(): ?string
    {
        return 'Consultez, recherchez et gérez vos interventions.';
    }
}
