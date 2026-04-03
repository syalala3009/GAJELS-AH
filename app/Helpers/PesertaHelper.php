<?php

namespace App\Helpers;

use App\Models\Peserta;
use App\Models\User;

class PesertaHelper
{
    /**
     * Convert number to Roman numeral
     *
     * @param int $number
     * @return string
     */
    private static function toRoman(int $number): string
    {
        $map = [
            1 => 'I',
            2 => 'II',
            3 => 'III',
            4 => 'IV',
            5 => 'V',
        ];
        
        return $map[$number] ?? (string)$number;
    }

    /**
     * Convert Roman numeral to number
     *
     * @param string $roman
     * @return int
     */
    private static function fromRoman(string $roman): int
    {
        $map = [
            'I' => 1,
            'II' => 2,
            'III' => 3,
            'IV' => 4,
            'V' => 5,
        ];
        
        return $map[$roman] ?? (int)$roman;
    }

    /**
     * Generate random 3-digit number that's unique for email
     *
     * @param int $gelombang
     * @param int $tahun
     * @return string
     */
    public static function generateRandomThreeDigits(int $gelombang, int $tahun): string
    {
        $maxAttempts = 1000;
        $attempts = 0;

        do {
            // Generate random 3-digit number (001-999)
            $randomNumber = str_pad(rand(1, 999), 3, '0', STR_PAD_LEFT);
            
            // Check if email with this combination already exists
            $email = self::generateEmailFromParts($randomNumber, $gelombang, $tahun);
            $exists = User::where('email', $email)->exists();
            
            $attempts++;
            
            if (!$exists) {
                return $randomNumber;
            }
        } while ($attempts < $maxAttempts);

        // If we can't find unique number after max attempts, throw exception
        throw new \Exception("Cannot generate unique 3-digit number for email after {$maxAttempts} attempts");
    }

    /**
     * Generate nomor peserta with format: 000/SPMB/ROMAN/TAHUN
     * Example: 031/SPMB/II/2026
     * 
     * Note: 000 is random 3-digit number, not sequential
     * ROMAN is Roman numeral for gelombang (I, II, III, IV)
     *
     * @param int $gelombang
     * @param int $tahun
     * @return string
     */
    public static function generateNomorPeserta(int $gelombang, int $tahun): string
    {
        // Generate unique random 3-digit number
        $randomNumber = self::generateRandomThreeDigits($gelombang, $tahun);
        
        // Convert gelombang to Roman numeral
        $romanGelombang = self::toRoman($gelombang);
        
        // Format: 031/SPMB/II/2026
        return sprintf('%s/SPMB/%s/%d', $randomNumber, $romanGelombang, $tahun);
    }

    /**
     * Generate email from parts
     * Format: 002126@smktunasmedia.sch.id
     * - 002 = random 3 digits
     * - 1 = gelombang (1/2/3/4)
     * - 26 = last 2 digits of year (2026 -> 26)
     *
     * @param string $threeDigits
     * @param int $gelombang
     * @param int $tahun
     * @return string
     */
    public static function generateEmailFromParts(string $threeDigits, int $gelombang, int $tahun): string
    {
        $lastTwoDigitsYear = substr((string)$tahun, -2);
        return $threeDigits . $gelombang . $lastTwoDigitsYear . '@smktunasmedia.sch.id';
    }

    /**
     * Generate email from nomor peserta
     * Format: 002126@smktunasmedia.sch.id
     * Extract from no_peserta: 031/SPMB/II/2026
     * - 031 = first 3 digits
     * - II = gelombang (convert to 2)
     * - 26 = last 2 digits of year
     *
     * @param string $noPeserta
     * @return string
     */
    public static function generateEmail(string $noPeserta): string
    {
        // Check if it's old format (SBM2025001)
        if (preg_match('/^SBM(\d{4})(\d{3})$/', $noPeserta, $matches)) {
            // Old format: SBM2025001
            // Extract: year (2025) and sequence (001)
            $tahun = $matches[1]; // 2025
            $sequence = $matches[2]; // 001
            $lastTwoDigitsYear = substr($tahun, -2); // 25
            
            // For old format, assume gelombang 1
            $gelombang = 1;
            
            return $sequence . $gelombang . $lastTwoDigitsYear . '@smktunasmedia.sch.id';
        }
        
        // Parse new format nomor peserta: 031/SPMB/II/2026
        $parts = explode('/', $noPeserta);
        
        if (count($parts) !== 4) {
            throw new \InvalidArgumentException("Invalid nomor peserta format: {$noPeserta}");
        }
        
        $threeDigits = $parts[0]; // 031
        $romanGelombang = $parts[2]; // II
        $tahun = $parts[3];       // 2026
        
        // Convert Roman numeral to number
        $gelombang = self::fromRoman($romanGelombang);
        
        $lastTwoDigitsYear = substr($tahun, -2); // 26
        
        return $threeDigits . $gelombang . $lastTwoDigitsYear . '@smktunasmedia.sch.id';
    }

    /**
     * Generate password from tanggal lahir
     * Format: dd-mm-yyyy (with dashes)
     * Example: 15-08-2005
     *
     * @param \Carbon\CarbonInterface $tanggalLahir
     * @return string
     */
    public static function generatePassword(\Carbon\CarbonInterface $tanggalLahir): string
    {
        return $tanggalLahir->format('d-m-Y');
    }

    /**
     * Validate nomor peserta format
     * Supports both old (SBM2025001) and new (031/SPMB/II/2026) formats
     *
     * @param string $noPeserta
     * @return bool
     */
    public static function validateNomorPeserta(string $noPeserta): bool
    {
        // New format with Roman numerals: 031/SPMB/II/2026
        $newPattern = '/^\d{3}\/SPMB\/(I|II|III|IV|V)\/\d{4}$/';
        
        // Old format: SBM2025001
        $oldPattern = '/^SBM\d{4}\d{3}$/';
        
        return preg_match($newPattern, $noPeserta) === 1 || preg_match($oldPattern, $noPeserta) === 1;
    }
}
