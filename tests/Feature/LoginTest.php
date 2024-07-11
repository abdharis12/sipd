<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

beforeEach(function () {
    $this->artisan('migrate:fresh');
    $this->artisan('db:seed'); // Jika Anda memiliki seeder untuk user
});

it('can display the login page', function () {
    $response = $this->get('/login');

    $response->assertStatus(200);
    $response->assertSee('Login'); // Pastikan halaman login menampilkan kata 'Login'
});

it('can login with valid credentials', function () {
    $user = User::factory()->create([
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => bcrypt('password'),
    ]);

    $response = $this->post('/login', [
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => 'password',
    ]);

    $response->assertRedirect('/'); // Atau halaman tujuan setelah login
    $this->assertAuthenticatedAs($user);
});

it('cannot login with invalid credentials', function () {
    $user = User::factory()->create([
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => bcrypt('password'),
    ]);

    $response = $this->post('/login', [
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => 'invalid-password',
    ]);

    $response->assertSessionHasErrors('email');
    $this->assertGuest();
});
