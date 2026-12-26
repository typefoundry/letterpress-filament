<?php

namespace Typefoundry\LetterpressFilament;

use Filament\Panel;
use Filament\Support\Colors\Color;
use Filament\Support\Facades\FilamentColor;
use Illuminate\Contracts\Support\Htmlable;

/**
 * What the emails take from the panel: its name, logo and primary color.
 */
final readonly class Brand
{
    private function __construct(
        public string $name,
        public string $initial,
        public ?string $logo,
        public int $logoWidth,
        /** The background of the button, dark enough for a white text */
        public string $strong,
        /** Tints of the same color */
        public string $soft,
        public string $softDark,
    ) {
    }

    public static function of(Panel $panel): self
    {
        $name = $panel->getBrandName();
        $name = $name instanceof Htmlable ? html_entity_decode(strip_tags($name->toHtml()), \ENT_QUOTES | \ENT_HTML5) : $name;
        $name = trim($name);
        $shades = self::shades($panel->getColors()['primary'] ?? FilamentColor::getColor('primary') ?? Color::Amber);
        $plugin = $panel->hasPlugin(LetterpressPlugin::ID) ? $panel->getPlugin(LetterpressPlugin::ID) : null;
        $plugin = $plugin instanceof LetterpressPlugin ? $plugin : LetterpressPlugin::make();

        return new self($name, mb_strtoupper(mb_substr($name, 0, 1)), $plugin->getLogo(), $plugin->getLogoWidth(), self::strong($shades), $shades[100], $shades[950]);
    }

    /**
     * @param array<int|string, int|string>|string $color as Filament takes it: "#4f46e5", "rgb(…)" or the shades
     *
     * @return array<int, string> in hex: mail clients do not know oklch()
     */
    private static function shades(array|string $color): array
    {
        $shades = [];
        foreach (\is_string($color) ? Color::generatePalette($color) : $color as $shade => $value) {
            $shades[(int) $shade] = Color::convertToHex((string) $value);
        }

        // A palette of the application may not have all of them
        return $shades + [100 => '#f4f4f5', 600 => '#3f3f46', 950 => '#18181b'];
    }

    /**
     * @param array<int, string> $shades
     */
    private static function strong(array $shades): string
    {
        foreach ([600, 700, 800, 900] as $shade) {
            if (isset($shades[$shade]) && Color::isTextContrastRatioAccessible('#ffffff', $shades[$shade])) {
                return $shades[$shade];
            }
        }

        return $shades[950];
    }
}
