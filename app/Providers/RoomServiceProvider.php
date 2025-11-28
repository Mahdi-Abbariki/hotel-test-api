<?php

namespace App\Providers;

use App\Services\Room\Contracts\RoomRepositoryInterface;
use App\Services\Room\Repositories\RoomEloquentRepository;
use App\Services\Room\RoomService;
use Illuminate\Contracts\Support\DeferrableProvider;
use Illuminate\Support\ServiceProvider;

class RoomServiceProvider extends ServiceProvider implements DeferrableProvider
{
    public function provides(): array
    {
        return [
            RoomService::class,
            RoomRepositoryInterface::class,
        ];
    }

    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(RoomRepositoryInterface::class, RoomEloquentRepository::class);

        // Bind RoomService class itself (so it can be resolved by DI)
        $this->app->bind(RoomService::class, function ($app) {
            return new RoomService(
                $app->make(RoomRepositoryInterface::class)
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
