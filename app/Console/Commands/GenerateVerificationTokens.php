<?php

namespace App\Console\Commands;

use App\Models\Peserta;
use App\Services\QrCodeService;
use Illuminate\Console\Command;

class GenerateVerificationTokens extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'peserta:generate-tokens';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate verification tokens for existing peserta without tokens';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Generating verification tokens for peserta...');

        $pesertaWithoutTokens = Peserta::whereNull('verification_token')->get();

        if ($pesertaWithoutTokens->isEmpty()) {
            $this->info('All peserta already have verification tokens.');
            return 0;
        }

        $bar = $this->output->createProgressBar($pesertaWithoutTokens->count());
        $bar->start();

        foreach ($pesertaWithoutTokens as $peserta) {
            $peserta->update([
                'verification_token' => QrCodeService::generateToken(),
                'is_verified' => true,
            ]);
            $bar->advance();
        }

        $bar->finish();
        $this->newLine();
        $this->info("Successfully generated tokens for {$pesertaWithoutTokens->count()} peserta.");

        return 0;
    }
}
