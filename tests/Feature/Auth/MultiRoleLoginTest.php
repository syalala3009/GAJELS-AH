<?php

use App\Models\Peserta;
use App\Models\User;

test('admin can login with email at main login page', function () {
    $admin = User::factory()->create([
        'email' => 'admin@test.com',
        'password' => bcrypt('password'),
        'role' => 'admin',
    ]);

    $response = $this->post(route('login.store'), [
        'email' => 'admin@test.com',
        'password' => 'password',
    ]);

    $response->assertRedirect(route('dashboard'));
    $this->assertAuthenticatedAs($admin);
});

test('siswa can login with no_peserta at main login page', function () {
    $peserta = Peserta::factory()->create([
        'no_peserta' => 'TEST001',
        'nama' => 'Test Siswa',
        'tanggal_lahir' => '2007-05-15',
    ]);

    $peserta->refresh();
    expect($peserta->user_id)->not->toBeNull();

    $response = $this->post(route('login.store'), [
        'email' => 'TEST001', // Using no_peserta in email field
        'password' => '15052007', // tanggal_lahir format DDMMYYYY
    ]);

    $response->assertRedirect(route('dashboard'));
    $this->assertAuthenticatedAs($peserta->user);
});

test('siswa can login with case-insensitive no_peserta at main login page', function () {
    $peserta = Peserta::factory()->create([
        'no_peserta' => 'TEST002',
        'nama' => 'Test Siswa 2',
        'tanggal_lahir' => '2007-06-20',
    ]);

    $peserta->refresh();
    expect($peserta->user_id)->not->toBeNull();

    // Try with lowercase
    $response = $this->post(route('login.store'), [
        'email' => 'test002',
        'password' => '20062007',
    ]);

    $response->assertRedirect(route('dashboard'));
    $this->assertAuthenticatedAs($peserta->user);
});

test('login fails with wrong password for admin', function () {
    User::factory()->create([
        'email' => 'admin@test.com',
        'password' => bcrypt('password'),
        'role' => 'admin',
    ]);

    $response = $this->post(route('login.store'), [
        'email' => 'admin@test.com',
        'password' => 'wrongpassword',
    ]);

    $response->assertSessionHasErrors();
    $this->assertGuest();
});

test('login fails with wrong tanggal_lahir for siswa', function () {
    $peserta = Peserta::factory()->create([
        'no_peserta' => 'TEST003',
        'tanggal_lahir' => '2007-05-15',
    ]);

    $peserta->refresh();

    $response = $this->post(route('login.store'), [
        'email' => 'TEST003',
        'password' => '99999999',
    ]);

    $response->assertSessionHasErrors();
    $this->assertGuest();
});

test('login fails when siswa account not created', function () {
    Peserta::factory()->create([
        'no_peserta' => 'TEST004',
        'tanggal_lahir' => null,
        'user_id' => null,
    ]);

    $response = $this->post(route('login.store'), [
        'email' => 'TEST004',
        'password' => '15052007',
    ]);

    $response->assertSessionHasErrors();
    $this->assertGuest();
});

test('login distinguishes between email and no_peserta correctly', function () {
    // Create admin with email
    $admin = User::factory()->create([
        'email' => 'admin@test.com',
        'password' => bcrypt('adminpass'),
        'role' => 'admin',
    ]);

    // Create siswa with no_peserta
    $peserta = Peserta::factory()->create([
        'no_peserta' => 'SBM2025001',
        'tanggal_lahir' => '2007-05-15',
    ]);
    $peserta->refresh();

    // Login as admin (with @)
    $response = $this->post(route('login.store'), [
        'email' => 'admin@test.com',
        'password' => 'adminpass',
    ]);
    $response->assertRedirect(route('dashboard'));
    $this->assertAuthenticatedAs($admin);
    $this->post(route('logout'));

    // Login as siswa (without @)
    $response = $this->post(route('login.store'), [
        'email' => 'SBM2025001',
        'password' => '15052007',
    ]);
    $response->assertRedirect(route('dashboard'));
    $this->assertAuthenticatedAs($peserta->user);
});

test('admin cannot login with no_peserta format', function () {
    User::factory()->create([
        'email' => 'admin@test.com',
        'password' => bcrypt('password'),
        'role' => 'admin',
    ]);

    // Try to login with email but using siswa password format
    $response = $this->post(route('login.store'), [
        'email' => 'admin@test.com',
        'password' => '15052007', // Wrong password format for admin
    ]);

    $response->assertSessionHasErrors();
    $this->assertGuest();
});

test('siswa cannot login with hashed password', function () {
    $peserta = Peserta::factory()->create([
        'no_peserta' => 'TEST005',
        'tanggal_lahir' => '2007-05-15',
    ]);

    $peserta->refresh();
    $user = $peserta->user;

    // Try to login with the hashed password (should fail)
    $response = $this->post(route('login.store'), [
        'email' => 'TEST005',
        'password' => $user->password, // This is hashed, should not work
    ]);

    $response->assertSessionHasErrors();
    $this->assertGuest();
});

