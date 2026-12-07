<?php

namespace Tests\Feature;

use App\Models\Intervention;
use App\Models\InterventionHistorique;
use App\Models\User;
use App\Notifications\InterventionNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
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

        $response = $this->actingAs($user)->get('/interventions');

        $response->assertOk();
    }

    public function test_utilisateur_ne_peut_pas_creer_une_intervention(): void
    {
        $user = $this->createUserWithRole('Utilisateur');

        $response = $this->actingAs($user)->post('/interventions', [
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

    public function test_technicien_peut_creer_une_intervention_et_recevoir_une_notification(): void
    {
        Notification::fake();

        $user = $this->createUserWithRole('Technicien');

        $response = $this->actingAs($user)->post('/interventions', [
            'reference' => 'TEST-003',
            'titre' => 'Nouvelle intervention',
            'description' => 'Test de création',
            'priorite' => 'haute',
            'date_intervention' => '2026-12-07',
        ]);

        $response->assertRedirect(route('interventions.index'));

        $this->assertDatabaseHas('interventions', [
            'reference' => 'TEST-003',
            'titre' => 'Nouvelle intervention',
            'user_id' => $user->id,
        ]);

        Notification::assertSentTo(
            $user,
            InterventionNotification::class
        );
    }

    public function test_changement_de_statut_enregistre_un_historique_et_notifie_le_createur(): void
    {
        Notification::fake();

        $user = $this->createUserWithRole('Technicien');

        $intervention = $user->interventions()->create([
            'reference' => 'TEST-004',
            'titre' => 'Intervention à modifier',
            'description' => 'Test de changement de statut',
            'priorite' => 'normale',
            'statut' => 'en_attente',
            'date_intervention' => '2026-12-07',
        ]);

        $response = $this->actingAs($user)->put(
            '/interventions/' . $intervention->id,
            [
                'titre' => 'Intervention à modifier',
                'description' => 'Test de changement de statut',
                'priorite' => 'normale',
                'statut' => 'en_cours',
                'date_intervention' => '2026-12-07',
            ]
        );

        $response->assertRedirect(route('interventions.index'));

        $this->assertDatabaseHas('interventions', [
            'id' => $intervention->id,
            'statut' => 'en_cours',
        ]);

        $this->assertDatabaseHas('intervention_historiques', [
            'intervention_id' => $intervention->id,
            'user_id' => $user->id,
            'ancien_statut' => 'en_attente',
            'nouveau_statut' => 'en_cours',
        ]);

        Notification::assertSentTo(
            $user,
            InterventionNotification::class
        );
    }

    public function test_creation_refuse_une_priorite_invalide(): void
    {
        $user = $this->createUserWithRole('Technicien');

        $response = $this->actingAs($user)->post('/interventions', [
            'reference' => 'TEST-005',
            'titre' => 'Intervention invalide',
            'description' => 'Test de validation',
            'priorite' => 'exceptionnelle',
            'date_intervention' => '2026-12-07',
        ]);

        $response->assertSessionHasErrors('priorite');

        $this->assertDatabaseMissing('interventions', [
            'reference' => 'TEST-005',
        ]);
    }
}
