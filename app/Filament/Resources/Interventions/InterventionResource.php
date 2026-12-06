<?php

namespace App\Filament\Resources\Interventions;

use App\Filament\Resources\Interventions\Pages\CreateIntervention;
use App\Filament\Resources\Interventions\Pages\EditIntervention;
use App\Filament\Resources\Interventions\Pages\ListInterventions;
use App\Filament\Resources\Interventions\Pages\ViewIntervention;
use App\Filament\Resources\Interventions\Schemas\InterventionForm;
use App\Filament\Resources\Interventions\Schemas\InterventionInfolist;
use App\Filament\Resources\Interventions\Tables\InterventionsTable;
use App\Models\Intervention;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;

class InterventionResource extends Resource
{
    protected static ?string $model = Intervention::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedWrenchScrewdriver;

    protected static ?string $navigationLabel = 'Interventions';

    protected static ?string $modelLabel = 'Intervention';

    protected static ?string $pluralModelLabel = 'Interventions';

    protected static string|UnitEnum|null $navigationGroup = 'Gestion opérationnelle';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'titre';

    // Filtrer les interventions selon le rôle.
    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();

        $user = auth()->user();

        if (! $user) {
            return $query->whereRaw('1 = 0');
        }

        if ($user->hasRole('Administrateur')) {
            return $query;
        }

        if ($user->hasRole('Technicien')) {
            return $query->where('technicien_id', $user->id);
        }

        return $query->where('user_id', $user->id);
    }

    // Consulter la liste.
    public static function canViewAny(): bool
    {
        return auth()->user()?->can('voir interventions') ?? false;
    }

    // Consulter une intervention.
    public static function canView(Model $record): bool
    {
        $user = auth()->user();

        return $user !== null
            && $user->can('voir interventions')
            && (
                $user->hasRole('Administrateur')
                || $record->user_id === $user->id
                || $record->technicien_id === $user->id
            );
    }

    // Créer une intervention.
    public static function canCreate(): bool
    {
        return auth()->user()?->can('creer interventions') ?? false;
    }

    // Modifier une intervention.
    public static function canEdit(Model $record): bool
    {
        $user = auth()->user();

        return $user !== null
            && $user->can('modifier interventions')
            && (
                $user->hasRole('Administrateur')
                || $record->user_id === $user->id
                || $record->technicien_id === $user->id
            );
    }

    // Supprimer une intervention.
    public static function canDelete(Model $record): bool
    {
        $user = auth()->user();

        return $user !== null
            && $user->can('supprimer interventions')
            && (
                $user->hasRole('Administrateur')
                || $record->user_id === $user->id
            );
    }

    // Suppression multiple : administrateur uniquement.
    public static function canDeleteAny(): bool
    {
        $user = auth()->user();

        return $user !== null
            && $user->hasRole('Administrateur')
            && $user->can('supprimer interventions');
    }

    public static function form(Schema $schema): Schema
    {
        return InterventionForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return InterventionInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return InterventionsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListInterventions::route('/'),
            'create' => CreateIntervention::route('/create'),
            'view' => ViewIntervention::route('/{record}'),
            'edit' => EditIntervention::route('/{record}/edit'),
        ];
    }
}

