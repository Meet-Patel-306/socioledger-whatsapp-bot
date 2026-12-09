<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Hypersender\Events\Whatsapp\MessageAny;
use App\Listeners\WhatsAppMessageListener;
use Illuminate\Support\Facades\Event;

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
        //WhatsApp Bootstrap
        Event::listen(
            MessageAny::class,
            [WhatsAppMessageListener::class, 'handle']
        );
    }
}
