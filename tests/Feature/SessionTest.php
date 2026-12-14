<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SessionTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_and_session_lifecycle(): void
    {
        $this->get('/')->assertRedirect('/login');
        $this->get('/login')->assertOk()->assertSee('name="_token"', false)->assertSee('bootstrap.min.css');
        $user = User::factory()->create();
        $other = User::factory()->create();
        $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertRedirect('/');
        $this->assertAuthenticatedAs($user);
        $this->get('/')->assertOk()->assertSee($user->name)->assertDontSee($other->name);
        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
        $this->get('/')->assertRedirect('/login');
    }

    public function test_invalid_input_and_rate_limit(): void
    {
        $this->post('/login')->assertSessionHasErrors(['email', 'password']);
        $credentials = ['email' => 'invalid@example.com', 'password' => 'wrong'];
        for ($i = 0; $i < 4; $i++) {
            $this->post('/login', $credentials)->assertSessionHasErrors('email');
        }
        $this->post('/login', $credentials)->assertTooManyRequests();
        $this->assertGuest();
    }
}
