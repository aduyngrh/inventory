<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MaterioAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_view_auth_pages(): void
    {
        $this->get('/login')->assertOk()->assertSee('materio/auth.css');
        $this->get('/register')->assertOk()->assertSee('Buat akun baru');
        $this->get('/dashboard')->assertRedirect(route('login'));
    }

    public function test_user_can_register_log_out_and_log_in(): void
    {
        $email = 'operator@example.com';
        $password = 'inventaris123';

        $this->post('/register', [
            'name' => 'Operator',
            'email' => $email,
            'password' => $password,
            'terms' => '1',
        ])->assertRedirect(route('dashboard'));

        $this->assertDatabaseHas('users', ['email' => $email]);
        $this->get('/dashboard')->assertOk()->assertSee('Operator');
        $this->post('/logout')->assertRedirect(route('login'));
        $this->assertGuest();

        $this->from('/login')->post('/login', ['email' => $email, 'password' => 'salah'])
            ->assertRedirect('/login')->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->post('/login', ['email' => $email, 'password' => $password])
            ->assertRedirect('/dashboard');
        $this->assertAuthenticated();
    }
}
