# Letterpress for Filament

The account emails of your [Filament](https://filamentphp.com) panel in its own brand: the name, the logo and the
primary color come from the panel. Built by [Letterpress](https://github.com/typefoundry/letterpress), with tables and
inline styles for Outlook and Gmail, a dark mode and a text version.

![The password reset of a panel with the plugin, and its sign-in code](https://raw.githubusercontent.com/typefoundry/letterpress-filament/main/art/cover.png)

> [!WARNING]
> **An independent open source package. Not affiliated with or endorsed by Filament or Laravel.**

| Email | When Filament sends it |
|---|---|
| Password reset | `->passwordReset()` |
| Email verification | `->emailVerification()` |
| Verification of a new address, notice to the old one | `->emailChangeVerification()` |
| Sign-in code | `EmailAuthentication` of `->multiFactorAuthentication()` |

## Installation

Filament 5, Laravel 11, 12 or 13, PHP 8.2 and later. On PHP 8.2 or Laravel 11 Composer may refuse to
install Filament itself because of security advisories: PHP 8.3 with Laravel 12 or 13 has none of that.

```bash
composer require typefoundry/letterpress-filament
```

```php
use Typefoundry\LetterpressFilament\LetterpressPlugin;

public function panel(Panel $panel): Panel
{
    return $panel
        // ...
        ->plugin(LetterpressPlugin::make());
}
```

That is all. The texts are the ones of Filament and Laravel, so their translations and yours keep working. A panel
without the plugin keeps the emails it has.

## Logo

Without one, the emails show the initial and the name of the panel. Mail clients do not show SVG: give a PNG or a JPEG
with an absolute URL.

```php
LetterpressPlugin::make()->logo('https://example.com/logo.png', width: 140)
```

## Your own look

```bash
php artisan vendor:publish --tag=letterpress-filament-views
```

The views are in `resources/views/vendor/letterpress-filament`: `style.blade.php` is plain CSS. How they are written:
[the documentation of Letterpress](https://typefoundry.github.io/letterpress-blade-docs/).

## Good to know

- The color of the button is the first shade of your primary color, from 600 on, on which white text is readable. A light color
  such as amber gets a darker button than in the panel.
- `ResetPassword::toMailUsing()` with a view of its own, and a notification you bind in the container, win over the plugin.
- The notifications are subclasses of the ones of Filament. In a test, `Notification::assertSentTo()` needs the class of
  `Typefoundry\LetterpressFilament\Notifications`.

[Changelog](CHANGELOG.md). MIT.
