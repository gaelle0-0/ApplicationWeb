<?php

namespace Tests\Feature;

use App\Models\Animaux;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ModificationAnimalTest extends TestCase
{
    use RefreshDatabase;

    // ===== Récit 7 : modifier =====

    public function test_le_proprietaire_peut_modifier_son_animal_avec_un_message(): void
    {
        // Préparer
        $user = User::factory()->create(['email_verified_at' => now()]);
        $animal = Animaux::factory()->create(['user_id' => $user->id, 'nom' => 'Filou']);

        // Agir
        $response = $this->actingAs($user)->put(route('animaux.update', $animal), [
            'nom' => 'Filou le chat',
            'espece' => 'Chat',
        ]);

        // Vérifier
        $response->assertRedirect(route('animaux.show', $animal));
        $response->assertSessionHas('status', 'Animal modifié.');
        $this->assertDatabaseHas('animaux', ['id' => $animal->id, 'nom' => 'Filou le chat']);
    }

    public function test_garder_le_meme_nom_n_est_pas_un_doublon(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);
        $animal = Animaux::factory()->create(['user_id' => $user->id, 'nom' => 'Filou']);

        $this->actingAs($user)
            ->put(route('animaux.update', $animal), ['nom' => 'Filou', 'espece' => 'Chat tigré'])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('animaux', ['id' => $animal->id, 'espece' => 'Chat tigré']);
    }

    public function test_un_nom_vide_est_refuse_a_la_modification(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);
        $animal = Animaux::factory()->create(['user_id' => $user->id, 'nom' => 'Filou']);

        $this->actingAs($user)
            ->put(route('animaux.update', $animal), ['nom' => '', 'espece' => 'Chat'])
            ->assertSessionHasErrors('nom');

        $this->assertDatabaseHas('animaux', ['id' => $animal->id, 'nom' => 'Filou']);
    }

    public function test_un_autre_compte_ne_peut_pas_modifier_l_animal(): void
    {
        $animal = Animaux::factory()->create(['nom' => 'Filou']);
        $autre = User::factory()->create(['email_verified_at' => now()]);

        $this->actingAs($autre)
            ->put(route('animaux.update', $animal), ['nom' => 'Volé', 'espece' => 'Chat'])
            ->assertForbidden();

        $this->assertDatabaseHas('animaux', [
            'id' => $animal->id,
            'nom' => 'Filou',
            'user_id' => $animal->user_id,
        ]);
    }

    public function test_une_personne_non_connectee_ne_peut_pas_modifier(): void
    {
        $animal = Animaux::factory()->create(['nom' => 'Filou']);

        $this->put(route('animaux.update', $animal), ['nom' => 'Volé', 'espece' => 'Chat'])
            ->assertRedirect(route('login'));

        $this->assertDatabaseHas('animaux', ['id' => $animal->id, 'nom' => 'Filou']);
    }

    // ===== Récit 8 : supprimer =====

    public function test_le_proprietaire_peut_supprimer_son_animal_et_son_image(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);
        $chemin = UploadedFile::fake()->image('filou.png')->store('animaux', 'public');
        $animal = Animaux::factory()->create(['user_id' => $user->id, 'image_path' => $chemin]);

        $response = $this->actingAs($user)->delete(route('animaux.destroy', $animal));

        $response->assertRedirect(route('animaux.index'));
        $response->assertSessionHas('status', 'Animal supprimé.');
        $this->assertDatabaseMissing('animaux', ['id' => $animal->id]);
        Storage::disk('public')->assertMissing($chemin);
    }

    public function test_un_autre_compte_ne_peut_pas_supprimer_l_animal(): void
    {
        $animal = Animaux::factory()->create();
        $autre = User::factory()->create(['email_verified_at' => now()]);

        $this->actingAs($autre)
            ->delete(route('animaux.destroy', $animal))
            ->assertForbidden();

        $this->assertDatabaseHas('animaux', ['id' => $animal->id]);
    }

    public function test_une_personne_non_connectee_ne_peut_pas_supprimer(): void
    {
        $animal = Animaux::factory()->create();

        $this->delete(route('animaux.destroy', $animal))
            ->assertRedirect(route('login'));

        $this->assertDatabaseHas('animaux', ['id' => $animal->id]);
    }
}