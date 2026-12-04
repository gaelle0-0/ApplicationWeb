<?php

namespace Tests\Feature;

use App\Models\Animaux;
use App\Models\Groupe;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AnimalGroupeTest extends TestCase
{
    use RefreshDatabase;

    public function test_le_proprietaire_peut_ajouter_son_animal_dans_un_groupe(): void
    {
        // Préparer
        $user = User::factory()->create(['email_verified_at' => now()]);
        $animal = Animaux::factory()->create(['user_id' => $user->id]);
        $groupe = Groupe::create(['nom' => 'Chiens']);

        // Agir
        $response = $this->actingAs($user)
            ->put(route('animaux.groupe.update', $animal), ['groupe_id' => $groupe->id]);

        // Vérifier
        $response->assertRedirect(route('animaux.show', $animal));
        $this->assertDatabaseHas('animaux', ['id' => $animal->id, 'groupe_id' => $groupe->id]);
    }

    public function test_un_groupe_non_selectionne_est_refuse(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);
        $animal = Animaux::factory()->create(['user_id' => $user->id]);

        $this->actingAs($user)
            ->put(route('animaux.groupe.update', $animal), ['groupe_id' => ''])
            ->assertSessionHasErrors('groupe_id');

        $this->assertDatabaseHas('animaux', ['id' => $animal->id, 'groupe_id' => null]);
    }

    public function test_un_groupe_inexistant_est_refuse(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);
        $animal = Animaux::factory()->create(['user_id' => $user->id]);

        $this->actingAs($user)
            ->put(route('animaux.groupe.update', $animal), ['groupe_id' => 999])
            ->assertSessionHasErrors('groupe_id');

        $this->assertDatabaseHas('animaux', ['id' => $animal->id, 'groupe_id' => null]);
    }

    public function test_un_autre_compte_ne_peut_pas_changer_le_groupe(): void
    {
        $animal = Animaux::factory()->create();
        $groupe = Groupe::create(['nom' => 'Chats']);
        $autre = User::factory()->create(['email_verified_at' => now()]);

        $this->actingAs($autre)
            ->put(route('animaux.groupe.update', $animal), ['groupe_id' => $groupe->id])
            ->assertForbidden();

        $this->assertDatabaseHas('animaux', ['id' => $animal->id, 'groupe_id' => null]);
    }

    public function test_une_personne_non_connectee_est_redirigee_vers_la_connexion(): void
    {
        $animal = Animaux::factory()->create();
        $groupe = Groupe::create(['nom' => 'Oiseaux']);

        $this->put(route('animaux.groupe.update', $animal), ['groupe_id' => $groupe->id])
            ->assertRedirect(route('login'));

        $this->assertDatabaseHas('animaux', ['id' => $animal->id, 'groupe_id' => null]);
    }

    public function test_le_badge_du_groupe_apparait_sur_le_profil(): void
    {
        $groupe = Groupe::create(['nom' => 'Hamsters']);
        $animal = Animaux::factory()->create();
        $animal->groupe_id = $groupe->id;
        $animal->save();

        $this->get(route('animaux.show', $animal))
            ->assertOk()
            ->assertSee('Hamsters');
    }
}