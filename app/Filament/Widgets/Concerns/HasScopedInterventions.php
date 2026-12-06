<?php

namespace App\Filament\Widgets\Concerns;

use App\Models\Intervention;
use Illuminate\Database\Eloquent\Builder;

trait HasScopedInterventions
{
    protected function getInterventionsQuery(): Builder
    {
        $user = auth()->user();

        $query = Intervention::query();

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
}

