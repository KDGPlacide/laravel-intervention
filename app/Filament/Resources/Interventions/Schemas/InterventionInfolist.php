<?php

namespace App\Filament\Resources\Interventions\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class InterventionInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('reference')
                    ->label('Référence'),

                TextEntry::make('titre')
                    ->label('Titre'),

                TextEntry::make('description')
                    ->label('Description')
                    ->placeholder('-')
                    ->columnSpanFull(),

                TextEntry::make('priorite')
                    ->label('Priorité'),

                TextEntry::make('statut')
                    ->label('Statut'),

                TextEntry::make('date_intervention')
                    ->label('Date prévue')
                    ->date('d/m/Y')
                    ->placeholder('-'),

                TextEntry::make('date_limite')
                    ->label('Date limite de réalisation')
                    ->date('d/m/Y')
                    ->placeholder('Non définie')
                    ->badge()
                    ->color(function ($record): string {
                        if (
                            $record->date_limite !== null
                            && $record->date_limite->isPast()
                            && ! in_array($record->statut, ['terminee', 'annulee'])
                        ) {
                            return 'danger';
                        }

                        return 'success';
                    }),

                TextEntry::make('technicien.name')
                    ->label('Technicien responsable')
                    ->placeholder('Non affecté'),

                TextEntry::make('technicien.email')
                    ->label('Adresse e-mail du technicien')
                    ->placeholder('-'),

                TextEntry::make('created_at')
                    ->label('Créée le')
                    ->dateTime('d/m/Y H:i')
                    ->placeholder('-'),

                TextEntry::make('updated_at')
                    ->label('Dernière modification')
                    ->dateTime('d/m/Y H:i')
                    ->placeholder('-'),
            ]);
    }
}

