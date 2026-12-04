<?php

namespace Tests\Feature;

use App\Models\Animaux;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AnimalApiTest extends TestCase
{
    use RefreshDatabase;

    // ===== Lectures publiques =====

    public function test_la_liste_exclut_les_animaux_non_publies(): void
    {
        Animaux::factory()->create(['nom' => 'Public']);
        Animaux::factory()->nonPublie()->create(['nom' => 'Brouillon']);

        $this->getJson('/api/animaux')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.nom', 'Public')
            ->assertJsonStructure(['links', 'meta']);
    }

    public function test_le_detail_d_un_animal_publie_retourne_200(): void
    {
        $animal = Animaux::factory()->create(['nom' => 'Filou']);

        $this->getJson("/api/animaux/{$animal->id}")
            ->assertOk()
            ->assertJsonPath('data.id', $animal->id)
            ->assertJsonPath('data.nom', 'Filou');
    }

    public function test_un_animal_absent_retourne_404(): void
    {
        $this->getJson('/api/animaux/99999')->assertNotFound();
    }

    public function test_un_animal_non_publie_retourne_404(): void
    {
        $animal = Animaux::factory()->nonPublie()->create();

        $this->getJson("/api/animaux/{$animal->id}")->assertNotFound();
    }

    // ===== Connexion et déconnexion =====

    public function test_la_connexion_retourne_un_jeton(): void
    {
        $user = User::factory()->create(['email' => 'mia@example.test']);

        $this->postJson('/api/login', [
            'email' => 'mia@example.test',
            'password' => 'password', // mot de passe par défaut de la factory
        ])->assertOk()->assertJsonStructure(['token']);

        $this->assertDatabaseHas('personal_access_tokens', ['tokenable_id' => $user->id]);
    }

    public function test_un_mauvais_mot_de_passe_retourne_422(): void
    {
        User::factory()->create(['email' => 'mia@example.test']);

        $this->postJson('/api/login', [
            'email' => 'mia@example.test',
            'password' => 'mauvais',
        ])->assertUnprocessable()->assertJsonValidationErrors('email');

        $this->assertDatabaseCount('personal_access_tokens', 0);
    }

    public function test_la_deconnexion_revoque_le_jeton(): void
    {
        $user = User::factory()->create();
        $jeton = $user->createToken('test')->plainTextToken;

        $this->withHeader('Authorization', "Bearer {$jeton}")
            ->postJson('/api/logout')
            ->assertNoContent();

        $this->assertDatabaseCount('personal_access_tokens', 0);
    }

    // ===== Création =====

    public function test_une_creation_sans_jeton_retourne_401(): void
    {
        $this->postJson('/api/animaux', ['nom' => 'Rex', 'espece' => 'Chien'])
            ->assertUnauthorized();

        $this->assertDatabaseCount('animaux', 0);
    }

    public function test_la_creation_utilise_le_compte_connecte(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_MEMBER]);
        $autre = User::factory()->create();
        Sanctum::actingAs($user);

        $this->postJson('/api/animaux', [
            'nom' => 'Rex',
            'espece' => 'Chien',
            'user_id' => $autre->id, // tentative de tricherie
        ])->assertCreated()
          ->assertJsonPath('data.nom', 'Rex')
          ->assertJsonPath('data.author.id', $user->id);

        $this->assertDatabaseHas('animaux', ['nom' => 'Rex', 'user_id' => $user->id]);
        $this->assertDatabaseMissing('animaux', ['user_id' => $autre->id]);
    }

    public function test_une_creation_invalide_retourne_422(): void
    {
        Sanctum::actingAs(User::factory()->create(['role' => User::ROLE_MEMBER]));

        $this->postJson('/api/animaux', ['nom' => ''])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['nom', 'espece']);

        $this->assertDatabaseCount('animaux', 0);
    }

    public function test_un_animal_en_double_est_refuse_par_l_api(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_MEMBER]);
        Animaux::factory()->create(['user_id' => $user->id, 'nom' => 'Rex']);
        Sanctum::actingAs($user);

        $this->postJson('/api/animaux', ['nom' => 'Rex', 'espece' => 'Chien'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('nom');

        $this->assertDatabaseCount('animaux', 1);
    }

    public function test_la_creation_avec_une_image_enregistre_le_fichier(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_MEMBER]);
        Sanctum::actingAs($user);

        $response = $this->withHeader('Accept', 'application/json')
            ->post('/api/animaux', [
                'nom' => 'Rex',
                'espece' => 'Chien',
                'image' => UploadedFile::fake()->image('rex.png'),
            ]);

        $response->assertCreated();
        $animal = Animaux::firstOrFail();
        $this->assertNotNull($animal->image_path);
        $this->assertNotNull($response->json('data.image_url'));
        Storage::disk('public')->assertExists($animal->image_path);
    }

    // ===== Modification =====

    public function test_un_visiteur_ne_peut_pas_modifier_un_animal(): void
    {
        $animal = Animaux::factory()->create(['nom' => 'Filou']);

        $this->patchJson("/api/animaux/{$animal->id}", ['nom' => 'Volé'])
            ->assertUnauthorized();

        $this->assertDatabaseHas('animaux', ['id' => $animal->id, 'nom' => 'Filou']);
    }

    public function test_le_proprietaire_peut_modifier_son_animal(): void
    {
        $user = User::factory()->create();
        $animal = Animaux::factory()->create([
            'user_id' => $user->id,
            'nom' => 'Filou',
            'espece' => 'Chat',
        ]);
        Sanctum::actingAs($user);

        $this->patchJson("/api/animaux/{$animal->id}", ['nom' => 'Filou le chat'])
            ->assertOk()
            ->assertJsonPath('data.nom', 'Filou le chat')
            ->assertJsonPath('data.espece', 'Chat'); // PATCH partiel : l'espèce ne change pas

        $this->assertDatabaseHas('animaux', [
            'id' => $animal->id,
            'nom' => 'Filou le chat',
            'espece' => 'Chat',
        ]);
    }

    public function test_un_autre_compte_ne_peut_pas_modifier_l_animal(): void
    {
        $animal = Animaux::factory()->create(['nom' => 'Filou']);
        Sanctum::actingAs(User::factory()->create());

        $this->patchJson("/api/animaux/{$animal->id}", ['nom' => 'Volé'])
            ->assertForbidden();

        $this->assertDatabaseHas('animaux', [
            'id' => $animal->id,
            'nom' => 'Filou',
            'user_id' => $animal->user_id,
        ]);
    }

    // ===== Suppression =====

    public function test_le_proprietaire_peut_supprimer_son_animal(): void
    {
        $user = User::factory()->create();
        $animal = Animaux::factory()->create(['user_id' => $user->id]);
        Sanctum::actingAs($user);

        $this->deleteJson("/api/animaux/{$animal->id}")->assertNoContent();

        $this->assertDatabaseMissing('animaux', ['id' => $animal->id]);
    }

    public function test_un_autre_compte_ne_peut_pas_supprimer_l_animal(): void
    {
        $animal = Animaux::factory()->create();
        Sanctum::actingAs(User::factory()->create());

        $this->deleteJson("/api/animaux/{$animal->id}")->assertForbidden();

        $this->assertDatabaseHas('animaux', ['id' => $animal->id]);
    }
}