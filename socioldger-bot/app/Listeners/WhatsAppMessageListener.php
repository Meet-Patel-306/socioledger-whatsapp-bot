<?php

namespace App\Listeners;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\BotController;
use App\Services\WhatsAppService;
use App\Services\SocioledgerService;
use Hypersender\Contracts\WhatsappWebhookJobInterface;
use Illuminate\Bus\Queueable;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Http\Request;
use Illuminate\Queue\SerializesModels;

class WhatsAppMessageListener implements WhatsappWebhookJobInterface
{
    /**
     * Create the event listener.
     */
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    public function __construct(public array $payload, public ?string $secret = null)
    {
        // Optional: route to a specific queue
        if ($queue = config('hypersender-config.whatsapp_queue')) {
            $this->onQueue($queue);
        }
    }

    /**
     * Handle the event.
     */
    public function handle(): void
    {
        Log::info('WhatsApp webhook received', [
            'payload' => $this->payload,
            'secret_received' => !empty($this->secret),
        ]);

        // Access incoming webhook payload
        $data = $this->payload['data'] ?? [];
        $messageData = $data['payload'] ?? [];

        if ($messageData['fromMe'] ?? false) {
            return;
        }
        $message = $messageData['body'] ?? "";

        // Get sender phone number
        $sender = $messageData['from'] ?? "";
        if (str_contains($sender, '@lid')) {
            $sender = $messageData['_data']['Info']['SenderAlt'] ?? '';
        }
        $phone = preg_replace('/@.*/', '', $sender);
        if (empty($phone) || empty($message)) {
            Log::warning('Invalid WhatsApp message payload');
            return;
        }
        $bot = app(BotController::class);
        $request = new Request([
            'phone' => $phone,
            'message' => $message,
        ]);
        $bot->index($request, app(WhatsAppService::class), app(SocioledgerService::class));

        // Debug
        Log::info('WhatsApp Event:', [
            'event' => $payload['event'] ?? null,
        ]);
    }
}
