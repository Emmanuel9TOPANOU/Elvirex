<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
    }

    public function test_new_users_can_register(): void
    {
        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'test@example.com',
            'role' => 'admin',
        ]);
        $response->assertRedirect(route('admin.index'));
    }

    public function test_login_shows_registration_link_only_when_no_admin_exists(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee(route('register'), false);

        User::factory()->create(['role' => 'admin']);

        $this->get('/login')
            ->assertOk()
            ->assertDontSee(route('register'), false)
            ->assertDontSee('Créer le premier compte administrateur');
    }

    public function test_registration_routes_are_closed_after_an_admin_exists(): void
    {
        User::factory()->create(['role' => 'admin']);

        $this->get('/register')->assertNotFound();
        $this->post('/register', [
            'name' => 'Unauthorized User',
            'email' => 'unauthorized@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertNotFound();

        $this->assertDatabaseMissing('users', ['email' => 'unauthorized@example.com']);
    }

    public function test_first_admin_can_register_when_non_admin_users_already_exist(): void
    {
        User::factory()->create(['role' => 'user']);

        $this->get('/register')->assertOk();

        $this->post('/register', [
            'name' => 'First Admin',
            'email' => 'first-admin@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertRedirect(route('admin.index'));

        $this->assertDatabaseHas('users', [
            'email' => 'first-admin@example.com',
            'role' => 'admin',
        ]);
    }
}
