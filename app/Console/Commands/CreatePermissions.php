<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class CreatePermissions extends Command
{
    protected $signature = 'app:create-permissions';

    protected $description = 'Créer et attribuer les permissions';

    public function handle(): int
    {
        $permissions = [
            'voir interventions',
            'creer interventions',
            'modifier interventions',
            'supprimer interventions',
            'gerer utilisateurs',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web',
            ]);
        }

        $admin = Role::findByName('Administrateur');
        $technicien = Role::findByName('Technicien');
        $utilisateur = Role::findByName('Utilisateur');

        $admin->givePermissionTo($permissions);

        $technicien->givePermissionTo([
            'voir interventions',
            'creer interventions',
            'modifier interventions',
        ]);

        $utilisateur->givePermissionTo([
            'voir interventions',
        ]);

        $this->info('Permissions créées et attribuées avec succès.');

        return self::SUCCESS;
    }
}
