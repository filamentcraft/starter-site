<?php

declare(strict_types=1);

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use FilamentCraft\Filament\Resources\Submissions\SubmissionResource;
use FilamentCraft\Models\Site;
use FilamentCraft\Models\Submission;
use FilamentCraft\Models\Template;

class WebsiteOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $site = Site::query()->live()->first();

        if (! $site instanceof Site) {
            return [];
        }

        $unread = Submission::query()->forSite($site)->unread()->count();
        $pages = Template::query()->forSite($site->getKey())->notVariant();
        $live = (clone $pages)->published()->count();
        $pending = (clone $pages)->whereColumn('head_revision_id', '!=', 'published_revision_id')->count();

        return [
            Stat::make('New messages', $unread)
                ->description($unread === 0 ? 'Inbox is clear' : 'Open the inbox')
                ->descriptionIcon($unread === 0 ? 'heroicon-m-check-circle' : 'heroicon-m-arrow-right')
                ->icon('heroicon-o-inbox')
                ->color($unread === 0 ? 'gray' : 'primary')
                ->url(SubmissionResource::getUrl()),
            Stat::make('Live pages', $live)
                ->description('Open to visitors')
                ->icon('heroicon-o-globe-alt'),
            Stat::make('Unpublished changes', $pending)
                ->description($pending === 0 ? 'Everything saved is live' : 'Saved in the editor, not live yet')
                ->descriptionIcon($pending === 0 ? 'heroicon-m-check-circle' : 'heroicon-m-pencil-square')
                ->icon('heroicon-o-document-text')
                ->color($pending === 0 ? 'gray' : 'warning'),
        ];
    }
}
