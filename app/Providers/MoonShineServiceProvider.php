<?php

declare(strict_types=1);

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use MoonShine\Contracts\Core\DependencyInjection\ConfiguratorContract;
use MoonShine\Contracts\Core\DependencyInjection\CoreContract;
use MoonShine\Laravel\DependencyInjection\MoonShine;
use MoonShine\Laravel\DependencyInjection\MoonShineConfigurator;
use App\MoonShine\Resources\MoonShineUserResource;
use App\MoonShine\Resources\MoonShineUserRoleResource;
use App\MoonShine\Resources\UserResource;
use App\MoonShine\Pages\MonitoringSetting;
use App\MoonShine\Pages\Playback;
use App\MoonShine\Pages\Detailed;
use App\MoonShine\Pages\Overview;
use App\MoonShine\Pages\DCP;
use App\MoonShine\Pages\Reels;
use App\MoonShine\Pages\ShowPlaylist;
use App\MoonShine\Pages\Status;
use App\MoonShine\Pages\Automations;
use App\MoonShine\Pages\Scheduler;
use App\MoonShine\Pages\KDM;
use App\MoonShine\Pages\FLM;
use App\MoonShine\Pages\Studio;
use App\MoonShine\Pages\FTP;
use App\MoonShine\Pages\Config;

class MoonShineServiceProvider extends ServiceProvider
{
    /**
     * @param  MoonShine  $core
     * @param  MoonShineConfigurator  $config
     *
     */
    public function boot(CoreContract $core, ConfiguratorContract $config): void
    {
        $core
            ->resources([
                MoonShineUserResource::class,
                MoonShineUserRoleResource::class,
                UserResource::class,
            ])
            ->pages([
                ...$config->getPages(),
                MonitoringSetting::class,
                Playback::class,
                Detailed::class,
                Overview::class,
                DCP::class,
                Reels::class,
                ShowPlaylist::class,
                Status::class,
                Automations::class,
                Scheduler::class,
                KDM::class,
                FLM::class,
                Studio::class,
                FTP::class,
                Config::class,
            ])
        ;
    }
}
