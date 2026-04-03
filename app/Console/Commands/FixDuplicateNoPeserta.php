<?php

namespace App\Console\Commands;

use App\Helpers\PesertaHelper;
use App\Models\Peserta;
use Illuminate\Console\Command;

class FixDuplicateNoPeserta extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'peserta:fix-duplicates {--force : Force fix without confirmation}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fix duplicate no_peserta by regenerating unique 3-digit numbers';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🔍 Checking for duplicate no_peserta...');
        $this->newLine();

        // Find peserta without user_id (likely due to duplicate email)
        $pesertasWithoutUser = Peserta::whereNull('user_id')->get();

        if ($pesertasWithoutUser->isEmpty()) {
            $this->info('✅ No peserta without user accounts found.');
            return 0;
        }

        $this->warn("Found {$pesertasWithoutUser->count()} peserta without user accounts.");
        $this->newLine();

        if (!$this->option('force')) {
            if (!$this->confirm('Do you want to regenerate no_peserta for these records?')) {
                $this->info('Operation cancelled.');
                return 0;
            }
        }

        $this->newLine();
        $bar = $this->output->createProgressBar($pesertasWithoutUser->count());
        $bar->start();

        $success = 0;
        $failed = 0;

        foreach ($pesertasWithoutUser as $peserta) {
            try {
                // Parse current no_peserta
                $parts = explode('/', $peserta->no_peserta);
                
                if (count($parts) === 4) {
                    $gelombang = (int)$parts[2];
                    $tahun = (int)$parts[3];
                    
                    // Generate new unique 3-digit number
                    $newThreeDigits = PesertaHelper::generateRandomThreeDigits($gelombang, $tahun);
                    
                    // Create new no_peserta
                    $newNoPeserta = sprintf('%s/SPMB/%d/%d', $newThreeDigits, $gelombang, $tahun);
                    
                    // Update peserta
                    $peserta->no_peserta = $newNoPeserta;
                    $peserta->save();
                    
                    $success++;
                } else {
                    $failed++;
                    $this->error("\nInvalid no_peserta format for peserta {$peserta->id}: {$peserta->no_peserta}");
                }
            } catch (\Exception $e) {
                $failed++;
                $this->error("\nFailed to fix peserta {$peserta->id}: {$e->getMessage()}");
            }
            
            $bar->advance();
        }

        $bar->finish();
        $this->newLine(2);

        // Summary
        $this->info('✅ Fix duplicates completed!');
        $this->newLine();
        $this->table(
            ['Status', 'Count'],
            [
                ['Success', $success],
                ['Failed', $failed],
                ['Total', $pesertasWithoutUser->count()],
            ]
        );

        if ($success > 0) {
            $this->newLine();
            $this->info('💡 Now run: php artisan users:regenerate-passwords --force');
            $this->info('   Or use "Generate Akun untuk Semua" button in admin panel');
        }

        return 0;
    }
}
