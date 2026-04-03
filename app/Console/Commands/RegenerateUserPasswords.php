<?php

namespace App\Console\Commands;

use App\Helpers\PesertaHelper;
use App\Models\Peserta;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class RegenerateUserPasswords extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'users:regenerate-passwords {--force : Force regenerate without confirmation}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Regenerate passwords for all siswa users based on tanggal_lahir (format: ddmmyyyy)';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🔄 Regenerating passwords for siswa users...');
        $this->newLine();

        // Get all peserta with user accounts
        $pesertas = Peserta::whereNotNull('user_id')
                          ->whereNotNull('tanggal_lahir')
                          ->with('user')
                          ->get();

        if ($pesertas->isEmpty()) {
            $this->warn('⚠️  No peserta with user accounts found.');
            return 0;
        }

        $this->info("Found {$pesertas->count()} peserta with user accounts.");
        $this->newLine();

        if (!$this->option('force')) {
            if (!$this->confirm('Do you want to regenerate passwords for all these users?')) {
                $this->info('Operation cancelled.');
                return 0;
            }
        }

        $this->newLine();
        $bar = $this->output->createProgressBar($pesertas->count());
        $bar->start();

        $success = 0;
        $failed = 0;

        foreach ($pesertas as $peserta) {
            try {
                if ($peserta->user) {
                    // Generate password from tanggal_lahir
                    $password = PesertaHelper::generatePassword($peserta->tanggal_lahir);
                    
                    // Update user password
                    $peserta->user->password = Hash::make($password);
                    $peserta->user->save();
                    
                    $success++;
                }
            } catch (\Exception $e) {
                $failed++;
                $this->error("\nFailed to update password for peserta {$peserta->id}: {$e->getMessage()}");
            }
            
            $bar->advance();
        }

        $bar->finish();
        $this->newLine(2);

        // Summary
        $this->info('✅ Password regeneration completed!');
        $this->newLine();
        $this->table(
            ['Status', 'Count'],
            [
                ['Success', $success],
                ['Failed', $failed],
                ['Total', $pesertas->count()],
            ]
        );

        $this->newLine();
        $this->info('📝 Password format: ddmmyyyy (8 digits from tanggal_lahir)');
        $this->info('Example: Tanggal lahir 15-08-2008 → Password: 15082008');

        return 0;
    }
}
