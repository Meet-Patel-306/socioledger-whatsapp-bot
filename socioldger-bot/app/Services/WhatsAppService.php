<?php

namespace App\Services;

use Hypersender\Hypersender;
use Illuminate\Support\Facades\Log;


class WhatsAppService
{
    //send a message via WhatsApp using Hypersender
    public function sendMsg(string $phone, string $message)
    {
        // Initialize the Hypersender client
        try {
            $res = Hypersender::whatsapp()
                ->safeSendTextMessage(
                    chat_id: $phone . '@c.us',
                    text: $message,
                )->throw();
            return response()->json(['status' => 'success', 'message' => 'Message sent successfully', 'response' => $res]);
        } catch (\Exception $e) {
            Log::error('Failed to send message: ' . $e->getMessage());
            return response()->json(['status' => 'error', 'message' => 'Failed to send message: ' . $e->getMessage()]);
        }
    }
}
