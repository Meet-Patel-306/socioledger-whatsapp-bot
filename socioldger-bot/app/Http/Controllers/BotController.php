<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Services\WhatsAppService;
use App\Http\Services\SocioledgerService;

class BotController extends Controller
{
    //
    public function index(Request $request, WhatsAppService $whatsappService, SocioledgerServi $socioledgerService)
    {
        $phone = $request->input('phone');
        $message = $request->input('message');

        // Check if the message is "items"
        if (strtolower($message) === 'items') {
            return $this->sendItemsList($phone);
        } else {
            return response()->json(['status' => 'error', 'message' => 'Invalid message. Please send "items" to get the list of items.']);
        }
    }
    public function sendItemsList(string $phone)
    {
        // Initialize the Hypersender client
        $socioledger = app(SocioledgerController::class);
        $whatsapp = app(WhatsAppController::class);
    }
}
