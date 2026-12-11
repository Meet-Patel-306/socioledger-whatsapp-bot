<?php

namespace App\Listeners;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Hypersender\Events\Whatsapp\MessageAny;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\BotController;

class WhatsAppMessageListener
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(MessageAny $event): void
    {
        $bot = app(BotController::class);
        $payload = $event->payload;
        Log::info('WhatsApp webhook received', [
            'payload' => $payload
        ]);
        dd($payload);
    }
}
