<?php

namespace App\Console\Commands;

use App\Models\Peserta;
use App\Services\UserGenerationService;
use Illuminate\Console\Command;

class GenerateUsersForExistingPeserta extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'peserta:generate-users {--force : Force the operation without confirmation}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate user accounts for existing peserta without users';

    /**
     * Execute the console command.
     */
    public function handle(UserGenerationService $service)
    {
        $this->info('Searching for peserta without user accounts...');

        $pesertas = Peserta::whereNull('user_id')
                          ->whereNotNull('tanggal_lahir')
                          ->get();

        if ($pesertas->isEmpty()) {
            $this->info('No peserta found without user accounts.');
            return 0;
        }

        $this->info("Found {$pesertas->count()} peserta without user accounts.");

        // Check for peserta without tanggal_lahir
        $withoutTanggalLahir = Peserta::whereNull('user_id')
                                     ->whereNull('tanggal_lahir')
                                     ->count();

        if ($withoutTanggalLahir > 0) {
            $this->warn("Note: {$withoutTanggalLahir} peserta skipped (missing tanggal_lahir)");
        }

        if (!$this->option('force') && !$this->confirm('Do you want to generate user accounts?')) {
            $this->info('Operation cancelled.');
            return 0;
        }

        $this->info('Generating user accounts...');
        $bar = $this->output->createProgressBar($pesertas->count());
        $bar->start();

        $results = [
            'success' => 0,
            'failed' => 0,
            'skipped' => 0,
        ];

        foreach ($pesertas as $peserta) {
            if ($peserta->user_id) {
                $results['skipped']++;
                $bar->advance();
                continue;
            }

            $user = $service->generateForPeserta($peserta);

            if ($user) {
                $peserta->update(['user_id' => $user->id]);
                $results['success']++;
            } else {
                $results['failed']++;
            }

            $bar->advance();
        }

        $bar->finish();
        $this->newLine(2);

        // Display summary
        $this->info("✓ Success: {$results['success']}");
        
        if ($results['skipped'] > 0) {
            $this->warn("⊘ Skipped: {$results['skipped']}");
        }
        
        if ($results['failed'] > 0) {
            $this->error("✗ Failed: {$results['failed']}");
        }

        $this->newLine();
        $this->info('User generation completed!');

        return 0;
    }
}
