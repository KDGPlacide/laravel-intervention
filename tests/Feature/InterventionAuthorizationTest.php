<?php

namespace Tests\Feature;

use App\Models\Intervention;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class InterventionAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        app(PermissionRegistrar::class)->forgetCachedPermissions();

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

    public function test_technicien_peut_consulter_les_interventions(): void
    {
        $user = $this->createUserWithRole('Technicien');

        $response = $this->actingAs($user)
            ->get('/interventions');

        $response->assertOk();
    }

    public function test_utilisateur_ne_peut_pas_creer_une_intervention(): void
    {
        $user = $this->createUserWithRole('Utilisateur');

        $response = $this->actingAs($user)
            ->post('/interventions', [
                'reference' => 'TEST-001',
                'titre' => 'Intervention de test',
                'description' => 'Test des autorisations',
                'priorite' => 'normale',
                'date_intervention' => '2026-12-04',
            ]);

        $response->assertForbidden();

        $this->assertDatabaseMissing('interventions', [
            'reference' => 'TEST-001',
        ]);
    }

    public function test_technicien_ne_peut_pas_supprimer_une_intervention(): void
    {
        $user = $this->createUserWithRole('Technicien');

        $intervention = Intervention::create([
            'reference' => 'TEST-002',
            'titre' => 'Intervention à protéger',
            'description' => 'Test de suppression',
            'priorite' => 'normale',
            'statut' => 'en_attente',
            'date_intervention' => '2026-12-04',
        ]);

        $response = $this->actingAs($user)
            ->delete('/interventions/' . $intervention->id);

        $response->assertForbidden();

        $this->assertDatabaseHas('interventions', [
            'id' => $intervention->id,
        ]);
    }
}
