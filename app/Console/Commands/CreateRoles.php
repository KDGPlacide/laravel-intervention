<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Spatie\Permission\Models\Role;

class CreateRoles extends Command
{
    protected $signature = 'app:create-roles';

    protected $description = 'Créer les rôles de l’application';

    public function handle(): int
    {
        $roles = [
            'Administrateur',
            'Technicien',
            'Utilisateur',
        ];

        foreach ($roles as $role) {
            Role::firstOrCreate([
                'name' => $role,
                'guard_name' => 'web',
            ]);
        }

        $this->info('Les trois rôles ont été créés ou existent déjà.');

        return self::SUCCESS;
    }
}
