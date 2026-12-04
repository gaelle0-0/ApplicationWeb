<?php

namespace Tests\Feature;

use App\Models\Rencontre;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ActiviteTest extends TestCase
{
    use RefreshDatabase;

    /** Données valides d'une activité, qu'on peut modifier au besoin. */
    private function donneesValides(array $changements = []): array
    {
        return array_merge([
            'titre' => 'Rencontre au parc',
            'date' => now()->addWeek()->toDateString(),
            'lieu' => 'Parc de la Rivière',
            'places' => 10,
            'description' => 'Pour chiens sociables',
        ], $changements);
    }

    public function test_une_personne_connectee_peut_creer_une_activite(): void
    {
        // Préparer
        $user = User::factory()->create(['email_verified_at' => now()]);

        // Agir
        $response = $this->actingAs($user)
            ->post(route('activites.store'), $this->donneesValides());

        // Vérifier
        $activite = Rencontre::firstOrFail();
        $response->assertRedirect(route('activites.show', $activite));
        $this->assertDatabaseHas('rencontres', [
            'titre' => 'Rencontre au parc',
            'lieu' => 'Parc de la Rivière',
            'places' => 10,
            'user_id' => $user->id,
        ]);
    }

    public function test_une_activite_sans_lieu_ni_places_est_refusee(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);

        $this->actingAs($user)
            ->post(route('activites.store'), $this->donneesValides(['lieu' => '', 'places' => '']))
            ->assertSessionHasErrors(['lieu', 'places']);

        $this->assertDatabaseCount('rencontres', 0);
    }

    public function test_une_date_passee_est_refusee(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);

        $this->actingAs($user)
            ->post(route('activites.store'), $this->donneesValides([
                'date' => now()->subDay()->toDateString(),
            ]))
            ->assertSessionHasErrors('date');

        $this->assertDatabaseCount('rencontres', 0);
    }

    public function test_zero_place_est_refuse(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);

        $this->actingAs($user)
            ->post(route('activites.store'), $this->donneesValides(['places' => 0]))
            ->assertSessionHasErrors('places');

        $this->assertDatabaseCount('rencontres', 0);
    }

    public function test_une_personne_non_connectee_est_redirigee_vers_la_connexion(): void
    {
        $this->post(route('activites.store'), $this->donneesValides())
            ->assertRedirect(route('login'));

        $this->assertDatabaseCount('rencontres', 0);
    }

    public function test_un_autre_compte_ne_peut_pas_supprimer_l_activite(): void
    {
        $organisateur = User::factory()->create();
        $this->actingAs($organisateur)->post(route('activites.store'), $this->donneesValides());
        $activite = Rencontre::firstOrFail();

        $autre = User::factory()->create(['email_verified_at' => now()]);

        $this->actingAs($autre)
            ->delete(route('activites.destroy', $activite))
            ->assertForbidden();

        $this->assertDatabaseHas('rencontres', [
            'id' => $activite->id,
            'user_id' => $organisateur->id,
        ]);
    }

    public function test_l_organisateur_peut_supprimer_son_activite(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);
        $this->actingAs($user)->post(route('activites.store'), $this->donneesValides());
        $activite = Rencontre::firstOrFail();

        $this->actingAs($user)
            ->delete(route('activites.destroy', $activite))
            ->assertRedirect(route('activites.index'));

        $this->assertDatabaseMissing('rencontres', ['id' => $activite->id]);
    }
}