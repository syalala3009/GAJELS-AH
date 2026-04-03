<?php

namespace App\Services;

use App\Helpers\PesertaHelper;
use App\Models\Peserta;
use App\Models\User;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Database\QueryException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class UserGenerationService
{
    /**
     * Generate email from no_peserta
     * Format: {numbers_only}@smktunasmedia.sch.id
     * Example: 001/SPMB/I/2026 -> 0012026@smktunasmedia.sch.id
     *
     * @param string $noPeserta
     * @return string
     */
    public function generateEmail(string $noPeserta): string
    {
        return PesertaHelper::generateEmail($noPeserta);
    }

    /**
     * Generate password from tanggal_lahir
     * Format: ddmmyyyy (8 digits)
     * Example: 15-08-2005 -> 15082005
     *
     * @param CarbonInterface $tanggalLahir
     * @return string
     */
    public function generatePassword(CarbonInterface $tanggalLahir): string
    {
        return PesertaHelper::generatePassword($tanggalLahir);
    }

    /**
     * Generate user account for a peserta
     * Returns null if user cannot be created
     *
     * @param Peserta $peserta
     * @param bool $isActive
     * @return User|null
     */
    public function generateForPeserta(Peserta $peserta, bool $isActive = true): ?User
    {
        // Check if tanggal_lahir exists
        if (!$peserta->tanggal_lahir) {
            Log::warning("Cannot create user for peserta {$peserta->id}: missing tanggal_lahir");
            return null;
        }

        // Check if user already exists
        if ($peserta->user_id) {
            Log::info("User already exists for peserta {$peserta->id}");
            return User::find($peserta->user_id);
        }

        $email = $this->generateEmail($peserta->no_peserta);
        $password = $this->generatePassword($peserta->tanggal_lahir);

        try {
            $user = User::create([
                'name' => $peserta->nama,
                'email' => $email,
                'password' => Hash::make($password),
                'role' => 'siswa',
                'is_active' => $isActive,
            ]);

            Log::info("User created for peserta {$peserta->id}: user_id={$user->id}, email={$email}");

            return $user;
        } catch (QueryException $e) {
            // Handle duplicate email error
            if ($e->getCode() === '23000') {
                Log::warning("Duplicate email for peserta {$peserta->id}: {$email}");
                return null;
            }

            Log::error("Failed to create user for peserta {$peserta->id}: {$e->getMessage()}");
            return null;
        } catch (\Exception $e) {
            Log::error("Unexpected error creating user for peserta {$peserta->id}: {$e->getMessage()}");
            return null;
        }
    }

    /**
     * Bulk generate user accounts for multiple peserta
     * Returns array with success, failed, and skipped counts
     *
     * @param Collection $pesertas
     * @param bool $isActive
     * @return array
     */
    public function bulkGenerate(Collection $pesertas, bool $isActive = true): array
    {
        $results = [
            'success' => 0,
            'failed' => 0,
            'skipped' => 0,
        ];

        foreach ($pesertas as $peserta) {
            // Skip if user already exists
            if ($peserta->user_id) {
                $results['skipped']++;
                continue;
            }

            // Skip if no tanggal_lahir
            if (!$peserta->tanggal_lahir) {
                $results['failed']++;
                Log::warning("Skipping peserta {$peserta->id}: missing tanggal_lahir");
                continue;
            }

            $user = $this->generateForPeserta($peserta, $isActive);

            if ($user) {
                // Update peserta with user_id
                $peserta->update(['user_id' => $user->id]);
                $results['success']++;
            } else {
                $results['failed']++;
            }
        }

        Log::info("Bulk user generation completed", $results);

        return $results;
    }

    /**
     * Toggle user active status
     *
     * @param User $user
     * @return bool
     */
    public function toggleActiveStatus(User $user): bool
    {
        $user->is_active = !$user->is_active;
        $user->save();

        Log::info("User {$user->id} active status changed to: " . ($user->is_active ? 'active' : 'inactive'));

        return $user->is_active;
    }

    /**
     * Set user active status
     *
     * @param User $user
     * @param bool $isActive
     * @return void
     */
    public function setActiveStatus(User $user, bool $isActive): void
    {
        $user->is_active = $isActive;
        $user->save();

        Log::info("User {$user->id} active status set to: " . ($isActive ? 'active' : 'inactive'));
    }
}
