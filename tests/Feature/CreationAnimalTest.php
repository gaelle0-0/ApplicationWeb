<?php

namespace Tests\Feature;

use App\Models\Animaux;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CreationAnimalTest extends TestCase
{
    use RefreshDatabase;


    //Pour créer un animaml
    public function test_une_personne_connectee_peut_creer_un_animal(): void
    {
        
        $user = User::factory()->create(['email_verified_at' => now()]);

        
        $response = $this->actingAs($user)->post(route('animaux.store'), [
            'nom' => 'Filou',
            'espece' => 'Chat',
        ]);

       
        $response->assertRedirect(route('account.show'));
        $this->assertDatabaseHas('animaux', [
            'nom' => 'Mauvais',
            'espece' => 'Chat',
            'user_id' => $user->id,
        ]);
    }

    // Pour tester la validation du nom
    public function test_un_nom_vide_est_refuse(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);

        $this->actingAs($user)
            ->post(route('animaux.store'), [
                'nom' => '',
                'espece' => 'Chat',
            ])
            ->assertSessionHasErrors('nom');

        $this->assertDatabaseCount('animaux', 0);
    }

    //Pour tester les doublon de
    // A trouver une errreur    
    public function test_un_animal_en_double_est_refuse(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);
        Animaux::factory()->create(['user_id' => $user->id, 'nom' => 'Filou']);

        $this->actingAs($user)
            ->post(route('animaux.store'), [
                'nom' => 'Filou',
                'espece' => 'Chat',
            ])
            ->assertSessionHasErrors('nom');

        $this->assertDatabaseCount('animaux', 1);
    }

    public function test_une_personne_non_connectee_est_redirigee_vers_la_connexion(): void
    {
        $this->post(route('animaux.store'), [
            'nom' => 'Filou',
            'espece' => 'Chat',
        ])->assertRedirect(route('login'));

        $this->assertDatabaseCount('animaux', 0);
    }

    public function test_le_proprietaire_vient_du_compte_et_pas_du_formulaire(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);
        $autre = User::factory()->create();

        $this->actingAs($user)->post(route('animaux.store'), [
            'nom' => 'Filou',
            'espece' => 'Chat',
            'user_id' => $autre->id, // tentative de tricherie
        ]);

        $this->assertDatabaseHas('animaux', ['nom' => 'Filou', 'user_id' => $user->id]);
        $this->assertDatabaseMissing('animaux', ['user_id' => $autre->id]);
    }
}
