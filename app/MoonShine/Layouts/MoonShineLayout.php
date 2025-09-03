<?php

declare(strict_types=1);

namespace App\MoonShine\Layouts;

use MoonShine\Laravel\Layouts\AppLayout;
use MoonShine\ColorManager\ColorManager;
use MoonShine\Contracts\ColorManager\ColorManagerContract;
use MoonShine\Laravel\Components\Layout\{Locales, Notifications, Profile, Search};
use MoonShine\UI\Components\{Breadcrumbs,
    Components,
    Layout\Flash,
    Layout\Div,
    Layout\Body,
    Layout\Burger,
    Layout\Content,
    Layout\Footer,
    Layout\Head,
    Layout\Favicon,
    Layout\Assets,
    Layout\Meta,
    Layout\Header,
    Layout\Html,
    Layout\Layout,
    Layout\Logo,
    Layout\Menu,
    Layout\Sidebar,
    Layout\ThemeSwitcher,
    Layout\TopBar,
    Layout\Wrapper,
    When};
use App\MoonShine\Resources\UserResource;
use MoonShine\MenuManager\MenuItem;
use MoonShine\MenuManager\MenuGroup;
use MoonShine\MenuManager\MenuDivider;
use App\MoonShine\Pages\Dashboard;
use App\MoonShine\Pages\MonitoringSetting;
use App\MoonShine\Pages\Playback;
use App\MoonShine\Pages\Detailed;
use App\MoonShine\Pages\Overview;
use App\MoonShine\Pages\DCP;
use App\MoonShine\Pages\Reels;
use App\MoonShine\Pages\ShowPlaylist;
use App\MoonShine\Pages\Status;
use App\MoonShine\Pages\Automations;
use App\MoonShine\Pages\KDM;
use App\MoonShine\Pages\Scheduler;
use App\MoonShine\Pages\FLM;
use App\MoonShine\Pages\Studio;
use App\MoonShine\Pages\FTP;
use App\MoonShine\Pages\Config;

final class MoonShineLayout extends AppLayout
{
    protected function assets(): array
    {
        return [
            ...parent::assets(),
        ];
    }

    protected function menu(): array
    {
        return [
            MenuItem::make('Dashboard', Dashboard::class, 'home'),
            MenuGroup::make('Monitoring', [
                MenuItem::make('Monitoring Setting', MonitoringSetting::class, 'cog'),
            ], 'tv'),
            MenuGroup::make('Screen', [
                MenuItem::make('Playback', Playback::class, 'play-pause'),
                MenuItem::make('Detailed', Detailed::class, 'magnifying-glass-plus'),
                MenuItem::make('Overview', Overview::class, 'information-circle'),
            ], 'window'),
            MenuGroup::make('Content', [
                MenuItem::make('DCP', DCP::class, 'server-stack'),
                MenuItem::make('Reels', Reels::class, 'book-open'),
                MenuItem::make('Show Playlist', ShowPlaylist::class, 'list-bullet'),
                MenuItem::make('Status', Status::class, 'exclamation-triangle'),
            ], 'document-text'),
            MenuItem::make('Automations', Automations::class, 'cpu-chip'),
            MenuItem::make('KDM', KDM::class, 'key'),
            MenuItem::make('Scheduler', Scheduler::class, 'calendar-days'),
            MenuGroup::make('Cinema', [
                MenuItem::make('FLM', FLM::class, 'photo'),
                MenuItem::make('Studio', Studio::class, 'building-office'),
                MenuItem::make('FTP', FTP::class, 'signal'),
                MenuItem::make('Config', Config::class, 'wrench-screwdriver'),
            ], 'film'),
            MenuDivider::make(),
            ...parent::menu(),
            MenuItem::make('Users', UserResource::class, 'user-group'),
        ];
    }

    /**
     * @param ColorManager $colorManager
     */
    protected function colors(ColorManagerContract $colorManager): void
    {
        parent::colors($colorManager);

        // $colorManager->primary('#00000');
    }

    public function build(): Layout
    {
        return parent::build();
    }
}
