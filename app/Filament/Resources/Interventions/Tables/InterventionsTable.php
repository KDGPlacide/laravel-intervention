<?php

namespace App\Filament\Resources\Interventions\Tables;

use App\Models\Intervention;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class InterventionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('reference')
                    ->label('Référence')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('titre')
                    ->label('Titre')
                    ->searchable()
                    ->sortable()
                    ->limit(40),

                TextColumn::make('technicien.name')
                    ->label('Technicien responsable')
                    ->searchable()
                    ->sortable()
                    ->placeholder('Non affecté'),

                TextColumn::make('priorite')
                    ->label('Priorité')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'basse' => 'gray',
                        'normale' => 'info',
                        'haute' => 'warning',
                        'urgente' => 'danger',
                        default => 'gray',
                    }),

                TextColumn::make('statut')
                    ->label('Statut')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'en_attente' => 'warning',
                        'en_cours' => 'info',
                        'terminee' => 'success',
                        'annulee' => 'danger',
                        default => 'gray',
                    }),

                TextColumn::make('date_intervention')
                    ->label('Date intervention')
                    ->date('d/m/Y')
                    ->sortable()
                    ->placeholder('Non définie'),

                TextColumn::make('date_limite')
                    ->label('Date limite')
                    ->date('d/m/Y')
                    ->sortable()
                    ->placeholder('Non définie')
                    ->badge()
                    ->color(function (Intervention $record): string {
                        if (
                            $record->date_limite !== null
                            && $record->date_limite->lt(today())
                            && ! in_array($record->statut, ['terminee', 'annulee'])
                        ) {
                            return 'danger';
                        }

                        return 'success';
                    }),

                TextColumn::make('created_at')
                    ->label('Créée le')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('updated_at')
                    ->label('Modifiée le')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])

            ->filters([
                SelectFilter::make('priorite')
                    ->label('Filtrer par priorité')
                    ->options([
                        'basse' => 'Basse',
                        'normale' => 'Normale',
                        'haute' => 'Haute',
                        'urgente' => 'Urgente',
                    ]),

                SelectFilter::make('statut')
                    ->label('Filtrer par statut')
                    ->options([
                        'en_attente' => 'En attente',
                        'en_cours' => 'En cours',
                        'terminee' => 'Terminée',
                        'annulee' => 'Annulée',
                    ]),

                Filter::make('en_retard')
                    ->label('Interventions en retard')
                    ->query(function (Builder $query): Builder {
                        return $query
                            ->whereNotNull('date_limite')
                            ->whereDate('date_limite', '<', today())
                            ->whereNotIn('statut', ['terminee', 'annulee']);
                    }),
            ])

            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])

            ->defaultSort('created_at', 'desc');
    }
}

