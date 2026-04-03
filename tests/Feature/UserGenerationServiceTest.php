<?php

use App\Models\Peserta;
use App\Models\User;
use App\Services\UserGenerationService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;

beforeEach(function () {
    $this->service = new UserGenerationService();
});

test('generates correct email from no_peserta with new format', function () {
    $email = $this->service->generateEmail('031/SPMB/I/2026');
    expect($email)->toBe('031126@smktunasmedia.sch.id');
});

test('generates correct email from no_peserta with different gelombang', function () {
    $testCases = [
        ['031/SPMB/I/2026', '031126@smktunasmedia.sch.id'],
        ['142/SPMB/II/2026', '142226@smktunasmedia.sch.id'],
        ['089/SPMB/III/2026', '089326@smktunasmedia.sch.id'],
        ['256/SPMB/IV/2026', '256426@smktunasmedia.sch.id'],
    ];

    foreach ($testCases as [$noPeserta, $expectedEmail]) {
        $email = $this->service->generateEmail($noPeserta);
        expect($email)->toBe($expectedEmail);
    }
});

test('generates correct email from old format no_peserta', function () {
    $email = $this->service->generateEmail('SBM2025001');
    expect($email)->toBe('001125@smktunasmedia.sch.id');
});

test('generates correct password from tanggal_lahir', function () {
    $date = Carbon::parse('2007-05-15');
    $password = $this->service->generatePassword($date);
    expect($password)->toBe('15-05-2007');
});

test('generates correct password for different dates', function () {
    $testCases = [
        ['2007-01-01', '01-01-2007'],
        ['2005-12-31', '31-12-2005'],
        ['2008-06-15', '15-06-2008'],
    ];

    foreach ($testCases as [$date, $expected]) {
        $password = $this->service->generatePassword(Carbon::parse($date));
        expect($password)->toBe($expected);
    }
});

test('creates user for peserta with valid data', function () {
    $peserta = Peserta::factory()->create([
        'no_peserta' => '031/SPMB/I/2026',
        'nama' => 'Test Student',
        'tanggal_lahir' => '2007-05-15',
        'user_id' => null,
    ]);

    $user = $this->service->generateForPeserta($peserta);

    expect($user)->toBeInstanceOf(User::class)
        ->and($user->name)->toBe('Test Student')
        ->and($user->email)->toBe('031126@smktunasmedia.sch.id')
        ->and($user->role)->toBe('siswa')
        ->and(Hash::check('15-05-2007', $user->password))->toBeTrue();
});

test('returns null when peserta has no tanggal_lahir', function () {
    $peserta = Peserta::factory()->create([
        'no_peserta' => '032/SPMB/I/2026',
        'tanggal_lahir' => null,
        'user_id' => null,
    ]);

    $user = $this->service->generateForPeserta($peserta);

    expect($user)->toBeNull();
});

test('returns existing user when peserta already has user_id', function () {
    $existingUser = User::factory()->create([
        'email' => 'existing@smktunasmedia.sch.id',
        'role' => 'siswa',
    ]);

    $peserta = Peserta::factory()->create([
        'no_peserta' => '033/SPMB/I/2026',
        'tanggal_lahir' => '2007-05-15',
        'user_id' => $existingUser->id,
    ]);

    $user = $this->service->generateForPeserta($peserta);

    expect($user)->toBeInstanceOf(User::class)
        ->and($user->id)->toBe($existingUser->id);
});

test('bulk generate creates users for multiple peserta', function () {
    // Create peserta without triggering observer by using withoutEvents
    $pesertas = collect([
        Peserta::withoutEvents(fn() => Peserta::factory()->create([
            'no_peserta' => '041/SPMB/I/2026',
            'tanggal_lahir' => '2007-01-01',
            'user_id' => null,
        ])),
        Peserta::withoutEvents(fn() => Peserta::factory()->create([
            'no_peserta' => '042/SPMB/I/2026',
            'tanggal_lahir' => '2007-02-02',
            'user_id' => null,
        ])),
        Peserta::withoutEvents(fn() => Peserta::factory()->create([
            'no_peserta' => '043/SPMB/I/2026',
            'tanggal_lahir' => '2007-03-03',
            'user_id' => null,
        ])),
    ]);

    $results = $this->service->bulkGenerate($pesertas);

    expect($results['success'])->toBe(3)
        ->and($results['failed'])->toBe(0)
        ->and($results['skipped'])->toBe(0);

    // Verify users were created and linked
    $pesertas->each(function ($peserta) {
        $peserta->refresh();
        expect($peserta->user_id)->not->toBeNull();
    });
});

test('bulk generate skips peserta with existing user', function () {
    $existingUser = User::factory()->create(['role' => 'siswa']);

    $pesertas = collect([
        Peserta::withoutEvents(fn() => Peserta::factory()->create([
            'no_peserta' => '051/SPMB/I/2026',
            'tanggal_lahir' => '2007-01-01',
            'user_id' => $existingUser->id,
        ])),
        Peserta::withoutEvents(fn() => Peserta::factory()->create([
            'no_peserta' => '052/SPMB/I/2026',
            'tanggal_lahir' => '2007-02-02',
            'user_id' => null,
        ])),
    ]);

    $results = $this->service->bulkGenerate($pesertas);

    expect($results['success'])->toBe(1)
        ->and($results['failed'])->toBe(0)
        ->and($results['skipped'])->toBe(1);
});

test('bulk generate handles peserta without tanggal_lahir', function () {
    $pesertas = collect([
        Peserta::withoutEvents(fn() => Peserta::factory()->create([
            'no_peserta' => '061/SPMB/I/2026',
            'tanggal_lahir' => null,
            'user_id' => null,
        ])),
        Peserta::withoutEvents(fn() => Peserta::factory()->create([
            'no_peserta' => '062/SPMB/I/2026',
            'tanggal_lahir' => '2007-01-01',
            'user_id' => null,
        ])),
    ]);

    $results = $this->service->bulkGenerate($pesertas);

    expect($results['success'])->toBe(1)
        ->and($results['failed'])->toBe(1)
        ->and($results['skipped'])->toBe(0);
});

test('bulk generate returns correct summary', function () {
    $existingUser = User::factory()->create(['role' => 'siswa']);

    $pesertas = collect([
        // Should succeed
        Peserta::withoutEvents(fn() => Peserta::factory()->create([
            'no_peserta' => '071/SPMB/I/2026',
            'tanggal_lahir' => '2007-01-01',
            'user_id' => null,
        ])),
        Peserta::withoutEvents(fn() => Peserta::factory()->create([
            'no_peserta' => '072/SPMB/I/2026',
            'tanggal_lahir' => '2007-02-02',
            'user_id' => null,
        ])),
        // Should skip (already has user)
        Peserta::withoutEvents(fn() => Peserta::factory()->create([
            'no_peserta' => '073/SPMB/I/2026',
            'tanggal_lahir' => '2007-03-03',
            'user_id' => $existingUser->id,
        ])),
        // Should fail (no tanggal_lahir)
        Peserta::withoutEvents(fn() => Peserta::factory()->create([
            'no_peserta' => '074/SPMB/I/2026',
            'tanggal_lahir' => null,
            'user_id' => null,
        ])),
    ]);

    $results = $this->service->bulkGenerate($pesertas);

    expect($results['success'])->toBe(2)
        ->and($results['failed'])->toBe(1)
        ->and($results['skipped'])->toBe(1);
});
