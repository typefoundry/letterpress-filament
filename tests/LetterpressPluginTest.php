<?php

namespace Typefoundry\LetterpressFilament\Tests;

use Filament\Auth\MultiFactor\Email\Notifications\VerifyEmailAuthentication;
use Filament\Auth\Notifications\NoticeOfEmailChangeRequest;
use Filament\Auth\Notifications\ResetPassword;
use Filament\Auth\Notifications\VerifyEmail;
use Filament\Auth\Notifications\VerifyEmailChange;
use Filament\Facades\Filament;
use Filament\Panel;
use Filament\PanelRegistry;
use Filament\Support\Colors\Color;
use Illuminate\Mail\Mailer;
use Illuminate\Mail\Transport\ArrayTransport;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Mail;
use Orchestra\Testbench\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Component\Mime\Email;
use Typefoundry\LetterpressFilament\LetterpressFilamentServiceProvider;
use Typefoundry\LetterpressFilament\LetterpressPlugin;

final class LetterpressPluginTest extends TestCase
{
    private const URL = 'https://example.com/admin/reset?token=abc&signature=def';

    /**
     * The ones of Filament and of its dependencies, as the discovery of Laravel finds them, and of this package.
     */
    protected function getPackageProviders($app): array
    {
        $installed = json_decode((string) file_get_contents(__DIR__.'/../vendor/composer/installed.json'), true, flags: \JSON_THROW_ON_ERROR);
        $providers = array_map(static fn (array $package): array => $package['extra']['laravel']['providers'] ?? [], $installed['packages']);

        return [...array_merge(...$providers), LetterpressFilamentServiceProvider::class];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('app.key', 'base64:'.base64_encode(str_repeat('k', 32)));
        $app['config']->set('mail.default', 'array');
        $app['config']->set('mail.from', ['address' => 'hello@example.com', 'name' => 'Bitmeadow']);
    }

    protected function tearDown(): void
    {
        ResetPassword::$toMailCallback = null;
        parent::tearDown();
    }

    /**
     * @param class-string         $class
     * @param array<string, mixed> $parameters
     */
    #[DataProvider('notifications')]
    public function testTheNotificationsOfThePanelAreBuilt(string $class, array $parameters, string $title, string $text): void
    {
        $this->panel()->plugin(LetterpressPlugin::make());

        $message = $this->send($class, $parameters);
        $html = (string) $message->getHtmlBody();

        self::assertStringContainsString('<!DOCTYPE html PUBLIC', $html);
        self::assertStringContainsString($title.'</h1>', $html);
        self::assertStringContainsString('Bitmeadow', $html);
        self::assertStringNotContainsString('oklch', $html);
        self::assertStringContainsString($text, (string) $message->getTextBody());
        self::assertStringStartsWith('Bitmeadow', (string) $message->getTextBody());
        // Over the inline color of the light mode
        self::assertMatchesRegularExpression('/prefers-color-scheme: ?dark.*color: ?#fafafa ?!important/s', $html);
    }

    /**
     * @return iterable<string, array{class-string, array<string, mixed>, string, string}>
     */
    public static function notifications(): iterable
    {
        yield 'reset' => [ResetPassword::class, ['token' => 'abc'], 'Reset Password', self::URL];
        yield 'verify' => [VerifyEmail::class, [], 'Verify Email Address', self::URL];
        yield 'verify the new address' => [VerifyEmailChange::class, [], 'Verify Email Address', self::URL];
        yield 'change' => [NoticeOfEmailChangeRequest::class, ['newEmail' => "o'neil+<b>@example.com", 'blockVerificationUrl' => self::URL], 'Your email address is being changed', "o'neil+<b>@example.com"];
        yield 'code' => [VerifyEmailAuthentication::class, ['code' => '481920', 'codeExpiryMinutes' => 4], 'sign-in code', '481920'];
    }

    public function testAPanelWithoutThePluginKeepsTheEmailsOfFilament(): void
    {
        $this->panel();

        self::assertSame(ResetPassword::class, app(ResetPassword::class, ['token' => 'abc'])::class);
        self::assertStringNotContainsString('lp-body', (string) $this->send(ResetPassword::class, ['token' => 'abc'])->getHtmlBody());
    }

    public function testANotificationOfTheApplicationStays(): void
    {
        $this->panel()->plugin(LetterpressPlugin::make());
        $own = new ResetPassword('own');
        $this->app?->bind(ResetPassword::class, static fn (): ResetPassword => $own);

        self::assertSame($own, app(ResetPassword::class, ['token' => 'abc']));
    }

    public function testAViewOfTheApplicationStays(): void
    {
        $this->panel()->plugin(LetterpressPlugin::make());
        ResetPassword::toMailUsing(static fn (): MailMessage => (new MailMessage())->markdown('notifications::email', [])->view('own'));

        $message = app(ResetPassword::class, ['token' => 'abc'])->toMail(new User(['email' => 'ann@example.com']));

        self::assertSame('own', $message->view);
    }

    public function testTheWorkerOfTheQueueHasTheBrandOfThePanel(): void
    {
        $this->panel()->plugin(LetterpressPlugin::make());
        $other = Panel::make()->id('shop')->path('shop')->brandName('Tesselon')->colors(['primary' => '#0f766e'])->plugin(LetterpressPlugin::make());
        $this->app?->make(PanelRegistry::class)->register($other);
        Filament::setCurrentPanel($other);
        $notification = app(ResetPassword::class, ['token' => 'abc']);
        $notification->url = self::URL;
        Filament::setCurrentPanel('admin');

        $html = $this->html(unserialize(serialize($notification)));

        self::assertStringContainsString('Tesselon', $html);
        self::assertStringNotContainsString('Bitmeadow', $html);
    }

    /**
     * @param array<int|string, string>|string $color
     */
    #[DataProvider('colors')]
    public function testTheButtonIsReadable(array|string $color): void
    {
        $this->panel()->colors(['primary' => $color])->plugin(LetterpressPlugin::make());
        $notification = app(ResetPassword::class, ['token' => 'abc']);
        $notification->url = self::URL;

        self::assertSame(1, preg_match('/lp-button-cell[^"]*"[^>]*background-color: (#[0-9a-f]{6})/', $this->html($notification), $match));
        self::assertGreaterThanOrEqual(4.5, Color::calculateContrastRatio('#ffffff', $match[1]));
    }

    /**
     * @return iterable<string, array{array<int|string, string>|string}>
     */
    public static function colors(): iterable
    {
        yield 'a palette' => [Color::Indigo];
        yield 'a light palette' => [Color::Amber];
        yield 'a very light one' => [Color::Yellow];
        yield 'hex' => ['#4f46e5'];
        yield 'rgb' => ['rgb(250, 204, 21)'];
        yield 'some shades' => [[500 => '#22c55e']];
    }

    public function testTheLogo(): void
    {
        $this->panel()->plugin(LetterpressPlugin::make()->logo('https://example.com/logo.png', 120));
        $notification = app(ResetPassword::class, ['token' => 'abc']);
        $notification->url = self::URL;
        $html = $this->html($notification);

        self::assertMatchesRegularExpression('/<img[^>]*src="https:\/\/example.com\/logo.png"[^>]*>/', $html);
        self::assertMatchesRegularExpression('/<img[^>]*width="120"/', $html);
        self::assertMatchesRegularExpression('/<img[^>]*alt="Bitmeadow"/', $html);
    }

    private function panel(): Panel
    {
        $panel = Panel::make()->default()->id('admin')->path('admin')->brandName('Bitmeadow')->colors(['primary' => Color::Indigo]);
        $this->app?->make(PanelRegistry::class)->register($panel);

        return $panel;
    }

    private function html(Notification $notification): string
    {
        \assert(method_exists($notification, 'toMail'));

        return (string) $notification->toMail(new User(['email' => 'ann@example.com']))->render();
    }

    /**
     * @param class-string         $class
     * @param array<string, mixed> $parameters
     */
    private function send(string $class, array $parameters): Email
    {
        $notification = app($class, $parameters);
        if (property_exists($notification, 'url')) {
            $notification->url = self::URL;
        }
        (new User(['email' => 'ann@example.com']))->notifyNow($notification);
        $mailer = Mail::mailer();
        self::assertInstanceOf(Mailer::class, $mailer);
        $transport = $mailer->getSymfonyTransport();
        self::assertInstanceOf(ArrayTransport::class, $transport);
        $message = $transport->messages()->last()?->getOriginalMessage();
        self::assertInstanceOf(Email::class, $message);

        return $message;
    }
}
