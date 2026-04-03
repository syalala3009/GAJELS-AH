<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

// Get siswa user
$siswa = App\Models\User::where('role', 'siswa')->first();

if ($siswa) {
    // Update first peserta to link with siswa user
    $peserta = App\Models\Peserta::where('no_peserta', 'SBM2025001')->first();
    
    if ($peserta) {
        $peserta->user_id = $siswa->id;
        $peserta->save();
        echo "✓ Updated peserta '{$peserta->nama}' with user_id: {$siswa->id}\n";
        echo "✓ Siswa email: {$siswa->email}\n";
        echo "✓ You can now login as siswa and view the hasil seleksi\n";
    } else {
        echo "✗ Peserta not found\n";
    }
} else {
    echo "✗ No siswa user found. Please create a siswa user first.\n";
}
