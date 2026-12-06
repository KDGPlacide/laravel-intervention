<?php

namespace App\Filament\Resources\Interventions\Pages;

use App\Filament\Resources\Interventions\InterventionResource;
use App\Notifications\InterventionNotification;
use Filament\Resources\Pages\CreateRecord;

class CreateIntervention extends CreateRecord
{
    protected static string $resource = InterventionResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['user_id'] = auth()->id();

        // Seul un administrateur peut affecter un technicien.
        if (! auth()->user()->hasRole('Administrateur')) {
            $data['technicien_id'] = null;
        }

        return $data;
    }

    protected function afterCreate(): void
    {
        $technicien = $this->record->technicien;

        if ($technicien) {
            $technicien->notify(
                new InterventionNotification(
                    message: 'Une nouvelle intervention vous a été affectée.',
                    interventionId: $this->record->id,
                    reference: $this->record->reference,
                    action: 'affectation'
                )
            );
        }
    }
}
