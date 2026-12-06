<?php

namespace Tests\Unit;

use App\Models\Intervention;
use App\Models\User;
use App\Policies\InterventionPolicy;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class InterventionPolicyTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        app()[\Spatie\Permission\PermissionRegistrar::class]
            ->forgetCachedPermissions();

        foreach (
            [
                'voir interventions',
                'creer interventions',
                'modifier interventions',
                'supprimer interventions',
            ] as $permission
        ) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web',
            ]);
        }
    }

    private function createUserWithRole(string $roleName): User
    {
        $role = Role::firstOrCreate([
            'name' => $roleName,
            'guard_name' => 'web',
        ]);

        if ($roleName === 'Administrateur') {
            $role->givePermissionTo(Permission::all());
        }

        if ($roleName === 'Technicien') {
            $role->givePermissionTo([
                'voir interventions',
                'creer interventions',
                'modifier interventions',
            ]);
        }

        if ($roleName === 'Utilisateur') {
            $role->givePermissionTo('voir interventions');
        }

        $user = User::factory()->create();

        $user->assignRole($role);

        return $user;
    }

    public function test_administrateur_peut_effectuer_toutes_les_actions(): void
    {
        $user = $this->createUserWithRole('Administrateur');
        $policy = new InterventionPolicy();
        $intervention = new Intervention(['user_id' => $user->id]);

        $this->assertTrue($policy->viewAny($user));
        $this->assertTrue($policy->view($user, $intervention));
        $this->assertTrue($policy->create($user));
        $this->assertTrue($policy->update($user, $intervention));
        $this->assertTrue($policy->delete($user, $intervention));
        $this->assertTrue($policy->deleteAny($user));
    }

    public function test_technicien_ne_peut_pas_supprimer(): void
    {
        $user = $this->createUserWithRole('Technicien');
        $policy = new InterventionPolicy();
        $intervention = new Intervention(['user_id' => $user->id]);

        $this->assertTrue($policy->viewAny($user));
        $this->assertTrue($policy->create($user));
        $this->assertTrue($policy->update($user, $intervention));
        $this->assertFalse($policy->delete($user, $intervention));
        $this->assertFalse($policy->deleteAny($user));
    }

    public function test_utilisateur_peut_consulter_uniquement(): void
    {
        $user = $this->createUserWithRole('Utilisateur');
        $policy = new InterventionPolicy();
        $intervention = new Intervention(['user_id' => $user->id]);

        $this->assertTrue($policy->viewAny($user));
        $this->assertTrue($policy->view($user, $intervention));
        $this->assertFalse($policy->create($user));
        $this->assertFalse($policy->update($user, $intervention));
        $this->assertFalse($policy->delete($user, $intervention));
    }
}
