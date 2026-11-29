<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('RuangData')
            ->assertSee('Semua data rapi')
            ->assertSee('href="'.url('/login').'"', false);
    }

    public function test_the_login_page_is_available(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertDontSee('Laravel Breeze')
            ->assertSee('viewBox="0 0 316 316"', false)
            ->assertSee('Masuk ke RuangData')
            ->assertSee('action="'.route('login').'"', false);
    }

    public function test_login_requires_an_email_and_password(): void
    {
        $this->from('/login')
            ->post('/login', [])
            ->assertRedirect('/login')
            ->assertSessionHasErrors(['email', 'password']);
    }

    public function test_the_registration_page_is_available(): void
    {
        $this->get('/register')
            ->assertOk()
            ->assertDontSee('Laravel Breeze')
            ->assertSee('viewBox="0 0 316 316"', false)
            ->assertSee('Buat akun RuangData')
            ->assertSee('action="'.route('register').'"', false);
    }

    public function test_registration_creates_an_account_that_can_log_in(): void
    {
        config([
            'database.default' => 'sqlite',
            'database.connections.sqlite.database' => ':memory:',
        ]);

        $this->artisan('migrate', ['--database' => 'sqlite', '--force' => true]);

        $this->post('/register', [
            'name' => 'RuangData Test',
            'email' => 'ruangdata@example.test',
            'password' => 'secret-password',
            'password_confirmation' => 'secret-password',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['email' => 'ruangdata@example.test'], 'sqlite');

        $this->post('/logout')->assertRedirect('/');
        $this->assertGuest();

        $this->post('/login', [
            'email' => 'ruangdata@example.test',
            'password' => 'secret-password',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticated();
    }
}
