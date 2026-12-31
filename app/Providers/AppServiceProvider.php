<?php

namespace App\Providers;

use App\Listeners\RecordAuthenticationActivity;
use App\Notifications\Channels\TelegramChannel;
use Carbon\CarbonImmutable;
use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Middleware\TrustProxies;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;
use Laravel\Fortify\Events\TwoFactorAuthenticationDisabled;
use Laravel\Fortify\Events\TwoFactorAuthenticationEnabled;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Maximum number of requests per minute allowed from a single client.
     *
     * Applies to every request in the "web" middleware group, which includes
     * page views and Livewire update calls.
     */
    public const WEB_RATE_LIMIT = 300;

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
        $this->configureHttps();
        $this->configureTrustedProxies();
        $this->configureRateLimiting();
        $this->configureBladeDirectives();
        $this->configureAuthActivityLogging();

        Notification::extend('telegram', fn (): TelegramChannel => new TelegramChannel);
    }

    /**
     * Record authentication and two-factor events in the activity log.
     */
    protected function configureAuthActivityLogging(): void
    {
        Event::listen(Login::class, [RecordAuthenticationActivity::class, 'handleLogin']);
        Event::listen(Logout::class, [RecordAuthenticationActivity::class, 'handleLogout']);
        Event::listen(Failed::class, [RecordAuthenticationActivity::class, 'handleFailed']);
        Event::listen(PasswordReset::class, [RecordAuthenticationActivity::class, 'handlePasswordReset']);
        Event::listen(TwoFactorAuthenticationEnabled::class, [RecordAuthenticationActivity::class, 'handleTwoFactorEnabled']);
        Event::listen(TwoFactorAuthenticationDisabled::class, [RecordAuthenticationActivity::class, 'handleTwoFactorDisabled']);
    }

    /**
     * Throttle every request handled by the "web" middleware group.
     *
     * Guests are keyed by IP address and authenticated users by their ID, so a
     * single abusive client cannot exhaust the shared NAT address, and Livewire
     * update calls are covered by the same bucket as page views.
     */
    protected function configureRateLimiting(): void
    {
        RateLimiter::for('web', function (Request $request): Limit {
            return Limit::perMinute(self::WEB_RATE_LIMIT)
                ->by((string) ($request->user()?->getAuthIdentifier() ?? $request->ip()));
        });
    }

    /**
     * Trust the reverse proxies configured in TRUSTED_PROXIES.
     *
     * The middleware callback in bootstrap/app.php runs before the configuration
     * repository is bound, so the value is applied here instead of there.
     */
    public static function configureTrustedProxies(): void
    {
        $proxies = static::trustedProxies();

        if ($proxies === null) {
            return;
        }

        TrustProxies::at($proxies);
    }

    /**
     * Resolve the trusted proxy list from the TRUSTED_PROXIES environment variable.
     *
     * Supports a comma separated list of IP addresses/CIDR ranges, or "*" to trust
     * every proxy (only safe when the app is not directly reachable from the internet).
     *
     * @return array<int, string>|string|null
     */
    public static function trustedProxies(): array|string|null
    {
        $proxies = trim((string) config('app.trusted_proxies'));

        if ($proxies === '') {
            return null;
        }

        if ($proxies === '*') {
            return '*';
        }

        return array_values(array_filter(array_map('trim', explode(',', $proxies))));
    }

    /**
     * Generate https URLs when TLS terminates in front of the application.
     */
    protected function configureHttps(): void
    {
        if (config('app.force_https')) {
            URL::forceScheme('https');
        }
    }

    /**
     * Register custom Blade directives for date formatting.
     */
    protected function configureBladeDirectives(): void
    {
        Blade::directive('datetime', function ($expression) {
            return "<?php echo format_datetime($expression); ?>";
        });

        Blade::directive('formatted_date', function ($expression) {
            return "<?php echo format_date($expression); ?>";
        });
    }

    /**
     * Configure default behaviors for production-ready applications.
     */
    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);

        // Surface N+1 queries and silently discarded attributes outside production.
        Model::shouldBeStrict(! app()->isProduction());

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
            : null,
        );
    }
}
