<?php

namespace App\Observers;

use App\Models\Peserta;
use App\Models\User;
use App\Services\UserGenerationService;
use Illuminate\Support\Facades\Log;

class PesertaObserver
{
    protected UserGenerationService $userGenerationService;

    public function __construct(UserGenerationService $userGenerationService)
    {
        $this->userGenerationService = $userGenerationService;
    }

    /**
     * Handle the Peserta "created" event.
     * Auto-create user account when peserta is created.
     *
     * @param Peserta $peserta
     * @return void
     */
    public function created(Peserta $peserta): void
    {
        // Skip if user already exists or tanggal_lahir is missing
        if ($peserta->user_id || !$peserta->tanggal_lahir) {
            if (!$peserta->tanggal_lahir) {
                Log::warning("Peserta {$peserta->id} created without tanggal_lahir, skipping user creation");
            }
            return;
        }

        // Generate user account
        $user = $this->userGenerationService->generateForPeserta($peserta);

        // Link user to peserta
        if ($user) {
            $peserta->update(['user_id' => $user->id]);
            Log::info("User account auto-created for peserta {$peserta->id}: user_id={$user->id}");
        }
    }

    /**
     * Handle the Peserta "deleting" event.
     * Delete associated user when peserta is deleted.
     *
     * @param Peserta $peserta
     * @return void
     */
    public function deleting(Peserta $peserta): void
    {
        // Delete associated user if exists
        if ($peserta->user_id) {
            $user = User::find($peserta->user_id);
            
            if ($user) {
                $user->delete();
                Log::info("User {$user->id} deleted along with peserta {$peserta->id}");
            }
        }
    }
}
