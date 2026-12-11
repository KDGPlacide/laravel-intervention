<?php

namespace Tests\Feature\Api;

use App\Models\Intervention;
use App\Models\User;
use App\Models\InterventionHistorique;
use App\Notifications\InterventionNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Laravel\Sanctum\Sanctum;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class InterventionApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        foreach ([
            'voir interventions',
            'creer interventions',
            'modifier interventions',
            'supprimer interventions',
        ] as $permission) {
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
            $role->givePermissionTo([
                'voir interventions',
                'creer interventions',
                'modifier interventions',
                'supprimer interventions',
            ]);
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

    public function test_api_refuse_un_acces_sans_authentification(): void
    {
        $this->getJson('/api/interventions')
            ->assertUnauthorized();
    }

    public function test_utilisateur_ne_voit_que_ses_interventions(): void
    {
        $user = $this->createUserWithRole('Utilisateur');
        $autreUser = User::factory()->create();

        $user->interventions()->create([
            'reference' => 'API-USER-001',
            'titre' => 'Mon intervention',
            'priorite' => 'normale',
            'statut' => 'en_attente',
        ]);

        $autreUser->interventions()->create([
            'reference' => 'API-USER-002',
            'titre' => 'Intervention étrangère',
            'priorite' => 'normale',
            'statut' => 'en_attente',
        ]);

        Sanctum::actingAs($user);

        $this->getJson('/api/interventions')
            ->assertOk()
            ->assertJsonPath('data.total', 1)
            ->assertJsonFragment([
                'reference' => 'API-USER-001',
            ])
            ->assertJsonMissing([
                'reference' => 'API-USER-002',
            ]);
    }

    public function test_utilisateur_ne_peut_pas_creer_une_intervention_via_api(): void
    {
        $user = $this->createUserWithRole('Utilisateur');

        Sanctum::actingAs($user);

        $this->postJson('/api/interventions', [
            'reference' => 'API-FORBIDDEN-001',
            'titre' => 'Création interdite',
            'priorite' => 'normale',
        ])->assertForbidden();

        $this->assertDatabaseMissing('interventions', [
            'reference' => 'API-FORBIDDEN-001',
        ]);
    }

    public function test_technicien_peut_creer_une_intervention_via_api(): void
    {
        Notification::fake();

        $user = $this->createUserWithRole('Technicien');

        Sanctum::actingAs($user);

        $this->postJson('/api/interventions', [
            'reference' => 'API-TECH-001',
            'titre' => 'Création par API',
            'description' => 'Test automatisé',
            'priorite' => 'haute',
        ])
            ->assertCreated()
            ->assertJsonPath('data.reference', 'API-TECH-001');

        $this->assertDatabaseHas('interventions', [
            'reference' => 'API-TECH-001',
            'user_id' => $user->id,
        ]);

        Notification::assertSentTo(
            $user,
            InterventionNotification::class
        );
    }

    public function test_technicien_peut_modifier_le_statut_via_api(): void
    {
        Notification::fake();

        $user = $this->createUserWithRole('Technicien');

        $intervention = $user->interventions()->create([
            'reference' => 'API-TECH-002',
            'titre' => 'Intervention à modifier',
            'priorite' => 'normale',
            'statut' => 'en_attente',
        ]);

        Sanctum::actingAs($user);

        $this->patchJson('/api/interventions/' . $intervention->id, [
            'statut' => 'en_cours',
        ])
            ->assertOk()
            ->assertJsonPath('data.statut', 'en_cours');

        $this->assertDatabaseHas('intervention_historiques', [
            'intervention_id' => $intervention->id,
            'ancien_statut' => 'en_attente',
            'nouveau_statut' => 'en_cours',
        ]);

        Notification::assertSentTo(
            $user,
            InterventionNotification::class
        );
    }

    public function test_technicien_ne_peut_pas_supprimer_via_api(): void
    {
        $user = $this->createUserWithRole('Technicien');

        $intervention = Intervention::create([
            'reference' => 'API-TECH-003',
            'titre' => 'Intervention protégée',
            'priorite' => 'normale',
            'statut' => 'en_attente',
            'user_id' => User::factory()->create()->id,
        ]);

        Sanctum::actingAs($user);

        $this->deleteJson('/api/interventions/' . $intervention->id)
            ->assertForbidden();

        $this->assertDatabaseHas('interventions', [
            'id' => $intervention->id,
        ]);
    }
}
