<?php

namespace Typefoundry\LetterpressFilament;

use Filament\Auth\MultiFactor\Email\Notifications\VerifyEmailAuthentication;
use Filament\Auth\Notifications\NoticeOfEmailChangeRequest;
use Filament\Auth\Notifications\ResetPassword;
use Filament\Auth\Notifications\VerifyEmail;
use Filament\Auth\Notifications\VerifyEmailChange;
use Filament\Facades\Filament;
use Filament\Panel;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Support\Arr;
use Illuminate\Support\ServiceProvider;

/**
 * Filament takes its notifications from the container: a panel with the plugin gets the ones of this package.
 * An application that has bound its own notification keeps it.
 */
final class LetterpressFilamentServiceProvider extends ServiceProvider
{
    private const VIEWS = __DIR__.'/../resources/views';

    private const NOTIFICATIONS = [
        ResetPassword::class => Notifications\ResetPassword::class,
        VerifyEmail::class => Notifications\VerifyEmail::class,
        VerifyEmailChange::class => Notifications\VerifyEmailChange::class,
        NoticeOfEmailChangeRequest::class => Notifications\NoticeOfEmailChangeRequest::class,
        VerifyEmailAuthentication::class => Notifications\VerifyEmailAuthentication::class,
    ];

    public function register(): void
    {
        foreach (self::NOTIFICATIONS as $theirs => $ours) {
            $this->app->bindIf($theirs, static function (Application $app, array $parameters) use ($theirs, $ours): object {
                $panel = Filament::getCurrentPanel() ?? Arr::first(Filament::getPanels(), static fn (Panel $panel): bool => $panel->isDefault());
                if (null === $panel || !$panel->hasPlugin(LetterpressPlugin::ID)) {
                    return (new \ReflectionClass($theirs))->newInstance(...$parameters);
                }
                $notification = (new \ReflectionClass($ours))->newInstance(...$parameters);
                $notification->panelId = $panel->getId();

                return $notification;
            });
        }
    }

    public function boot(): void
    {
        $this->loadViewsFrom(self::VIEWS, 'letterpress-filament');
        if ($this->app->runningInConsole()) {
            $this->publishes([self::VIEWS => $this->app->resourcePath('views/vendor/letterpress-filament')], 'letterpress-filament-views');
        }
    }
}
