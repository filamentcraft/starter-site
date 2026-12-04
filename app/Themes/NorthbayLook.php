<?php

declare(strict_types=1);

namespace App\Themes;

use App\Blueprints\NorthbaySite;
use Filament\Support\Contracts\HasLabel;

enum NorthbayLook: string implements HasLabel
{
    case Northbay = 'northbay';
    case Workshop = 'workshop';
    case Architectural = 'architectural';
    case Heritage = 'heritage';

    public function getLabel(): string
    {
        return match ($this) {
            self::Northbay => 'Northbay',
            self::Workshop => 'Workshop',
            self::Architectural => 'Architectural',
            self::Heritage => 'Heritage',
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::Northbay => 'The house look: clean grotesque type, chalk-blue accents and a dark workshop hero.',
            self::Workshop => 'Warm oak and rust, a soft serif and rounded corners, like the bench at the end of the day.',
            self::Architectural => 'Monochrome and square-edged, with large photographs and uppercase buttons, for work that sells on its lines.',
            self::Heritage => 'Parchment, racing green and a bookish serif, for restoration and period-property work.',
        };
    }

    /**
     * The three schemes every page pins, each with all 22 tokens.
     *
     * @return array<string, array<string, string>>
     */
    public function schemes(): array
    {
        return match ($this) {
            self::Northbay => [
                NorthbaySite::SCHEME => $this->tokens('#f7f7f6', '#16181d', '#ffffff', '#ecedef', '#353942', '#2446c8', '#ffffff', '#16181d', '#ffffff', '#9c5420', '#ffffff', '#5b606a', '#ffffff'),
                NorthbaySite::CHALK => $this->tokens('#2446c8', '#ffffff', '#1f3db3', '#1a3499', '#e1e7ff', '#ffffff', '#2446c8', '#16181d', '#ffffff', '#ffd4ae', '#16181d', '#c7d1ff', '#16181d'),
                NorthbaySite::INK => $this->tokens('#16181d', '#f2f3f5', '#1e2128', '#272b33', '#d4d7dd', '#8fa3ff', '#16181d', '#f2f3f5', '#16181d', '#e3a574', '#16181d', '#a4a9b3', '#16181d'),
            ],
            self::Workshop => [
                NorthbaySite::SCHEME => $this->tokens('#f6f1e9', '#2a1d14', '#fffaf3', '#ece2d3', '#4a3627', '#9a4a1c', '#ffffff', '#2a1d14', '#ffffff', '#5f6b2e', '#ffffff', '#6e5d4e', '#ffffff'),
                NorthbaySite::CHALK => $this->tokens('#8a4119', '#fff7ee', '#7c3a16', '#6e3313', '#fbe6d6', '#fff7ee', '#7c3a16', '#2a1d14', '#ffffff', '#f3c99b', '#2a1d14', '#f1d2bb', '#2a1d14'),
                NorthbaySite::INK => $this->tokens('#241a13', '#f6efe6', '#2e221a', '#3a2c22', '#e3d5c5', '#e8a26a', '#241a13', '#f6efe6', '#241a13', '#b9c27a', '#241a13', '#b5a493', '#241a13'),
            ],
            self::Architectural => [
                NorthbaySite::SCHEME => $this->tokens('#f4f4f2', '#121212', '#ffffff', '#e7e7e4', '#3a3a3a', '#121212', '#ffffff', '#e7e7e4', '#121212', '#a8462a', '#ffffff', '#5c5c5c', '#ffffff'),
                NorthbaySite::CHALK => $this->tokens('#dcd9d2', '#121212', '#e8e6e0', '#cfcbc2', '#2b2b2b', '#121212', '#ffffff', '#ffffff', '#121212', '#8f3d1f', '#ffffff', '#4d4a45', '#ffffff'),
                NorthbaySite::INK => $this->tokens('#121212', '#f4f4f2', '#1b1b1b', '#262626', '#d6d6d3', '#f4f4f2', '#121212', '#f4f4f2', '#121212', '#e08a63', '#121212', '#a3a3a0', '#121212'),
            ],
            self::Heritage => [
                NorthbaySite::SCHEME => $this->tokens('#f3efe4', '#1d2a22', '#fbf8f1', '#e7e0cf', '#3b4a40', '#1f4d3a', '#ffffff', '#1d2a22', '#ffffff', '#8c5a2b', '#ffffff', '#5d6a61', '#ffffff'),
                NorthbaySite::CHALK => $this->tokens('#1f4d3a', '#f3efe4', '#245641', '#1a4232', '#dfe8df', '#f3efe4', '#1f4d3a', '#1d2a22', '#f3efe4', '#e6c27a', '#1d2a22', '#b9cbbd', '#1d2a22'),
                NorthbaySite::INK => $this->tokens('#1d2a22', '#f3efe4', '#24342a', '#2d3f33', '#d9e0d6', '#e6c27a', '#1d2a22', '#f3efe4', '#1d2a22', '#c9a06a', '#1d2a22', '#a9b5ab', '#1d2a22'),
            ],
        };
    }

    /**
     * Fonts and Studio theme knobs on top of the schemes.
     *
     * @return array<string, bool|float|int|string>
     */
    public function style(): array
    {
        return match ($this) {
            self::Northbay => ['heading_font' => 'schibsted-grotesk', 'default_font' => 'schibsted-grotesk'],
            self::Workshop => ['heading_font' => 'fraunces', 'default_font' => 'work-sans', 'heading_scale' => 1.25, 'button_radius' => 8, 'input_border_radius' => 8, 'box_radius' => 12],
            self::Architectural => ['heading_font' => 'inter-tight', 'default_font' => 'inter', 'heading_scale' => 1.4, 'button_radius' => 0, 'input_border_radius' => 0, 'box_radius' => 0, 'button_uppercase' => true, 'container_max_width' => 1360],
            self::Heritage => ['heading_font' => 'newsreader', 'default_font' => 'public-sans', 'heading_scale' => 1.35, 'button_radius' => 2, 'input_border_radius' => 2, 'box_radius' => 4],
        };
    }

    public function heroScheme(): string
    {
        return $this === self::Northbay ? NorthbaySite::INK : NorthbaySite::SCHEME;
    }

    /**
     * @return array<string, string>
     */
    public function hero(): array
    {
        return match ($this) {
            self::Northbay => ['layout' => 'spotlight', 'media_mode' => 'background', 'surface_style' => 'none', 'shape' => 'clean'],
            self::Workshop => ['layout' => 'editorial', 'media_mode' => 'end', 'surface_style' => 'none', 'shape' => 'layered'],
            self::Architectural => ['layout' => 'compact', 'media_mode' => 'below', 'surface_style' => 'none', 'shape' => 'clean'],
            self::Heritage => ['layout' => 'editorial', 'media_mode' => 'start', 'surface_style' => 'none', 'shape' => 'contained'],
        };
    }

    /**
     * @return array<string, string>
     */
    public function gallery(): array
    {
        return match ($this) {
            self::Northbay => ['layout' => 'grid', 'columns' => '3', 'ratio' => 'landscape', 'captions' => 'below'],
            self::Workshop => ['layout' => 'grid', 'columns' => '3', 'ratio' => 'square', 'captions' => 'overlay'],
            self::Architectural => ['layout' => 'grid', 'columns' => '2', 'ratio' => 'landscape', 'captions' => 'below'],
            self::Heritage => ['layout' => 'grid', 'columns' => '3', 'ratio' => 'portrait', 'captions' => 'below'],
        };
    }

    public function ctaLayout(): string
    {
        return match ($this) {
            self::Northbay, self::Workshop => 'split',
            self::Architectural => 'banner',
            self::Heritage => 'center',
        };
    }

    public function ctaAlign(): string
    {
        return $this === self::Heritage ? 'center' : 'start';
    }

    public function sectionShape(): string
    {
        return match ($this) {
            self::Northbay => 'clean',
            self::Workshop => 'layered',
            self::Architectural => 'wireframe',
            self::Heritage => 'contained',
        };
    }

    public function screenshot(): string
    {
        return "images/themes/{$this->value}/home.webp";
    }

    /**
     * @return array<string, string>
     */
    private function tokens(
        string $background,
        string $onBackground,
        string $surface,
        string $surfaceAlt,
        string $onSurfaceAlt,
        string $primary,
        string $onPrimary,
        string $secondary,
        string $onSecondary,
        string $accent,
        string $onAccent,
        string $neutral,
        string $onNeutral,
    ): array {
        return [
            'background' => $background,
            'on-background' => $onBackground,
            'surface' => $surface,
            'on-surface' => $onBackground,
            'surface-alt' => $surfaceAlt,
            'on-surface-alt' => $onSurfaceAlt,
            'primary' => $primary,
            'on-primary' => $onPrimary,
            'secondary' => $secondary,
            'on-secondary' => $onSecondary,
            'accent' => $accent,
            'on-accent' => $onAccent,
            'neutral' => $neutral,
            'on-neutral' => $onNeutral,
            'info' => '#2446c8',
            'on-info' => '#ffffff',
            'success' => '#1c7a45',
            'on-success' => '#ffffff',
            'warning' => '#a35a00',
            'on-warning' => '#ffffff',
            'danger' => '#b42318',
            'on-danger' => '#ffffff',
        ];
    }
}
