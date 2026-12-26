<?php

namespace Typefoundry\LetterpressFilament;

use Filament\Contracts\Plugin;
use Filament\Panel;

/**
 * Turns the look on for a panel: ->plugin(LetterpressPlugin::make()).
 */
final class LetterpressPlugin implements Plugin
{
    public const ID = 'letterpress';

    private ?string $logo = null;
    private int $logoWidth = 140;

    public static function make(): self
    {
        return new self();
    }

    public function getId(): string
    {
        return self::ID;
    }

    /**
     * An image instead of the initial and the name of the panel.
     *
     * @param string $url   absolute, PNG or JPEG: mail clients do not show SVG
     * @param int    $width in px
     */
    public function logo(string $url, int $width = 140): self
    {
        $this->logo = $url;
        $this->logoWidth = $width;

        return $this;
    }

    public function getLogo(): ?string
    {
        return $this->logo;
    }

    public function getLogoWidth(): int
    {
        return $this->logoWidth;
    }

    public function register(Panel $panel): void
    {
    }

    public function boot(Panel $panel): void
    {
    }
}
