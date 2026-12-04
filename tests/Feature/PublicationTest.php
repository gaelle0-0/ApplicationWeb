<?php

namespace Tests\Feature;

use App\Models\Animaux;
use App\Models\Publication;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PublicationTest extends TestCase
{
    use RefreshDatabase;

    public function test_le_proprietaire_peut_publier_une_photo_sur_son_animal(): void
    {
        // Préparer
        $user = User::factory()->create(['email_verified_at' => now()]);
        $animal = Animaux::factory()->create(['user_id' => $user->id]);

        // Agir
        $response = $this->actingAs($user)->post(route('publications.store'), [
            'animal_id' => $animal->id,
            'image' => UploadedFile::fake()->image('photo.png'),
            'description' => 'Filou au soleil',
        ]);

        // Vérifier
        $publication = Publication::firstOrFail();
        $response->assertRedirect(route('publications.show', $publication));
        $this->assertDatabaseHas('publications', [
            'animal_id' => $animal->id,
            'user_id' => $user->id,
            'description' => 'Filou au soleil',
        ]);
        Storage::disk('public')->assertExists($publication->image_path);
    }

    public function test_une_publication_sans_fichier_est_refusee(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);
        $animal = Animaux::factory()->create(['user_id' => $user->id]);

        $this->actingAs($user)
            ->post(route('publications.store'), ['animal_id' => $animal->id])
            ->assertSessionHasErrors('image');

        $this->assertDatabaseCount('publications', 0);
    }

    public function test_une_publication_sans_profil_d_animal_est_refusee(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);

        $this->actingAs($user)
            ->post(route('publications.store'), [
                'image' => UploadedFile::fake()->image('photo.png'),
            ])
            ->assertSessionHasErrors('animal_id');

        $this->assertDatabaseCount('publications', 0);
        $this->assertEmpty(Storage::disk('public')->allFiles());
    }

    public function test_un_fichier_texte_est_refuse(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);
        $animal = Animaux::factory()->create(['user_id' => $user->id]);

        $this->actingAs($user)
            ->post(route('publications.store'), [
                'animal_id' => $animal->id,
                'image' => UploadedFile::fake()->create('notes.txt', 10, 'text/plain'),
            ])
            ->assertSessionHasErrors('image');

        $this->assertDatabaseCount('publications', 0);
    }

    public function test_on_ne_peut_pas_publier_sur_l_animal_d_une_autre_personne(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);
        $animalDunAutre = Animaux::factory()->create();

        $this->actingAs($user)
            ->post(route('publications.store'), [
                'animal_id' => $animalDunAutre->id,
                'image' => UploadedFile::fake()->image('photo.png'),
            ])
            ->assertSessionHasErrors('animal_id');

        $this->assertDatabaseCount('publications', 0);
    }

    public function test_un_autre_compte_ne_peut_pas_supprimer_la_publication(): void
    {
        $proprietaire = User::factory()->create();
        $animal = Animaux::factory()->create(['user_id' => $proprietaire->id]);
        $publication = $this->creerPublication($animal, $proprietaire);
        $autre = User::factory()->create(['email_verified_at' => now()]);

        $this->actingAs($autre)
            ->delete(route('publications.destroy', $publication))
            ->assertForbidden();

        $this->assertDatabaseHas('publications', ['id' => $publication->id]);
        Storage::disk('public')->assertExists($publication->image_path);
    }

    public function test_le_proprietaire_peut_supprimer_sa_publication_et_son_image(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);
        $animal = Animaux::factory()->create(['user_id' => $user->id]);
        $publication = $this->creerPublication($animal, $user);

        $this->actingAs($user)
            ->delete(route('publications.destroy', $publication))
            ->assertRedirect(route('animaux.show', $animal));

        $this->assertDatabaseMissing('publications', ['id' => $publication->id]);
        Storage::disk('public')->assertMissing($publication->image_path);
    }

    /** Crée une publication avec une vraie image sur le disque de test. */
    private function creerPublication(Animaux $animal, User $user): Publication
    {
        $publication = new Publication(['description' => 'Test']);
        $publication->animal_id = $animal->id;
        $publication->user_id = $user->id;
        $publication->image_path = UploadedFile::fake()->image('photo.png')->store('publications', 'public');
        $publication->save();

        return $publication;
    }
}