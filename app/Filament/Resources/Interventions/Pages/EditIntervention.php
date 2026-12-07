<?php

namespace App\Filament\Resources\Interventions\Pages;

use App\Filament\Resources\Interventions\InterventionResource;
use App\Models\InterventionHistorique;
use App\Notifications\InterventionNotification;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditIntervention extends EditRecord
{
    protected static string $resource = InterventionResource::class;

    protected ?int $ancienTechnicienId = null;

    protected ?string $ancienStatut = null;

    protected function beforeSave(): void
    {
        $this->ancienTechnicienId = $this->record->technicien_id;

        $this->ancienStatut = $this->record->statut;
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
        // Vérifier le changement de technicien.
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

        // Vérifier le changement de statut.
        if ($this->ancienStatut !== $this->record->statut) {

            // Enregistrer le changement dans l'historique.
            InterventionHistorique::create([
                'intervention_id' => $this->record->id,
                'user_id' => auth()->id(),
                'ancien_statut' => $this->ancienStatut,
                'nouveau_statut' => $this->record->statut,
                'description' => 'Changement de statut depuis Filament.',
            ]);

            // Notifier le créateur de l'intervention.
            $createur = $this->record->user;

            if ($createur) {
                $createur->notify(
                    new InterventionNotification(
                        message: 'Le statut de votre intervention a été modifié : '
                            . $this->record->statut,
                        interventionId: $this->record->id,
                        reference: $this->record->reference,
                        action: 'changement_statut'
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

