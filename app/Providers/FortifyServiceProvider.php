<?php

namespace App\Providers;

use App\Actions\Fortify\CreateNewUser;
use App\Actions\Fortify\ResetUserPassword;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Laravel\Fortify\Fortify;

class FortifyServiceProvider extends ServiceProvider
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
        $this->configureActions();
        $this->configureViews();
        $this->configureRateLimiting();
        $this->configureRedirects();
    }

    /**
     * Configure Fortify actions.
     */
    private function configureActions(): void
    {
        Fortify::resetUserPasswordsUsing(ResetUserPassword::class);
        Fortify::createUsersUsing(CreateNewUser::class);

        // Multi-role authentication: Email or No. Peserta
        Fortify::authenticateUsing(function (Request $request) {
            $identifier = $request->email; // Fortify uses 'email' field by default
            $user = null;
            
            // Try to find user by email first (works for both admin and siswa)
            $user = \App\Models\User::where('email', $identifier)->first();
            
            // If not found by email, try to find siswa by no_peserta
            if (!$user) {
                $peserta = \App\Models\Peserta::where('no_peserta', $identifier)->first();
                
                if ($peserta && $peserta->user_id) {
                    $user = \App\Models\User::find($peserta->user_id);
                }
            }
            
            // If user found, verify password and active status
            if ($user) {
                // Check if user is active
                if (!$user->is_active) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'email' => ['Akun Anda telah dinonaktifkan. Silakan hubungi administrator.'],
                    ]);
                }
                
                // Verify password (hashed with bcrypt)
                if (\Hash::check($request->password, $user->password)) {
                    return $user;
                }
            }
            
            return null;
        });
    }

    /**
     * Configure redirect after login based on user role.
     */
    private function configureRedirects(): void
    {
        Fortify::redirects('login', function () {
            if (auth()->user()->isAdmin()) {
                return route('admin.dashboard');
            }
            return route('siswa.dashboard');
        });
    }

    /**
     * Configure Fortify views.
     */
    private function configureViews(): void
    {
        Fortify::loginView(fn () => view('pages::auth.login'));
        Fortify::verifyEmailView(fn () => view('pages::auth.verify-email'));
        Fortify::twoFactorChallengeView(fn () => view('pages::auth.two-factor-challenge'));
        Fortify::confirmPasswordView(fn () => view('pages::auth.confirm-password'));
        Fortify::registerView(fn () => view('pages::auth.register'));
        Fortify::resetPasswordView(fn () => view('pages::auth.reset-password'));
        Fortify::requestPasswordResetLinkView(fn () => view('pages::auth.forgot-password'));
    }

    /**
     * Configure rate limiting.
     */
    private function configureRateLimiting(): void
    {
        RateLimiter::for('two-factor', function (Request $request) {
            return Limit::perMinute(5)->by($request->session()->get('login.id'));
        });

        RateLimiter::for('login', function (Request $request) {
            $throttleKey = Str::transliterate(Str::lower($request->input(Fortify::username())).'|'.$request->ip());

            return Limit::perMinute(5)->by($throttleKey);
        });
    }
}
