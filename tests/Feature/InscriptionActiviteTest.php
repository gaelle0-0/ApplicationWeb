<?php

namespace Tests\Feature;

use App\Models\Animaux;
use App\Models\Rencontre;
use App\Models\User;
use App\Notifications\InscriptionConfirmee;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class InscriptionActiviteTest extends TestCase
{
    use RefreshDatabase;

    /** Crée une activité à venir avec le nombre de places voulu. */
    private function creerActivite(int $places): Rencontre
    {
        $activite = new Rencontre([
            'titre' => 'Rencontre au parc',
            'date' => now()->addWeek()->toDateString(),
            'lieu' => 'Parc de la Rivière',
            'places' => $places,
        ]);
        $activite->user_id = User::factory()->create()->id;
        $activite->save();

        return $activite;
    }

    public function test_le_proprietaire_peut_inscrire_son_animal_et_recoit_un_message(): void
    {
        // Préparer
        $user = User::factory()->create(['email_verified_at' => now()]);
        $animal = Animaux::factory()->create(['user_id' => $user->id]);
        $activite = $this->creerActivite(5);

        // Agir
        $response = $this->actingAs($user)->post(
            route('activites.inscriptions.store', $activite),
            ['animal_id' => $animal->id]
        );

        // Vérifier
        $response->assertRedirect(route('activites.show', $activite));
        $this->assertDatabaseHas('animal_rencontre', [
            'animal_id' => $animal->id,
            'rencontre_id' => $activite->id,
        ]);
        Notification::assertSentTo($user, InscriptionConfirmee::class);
    }

    public function test_une_activite_pleine_refuse_l_inscription(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);
        $animal = Animaux::factory()->create(['user_id' => $user->id]);
        $activite = $this->creerActivite(1);

        // La seule place est déjà prise par un autre animal
        $activite->animaux()->attach(Animaux::factory()->create()->id);

        $this->actingAs($user)
            ->post(route('activites.inscriptions.store', $activite), ['animal_id' => $animal->id])
            ->assertSessionHasErrors('animal_id');

        $this->assertDatabaseCount('animal_rencontre', 1);
        $this->assertDatabaseMissing('animal_rencontre', ['animal_id' => $animal->id]);
        Notification::assertNothingSent();
    }

    public function test_on_ne_peut_pas_inscrire_l_animal_d_une_autre_personne(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);
        $animalDunAutre = Animaux::factory()->create(); // appartient à un autre compte
        $activite = $this->creerActivite(5);

        $this->actingAs($user)
            ->post(route('activites.inscriptions.store', $activite), ['animal_id' => $animalDunAutre->id])
            ->assertSessionHasErrors('animal_id');

        $this->assertDatabaseCount('animal_rencontre', 0);
        Notification::assertNothingSent();
    }

    public function test_un_animal_deja_inscrit_est_refuse(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);
        $animal = Animaux::factory()->create(['user_id' => $user->id]);
        $activite = $this->creerActivite(5);
        $activite->animaux()->attach($animal->id);

        $this->actingAs($user)
            ->post(route('activites.inscriptions.store', $activite), ['animal_id' => $animal->id])
            ->assertSessionHasErrors('animal_id');

        $this->assertDatabaseCount('animal_rencontre', 1);
    }

    public function test_une_personne_non_connectee_est_redirigee_vers_la_connexion(): void
    {
        $animal = Animaux::factory()->create();
        $activite = $this->creerActivite(5);

        $this->post(route('activites.inscriptions.store', $activite), ['animal_id' => $animal->id])
            ->assertRedirect(route('login'));

        $this->assertDatabaseCount('animal_rencontre', 0);
    }
}
