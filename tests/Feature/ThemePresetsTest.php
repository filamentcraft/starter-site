<?php

declare(strict_types=1);

use App\Blueprints\NorthbaySite;
use App\Themes\NorthbayLook;
use App\Themes\NorthbayPreset;
use FilamentCraft\Ai\Support\Contrast;
use FilamentCraft\Enums\ThemeApplyMode;
use FilamentCraft\Models\Site;
use FilamentCraft\Support\ColorSchemes;
use FilamentCraft\Testing\ThemePresetTester;
use FilamentCraft\Theming\Presets\ThemePresetApplier;
use FilamentCraft\Theming\Presets\ThemePresetRegistry;
use Illuminate\Support\Facades\Storage;

it('ships a valid preset that renders every page', function (NorthbayLook $look): void {
    ThemePresetTester::for(new NorthbayPreset($look))->assertStrict()->assertRendersEveryLocale();
})->with(NorthbayLook::cases());

it('authors every color token with readable text', function (NorthbayLook $look): void {
    expect($look->schemes())->toHaveKeys([NorthbaySite::SCHEME, NorthbaySite::CHALK, NorthbaySite::INK]);

    foreach ($look->schemes() as $scheme => $tokens) {
        expect(array_keys($tokens))->toEqualCanonicalizing(ColorSchemes::REQUIRED_TOKENS);

        foreach ($tokens as $name => $color) {
            if (str_starts_with($name, 'on-')) {
                expect(Contrast::ratio($color, $tokens[substr($name, 3)]))->toBeGreaterThanOrEqual(4.5, "{$look->value} {$scheme}: {$name}");
            }
        }
    }
})->with(NorthbayLook::cases());

it('registers the Northbay looks instead of the built-in presets', function (): void {
    expect(array_keys(app(ThemePresetRegistry::class)->all()))
        ->toBe(array_map(static fn (NorthbayLook $look): string => $look->value, NorthbayLook::cases()));
});

it('has a screenshot for every preset', function (NorthbayLook $look): void {
    expect(public_path($look->screenshot()))->toBeFile()
        ->and((new NorthbayPreset($look))->screenshots())->toBe([$look->screenshot()]);
})->with(NorthbayLook::cases());

it('restyles the seeded site and keeps its pages', function (): void {
    Storage::fake('public');
    $this->seed();
    $site = Site::query()->sole();

    app(ThemePresetApplier::class)->apply($site, new NorthbayPreset(NorthbayLook::Heritage), ThemeApplyMode::Full);

    expect($site->refresh()->settings_json['heading_font'])->toBe('newsreader')
        ->and($site->settings_json['schemes'][NorthbaySite::SCHEME]['primary'])->toBe('#1f4d3a');

    $this->get('/services')->assertOk()->assertSee('Typical budgets.');
});
