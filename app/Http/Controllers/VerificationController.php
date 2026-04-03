<?php

namespace App\Http\Controllers;

use App\Models\Peserta;
use Illuminate\Http\Request;

class VerificationController extends Controller
{
    /**
     * Verify certificate by token
     */
    public function verify(Request $request, string $token)
    {
        // Rate limiting - prevent brute force
        $key = 'verify_' . $request->ip();
        $attempts = cache()->get($key, 0);
        
        if ($attempts > 10) {
            return view('verify.result', [
                'status' => 'rate_limit',
                'message' => 'Terlalu banyak percobaan. Silakan coba lagi dalam beberapa menit.'
            ]);
        }
        
        cache()->put($key, $attempts + 1, now()->addMinutes(5));

        // Find peserta by token
        $peserta = Peserta::where('verification_token', $token)->first();

        if (!$peserta) {
            return view('verify.result', [
                'status' => 'invalid',
                'message' => 'Surat tidak valid atau tidak ditemukan dalam sistem.'
            ]);
        }

        if (!$peserta->is_verified) {
            return view('verify.result', [
                'status' => 'revoked',
                'message' => 'Surat ini telah dibatalkan atau tidak berlaku lagi.',
                'peserta' => $peserta
            ]);
        }

        return view('verify.result', [
            'status' => 'valid',
            'message' => 'Surat ini VALID dan terdaftar resmi dalam sistem.',
            'peserta' => $peserta
        ]);
    }
}
