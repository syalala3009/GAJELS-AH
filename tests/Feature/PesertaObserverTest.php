<?php

use App\Models\Peserta;
use App\Models\User;

test('creates user automatically when peserta is created', function () {
    $peserta = Peserta::factory()->create([
        'no_peserta' => 'OBS001',
        'nama' => 'Observer Test Student',
        'tanggal_lahir' => '2007-05-15',
    ]);

    // Refresh to get updated user_id
    $peserta->refresh();

    expect($peserta->user_id)->not->toBeNull()
        ->and($peserta->user)->toBeInstanceOf(User::class)
        ->and($peserta->user->name)->toBe('Observer Test Student')
        ->and($peserta->user->email)->toBe('obs001@sbm.test')
        ->and($peserta->user->role)->toBe('siswa');
});

test('does not create user when peserta has no tanggal_lahir', function () {
    $peserta = Peserta::factory()->create([
        'no_peserta' => 'OBS002',
        'tanggal_lahir' => null,
    ]);

    $peserta->refresh();

    expect($peserta->user_id)->toBeNull();
});

test('deletes user when peserta is deleted', function () {
    $peserta = Peserta::factory()->create([
        'no_peserta' => 'OBS003',
        'tanggal_lahir' => '2007-05-15',
    ]);

    $peserta->refresh();
    $userId = $peserta->user_id;

    expect($userId)->not->toBeNull();
    expect(User::find($userId))->toBeInstanceOf(User::class);

    // Delete peserta
    $peserta->delete();

    // Verify user is also deleted
    expect(User::find($userId))->toBeNull();
});

test('handles peserta deletion when user does not exist', function () {
    $peserta = Peserta::factory()->create([
        'no_peserta' => 'OBS004',
        'tanggal_lahir' => null,
        'user_id' => null,
    ]);

    // Should not throw error when deleting peserta without user
    expect(fn() => $peserta->delete())->not->toThrow(Exception::class);
});

test('user password matches tanggal_lahir format', function () {
    $peserta = Peserta::factory()->create([
        'no_peserta' => 'OBS005',
        'tanggal_lahir' => '2007-05-15',
    ]);

    $peserta->refresh();

    expect($peserta->user_id)->not->toBeNull();
    
    // Verify password is correct (15052007)
    expect(Hash::check('15052007', $peserta->user->password))->toBeTrue();
});

test('multiple peserta can be created with auto user generation', function () {
    $pesertas = Peserta::factory()->count(3)->create([
        'tanggal_lahir' => '2007-05-15',
    ]);

    foreach ($pesertas as $peserta) {
        $peserta->refresh();
        expect($peserta->user_id)->not->toBeNull()
            ->and($peserta->user->role)->toBe('siswa');
    }
});

test('observer does not interfere with manual user_id assignment', function () {
    $existingUser = User::factory()->create([
        'email' => 'manual@sbm.test',
        'role' => 'siswa',
    ]);

    $peserta = Peserta::factory()->create([
        'no_peserta' => 'OBS006',
        'tanggal_lahir' => '2007-05-15',
        'user_id' => $existingUser->id,
    ]);

    $peserta->refresh();

    // Should keep the manually assigned user_id
    expect($peserta->user_id)->toBe($existingUser->id)
        ->and($peserta->user->email)->toBe('manual@sbm.test');
});
