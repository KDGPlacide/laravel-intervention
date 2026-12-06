<?php

namespace App\Filament\Resources\Interventions\Schemas;

use App\Models\User;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class InterventionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                TextInput::make('reference')
                    ->label('Référence')
                    ->required()
                    ->maxLength(255),

                TextInput::make('titre')
                    ->label('Titre de l’intervention')
                    ->required()
                    ->maxLength(255),

                Textarea::make('description')
                    ->label('Description')
                    ->rows(4)
                    ->columnSpanFull(),

                Select::make('priorite')
                    ->label('Niveau de priorité')
                    ->options([
                        'basse' => 'Basse',
                        'normale' => 'Normale',
                        'haute' => 'Haute',
                        'urgente' => 'Urgente',
                    ])
                    ->default('normale')
                    ->required()
                    ->native(false),

                Select::make('statut')
                    ->label('État de l’intervention')
                    ->options([
                        'en_attente' => 'En attente',
                        'en_cours' => 'En cours',
                        'terminee' => 'Terminée',
                        'annulee' => 'Annulée',
                    ])
                    ->default('en_attente')
                    ->required()
                    ->native(false),

                DatePicker::make('date_intervention')
                    ->label('Date de l’intervention')
                    ->native(false),

                DatePicker::make('date_limite')
                    ->label('Date limite de réalisation')
                    ->native(false)
                    ->placeholder('Choisir une échéance'),

                Select::make('technicien_id')
                    ->label('Technicien responsable')
                    ->options(
                        User::role('Technicien')
                            ->where('is_active', true)
                            ->pluck('name', 'id')
                    )
                    ->searchable()
                    ->preload()
                    ->native(false)
                    ->placeholder('Sélectionner un technicien')
                    ->visible(fn () => auth()->user()?->hasRole('Administrateur'))
                    ->dehydrated(fn () => auth()->user()?->hasRole('Administrateur')),
            ]);
    }
}

