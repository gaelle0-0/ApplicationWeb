<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class InscriptionCompteTest extends TestCase
{
    use RefreshDatabase;

    private const URL_GOOGLE = 'https://www.google.com/recaptcha/api/siteverify';

    /** Simule la réponse de Google : captcha accepté ou refusé. */
    private function simulerCaptcha(bool $succes): void
    {
        Http::fake([
            self::URL_GOOGLE => Http::response(['success' => $succes], 200),
        ]);
    }

    /** Formulaire d'inscription valide, modifiable au besoin. */
    private function donneesValides(array $changements = []): array
    {
        return array_merge([
            'name' => 'Mia',
            'email' => 'mia@example.test',
            'email_confirmation' => 'mia@example.test',
            'password' => 'mot-de-passe-test',
            'password_confirmation' => 'mot-de-passe-test',
            'g-recaptcha-response' => 'jeton-test',
        ], $changements);
    }

    public function test_un_captcha_valide_cree_le_compte_et_connecte_la_personne(): void
    {
        // Préparer
        $this->simulerCaptcha(true);

        // Agir
        $response = $this->post(route('register.store'), $this->donneesValides());

        // Vérifier
        $response->assertRedirect(route('animaux.index'));
        $user = User::where('email', 'mia@example.test')->firstOrFail();
        $this->assertAuthenticatedAs($user);
        $this->assertNotSame('mot-de-passe-test', $user->password); // mot de passe haché
    }

    public function test_un_captcha_refuse_empeche_l_inscription(): void
    {
        $this->simulerCaptcha(false);

        $this->post(route('register.store'), $this->donneesValides())
            ->assertSessionHasErrors('g-recaptcha-response');

        $this->assertDatabaseMissing('users', ['email' => 'mia@example.test']);
        $this->assertGuest();
    }

    public function test_des_informations_manquantes_sont_refusees(): void
    {
        $this->simulerCaptcha(true);

        $this->post(route('register.store'), $this->donneesValides(['name' => '', 'password' => '']))
            ->assertSessionHasErrors(['name', 'password']);

        $this->assertDatabaseCount('users', 0);
    }

    public function test_un_compte_qui_existe_deja_est_refuse(): void
    {
        $this->simulerCaptcha(true);
        User::factory()->create(['email' => 'mia@example.test']);

        $this->post(route('register.store'), $this->donneesValides())
            ->assertSessionHasErrors('email');

        $this->assertDatabaseCount('users', 1);
    }

    public function test_on_ne_peut_pas_se_donner_le_role_manager_a_l_inscription(): void
    {
        $this->simulerCaptcha(true);

        $this->post(route('register.store'), $this->donneesValides(['role' => 'manager']));

        $this->assertDatabaseMissing('users', [
            'email' => 'mia@example.test',
            'role' => 'manager',
        ]);
    }
}