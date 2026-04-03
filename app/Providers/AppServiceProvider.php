<?php

namespace App\Providers;

use App\Models\Peserta;
use App\Observers\PesertaObserver;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->configureDefaults();
        
        // Register observers
        Peserta::observe(PesertaObserver::class);
        
        // Share tahun ajaran to all views
        view()->composer('*', function ($view) {
            try {
                $tahunAjaran = \App\Models\Setting::get('tahun_ajaran', '2025/2026');
                $view->with('tahunAjaran', $tahunAjaran);
            } catch (\Exception $e) {
                $view->with('tahunAjaran', '2025/2026');
            }
        });
    }

    /**
     * Configure default behaviors for production-ready applications.
     */
    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);

        DB::prohibitDestructiveCommands(
            app()->isProduction(),
        );

        Password::defaults(fn (): ?Password => app()->isProduction()
            ? Password::min(12)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
                ->uncompromised()
            : null
        );
    }
}
