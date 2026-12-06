<?php

namespace App\Filament\Resources\Interventions\Pages;

use App\Filament\Resources\Interventions\InterventionResource;
use App\Notifications\InterventionNotification;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditIntervention extends EditRecord
{
    protected static string $resource = InterventionResource::class;

    protected ?int $ancienTechnicienId = null;

    protected function beforeSave(): void
    {
        $this->ancienTechnicienId = $this->record->technicien_id;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        // Un non-administrateur conserve le technicien déjà affecté.
        if (! auth()->user()->hasRole('Administrateur')) {
            $data['technicien_id'] = $this->ancienTechnicienId;
        }

        return $data;
    }

    protected function afterSave(): void
    {
        $nouveauTechnicienId = $this->record->technicien_id;

        if (
            $nouveauTechnicienId !== null
            && $nouveauTechnicienId !== $this->ancienTechnicienId
        ) {
            $technicien = $this->record->technicien;

            if ($technicien) {
                $technicien->notify(
                    new InterventionNotification(
                        message: 'Une intervention vous a été affectée ou réaffectée.',
                        interventionId: $this->record->id,
                        reference: $this->record->reference,
                        action: 'affectation'
                    )
                );
            }
        }
    }

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
