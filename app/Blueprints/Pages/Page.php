<?php

declare(strict_types=1);

namespace App\Blueprints\Pages;

use App\Blueprints\Concerns\BuildsSections;
use App\Themes\NorthbayLook;
use FilamentCraft\Blueprints\AbstractBlueprint;

abstract class Page extends AbstractBlueprint
{
    use BuildsSections;

    public function __construct(protected readonly NorthbayLook $look = NorthbayLook::Northbay) {}

    abstract public function description(): string;
}
