<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $this->get(route('register'))
            ->assertOk()
            ->assertSee('Crear mi cuenta');
    }

    public function test_new_users_can_register_accepting_terms_and_guidelines(): void
    {
        $response = $this->post(route('register'), [
            'name' => 'Nueva Jugadora',
            'username' => 'nueva_jugadora',
            'email' => 'nueva@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'terms' => '1',
            'guidelines' => '1',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();

        $user = User::query()->where('username', 'nueva_jugadora')->firstOrFail();

        $this->assertNotNull($user->terms_accepted_at);
        $this->assertNotNull($user->guidelines_accepted_at);
        $this->assertSame(config('playverse.terms_version'), $user->terms_version);
    }

    public function test_registration_requires_terms_and_guidelines(): void
    {
        $response = $this->from(route('register'))->post(route('register'), [
            'name' => 'Sin Aceptar',
            'username' => 'sin_aceptar',
            'email' => 'sin@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ]);

        $response->assertRedirect(route('register'));
        $response->assertSessionHasErrors(['terms', 'guidelines']);
        $this->assertGuest();
        $this->assertDatabaseMissing('users', ['username' => 'sin_aceptar']);
    }

    public function test_users_can_login_with_username_and_logout(): void
    {
        $user = User::factory()->create(['username' => 'playerone']);

        $response = $this->post(route('login'), [
            'login' => 'playerone',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);

        $this->post(route('logout'))->assertRedirect(route('home'));
        $this->assertGuest();
    }

    public function test_users_cannot_login_with_invalid_password(): void
    {
        User::factory()->create(['username' => 'playerone']);

        $this->from(route('login'))->post(route('login'), [
            'login' => 'playerone',
            'password' => 'contrasena-incorrecta',
        ])->assertRedirect(route('login'))
            ->assertSessionHasErrors('login');

        $this->assertGuest();
    }
}
