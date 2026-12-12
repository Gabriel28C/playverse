<?php

namespace Tests\Feature;

use App\Models\Game;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GuestPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_can_view_the_landing_page(): void
    {
        Game::factory()->create(['is_featured' => true, 'is_active' => true]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('PlayVerse')
            ->assertSee('Encuentra tu');
    }

    public function test_guests_can_view_legal_pages(): void
    {
        $this->get(route('legal.terms'))->assertOk()->assertSee('Términos y condiciones');
        $this->get(route('legal.guidelines'))->assertOk()->assertSee('Normas de convivencia');
    }

    public function test_guests_can_view_login_and_registration_screens(): void
    {
        $this->get(route('login'))->assertOk();
        $this->get(route('register'))->assertOk();
    }

    public function test_unknown_pages_render_the_custom_404_screen(): void
    {
        $this->get('/esta-pagina-no-existe')
            ->assertNotFound()
            ->assertSee('Te saliste del mapa');
    }

    public function test_guests_are_redirected_from_private_areas(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
        $this->get(route('communities.index'))->assertRedirect(route('login'));
    }
}
