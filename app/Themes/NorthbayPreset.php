<?php

declare(strict_types=1);

namespace App\Themes;

use App\Blueprints\NorthbaySite;
use FilamentCraft\Theming\Presets\Contracts\ProvidesThemePresets;
use FilamentCraft\Theming\Presets\ThemePreset;

final class NorthbayPreset extends ThemePreset implements ProvidesThemePresets
{
    private readonly NorthbaySite $site;

    public function __construct(private readonly NorthbayLook $look)
    {
        $this->site = new NorthbaySite($look);
    }

    /**
     * @return list<self>
     */
    public static function themePresets(): array
    {
        return array_map(static fn (NorthbayLook $look): self => new self($look), NorthbayLook::cases());
    }

    public function slug(): string
    {
        return $this->look->value;
    }

    public function name(): string
    {
        return $this->look->getLabel();
    }

    public function description(): string
    {
        return $this->look->description();
    }

    public function screenshots(): array
    {
        return is_file(public_path($this->look->screenshot())) ? [$this->look->screenshot()] : [];
    }

    public function style(): array
    {
        return [
            'color_scheme' => NorthbaySite::SCHEME,
            'schemes' => $this->look->schemes(),
            ...$this->look->style(),
        ];
    }

    public function pages(): array
    {
        return $this->site->pages();
    }

    public function regions(): array
    {
        return $this->site->regions();
    }
}
