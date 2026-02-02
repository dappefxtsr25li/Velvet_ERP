<?php

namespace App\Providers;

use App\Actions\Fortify\CreateNewUser;
use App\Actions\Fortify\ResetUserPassword;
use App\Actions\Fortify\UpdateUserPassword;
use App\Actions\Fortify\UpdateUserProfileInformation;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Laravel\Fortify\Actions\RedirectIfTwoFactorAuthenticatable;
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
        // Binding Actions (Logika Bawaan Fortify)
        Fortify::createUsersUsing(CreateNewUser::class);
        Fortify::updateUserProfileInformationUsing(UpdateUserProfileInformation::class);
        Fortify::updateUserPasswordsUsing(UpdateUserPassword::class);
        Fortify::resetUserPasswordsUsing(ResetUserPassword::class);
        Fortify::redirectUserForTwoFactorAuthenticationUsing(RedirectIfTwoFactorAuthenticatable::class);

        // ---------------------------------------------------------------------
        // BAGIAN BARU: DEFINISI TAMPILAN (VIEW)
        // Kita harus memberitahu Fortify file blade mana yang digunakan.
        // Karena kita sebelumnya pakai Breeze, kita arahkan ke folder 'auth'.
        // ---------------------------------------------------------------------

        // 1. Halaman Login
        Fortify::loginView(function () {
            return view('auth.login');
        });

        // 2. Halaman Register
        Fortify::registerView(function () {
            return view('auth.register');
        });

        // 3. Halaman Lupa Password (Request Link)
        Fortify::requestPasswordResetLinkView(function () {
            return view('auth.forgot-password');
        });

        // 4. Halaman Reset Password (Input Password Baru)
        Fortify::resetPasswordView(function ($request) {
            return view('auth.reset-password', ['request' => $request]);
        });

        // 5. Halaman Verifikasi Email
        Fortify::verifyEmailView(function () {
            return view('auth.verify-email');
        });

        // 6. Halaman Konfirmasi Password (saat melakukan aksi sensitif)
        Fortify::confirmPasswordView(function () {
            return view('auth.confirm-password');
        });

        // ---------------------------------------------------------------------
        // RATE LIMITING (PEMBATASAN LOGIN)
        // ---------------------------------------------------------------------

        RateLimiter::for('login', function (Request $request) {
            $throttleKey = Str::transliterate(Str::lower($request->input(Fortify::username())).'|'.$request->ip());

            return Limit::perMinute(5)->by($throttleKey);
        });

        RateLimiter::for('two-factor', function (Request $request) {
            return Limit::perMinute(5)->by($request->session()->get('login.id'));
        });
    }
}
