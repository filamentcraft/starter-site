<?php

declare(strict_types=1);

namespace App\Blueprints;

use App\Blueprints\Concerns\BuildsSections;
use App\Blueprints\Pages\AboutPage;
use App\Blueprints\Pages\ContactPage;
use App\Blueprints\Pages\HomePage;
use App\Blueprints\Pages\Page;
use App\Blueprints\Pages\ServicesPage;
use App\Blueprints\Pages\WorkPage;
use App\Support\SiteImages;
use App\Themes\NorthbayLook;
use FilamentCraft\Blueprints\BlueprintRegion;
use FilamentCraft\Blueprints\SiteBlueprint;
use FilamentCraft\Enums\RegionName;
use FilamentCraft\Sections\Builtin\FooterSection;
use FilamentCraft\Sections\Builtin\HeaderSection;

final class NorthbaySite extends SiteBlueprint
{
    use BuildsSections;

    public const SCHEME = 'northbay';

    public const CHALK = 'northbay-chalk';

    public const INK = 'northbay-ink';

    public function __construct(private readonly NorthbayLook $look = NorthbayLook::Northbay) {}

    public function name(): string
    {
        return 'Northbay Joinery';
    }

    /**
     * @return list<Page>
     */
    public function pages(): array
    {
        return array_map(
            fn (string $page): Page => new $page($this->look),
            [HomePage::class, WorkPage::class, ServicesPage::class, AboutPage::class, ContactPage::class],
        );
    }

    public function regions(): array
    {
        return [
            BlueprintRegion::make(RegionName::Header)->sections([
                $this->section(HeaderSection::class, [
                    'brand_text' => 'Northbay Joinery',
                    'cta_enabled' => true,
                    'cta_label' => 'Book a survey',
                    'cta_url' => '/contact',
                    'show_locale_switcher' => false,
                    'sticky' => true,
                    'show_border' => true,
                ], $this->blocks('nav-link', [
                    ['label' => 'Work', 'url' => '/work'],
                    ['label' => 'Services', 'url' => '/services'],
                    ['label' => 'About', 'url' => '/about'],
                    ['label' => 'Contact', 'url' => '/contact'],
                ])),
            ]),
            BlueprintRegion::make(RegionName::Footer)->sections([
                $this->section(FooterSection::class, [
                    'brand' => 'Northbay Joinery',
                    'description' => 'Kitchens, staircases, libraries and furniture, drawn and built in Leith and fitted by the people who made them.',
                    'copyright' => '© '.now()->year.' Northbay Joinery Ltd. Unit 4, Bangor Road, Leith, Edinburgh EH6 5JX.',
                ], [
                    ...$this->blocks('column', [
                        ['heading' => 'Workshop', 'links' => [
                            ['label' => 'Recent work', 'url' => '/work'],
                            ['label' => 'Services and budgets', 'url' => '/services'],
                            ['label' => 'How we work', 'url' => '/about'],
                        ]],
                        ['heading' => 'Visit', 'links' => [
                            ['label' => 'Book a survey', 'url' => '/contact'],
                            ['label' => 'Workshop open day', 'url' => '/contact'],
                        ]],
                    ]),
                    ...$this->blocks('text', [
                        ['heading' => 'Get in touch', 'text' => "+44 131 555 0192\nworkshop@northbayjoinery.example\nMon–Fri, 7:30–16:30"],
                    ]),
                ], scheme: self::INK),
            ]),
        ];
    }

    public function siteSettings(): array
    {
        return [
            'color_scheme' => self::SCHEME,
            ...$this->look->style(),
            'seo' => [
                'description' => 'Kitchens, staircases, libraries and tables made to measure in Leith, Edinburgh.',
                'og_image' => SiteImages::path('workshop-bench'),
            ],
            'schemes' => $this->look->schemes(),
        ];
    }
}
