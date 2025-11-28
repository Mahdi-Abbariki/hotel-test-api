<?php

namespace App\Providers;

use App\Services\Room\Contracts\RoomRepositoryInterface;
use App\Services\Room\Repositories\RoomCacheRepository;
use App\Services\Room\Repositories\RoomEloquentRepository;
use Illuminate\Contracts\Support\DeferrableProvider;
use Illuminate\Foundation\Application;
use Illuminate\Support\ServiceProvider;

class RoomServiceProvider extends ServiceProvider implements DeferrableProvider
{
    public function provides(): array
    {
        return [
            RoomRepositoryInterface::class,
        ];
    }

    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(RoomRepositoryInterface::class, function (Application $app) {
            return new RoomCacheRepository(
                new RoomEloquentRepository,
                $app->make('cache')
            );
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
