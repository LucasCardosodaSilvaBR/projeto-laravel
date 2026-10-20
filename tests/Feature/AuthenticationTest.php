<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_before_accessing_the_library(): void
    {
        $this->get('/')
            ->assertRedirect(route('login'));
    }

    public function test_user_can_register_and_is_logged_in(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Maria Silva',
            'email' => 'maria@example.com',
            'password' => 'senha-segura-123',
            'password_confirmation' => 'senha-segura-123',
        ]);

        $response->assertRedirect(route('biblioteca.index'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'name' => 'Maria Silva',
            'email' => 'maria@example.com',
        ]);
        $user = User::where('email', 'maria@example.com')->firstOrFail();
        $this->assertTrue(Hash::check('senha-segura-123', $user->password));
    }

    public function test_existing_user_can_log_in_and_log_out(): void
    {
        $user = User::factory()->create([
            'email' => 'maria@example.com',
            'password' => 'senha-segura-123',
        ]);

        $this->post(route('login.store'), [
            'email' => 'maria@example.com',
            'password' => 'senha-segura-123',
        ])->assertRedirect(route('biblioteca.index'));

        $this->assertAuthenticatedAs($user);

        $this->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_invalid_credentials_do_not_log_in(): void
    {
        User::factory()->create([
            'email' => 'maria@example.com',
            'password' => 'senha-segura-123',
        ]);

        $this->from(route('login'))
            ->post(route('login.store'), [
                'email' => 'maria@example.com',
                'password' => 'senha-incorreta',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }
}
