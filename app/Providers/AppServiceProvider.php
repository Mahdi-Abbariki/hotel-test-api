<?php

namespace App\Providers;

use App\Events\BookingCancelledEvent;
use App\Events\BookingConfirmedEvent;
use App\Events\BookingCreatedEvent;
use App\Listeners\AuditBookingCancellationListener;
use App\Listeners\AuditBookingConfirmedListener;
use App\Listeners\AuditBookingCreationListener;
use App\Listeners\BookingCancelledListener;
use Dedoc\Scramble\Scramble;
use Dedoc\Scramble\Support\Generator\OpenApi;
use Dedoc\Scramble\Support\Generator\SecurityScheme;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Event::listen(
            BookingCancelledEvent::class,
            BookingCancelledListener::class,
        );
        Event::listen(
            BookingCancelledEvent::class,
            AuditBookingCancellationListener::class,
        );

        Event::listen(
            BookingCreatedEvent::class,
            AuditBookingCreationListener::class,
        );

        Event::listen(
            BookingConfirmedEvent::class,
            AuditBookingConfirmedListener::class,
        );

        //        Event::listen(
        //            BookingConfirmedEvent::class,
        //            SendConfirmationEmail::class,
        //        );

        Scramble::configure()
            ->withDocumentTransformers(function (OpenApi $openApi) {
                $openApi->secure(
                    SecurityScheme::http('bearer')
                );
            });
    }
}
