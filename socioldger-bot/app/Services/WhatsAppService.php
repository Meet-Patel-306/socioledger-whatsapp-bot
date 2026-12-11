<?php

namespace App\Services;

use Hypersender\Hypersender;
use Illuminate\Http\Request;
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
            return response()->json(["status" => "success", "message" => "Message sent successfully", "response" => $res]);
        } catch (\Exception $e) {
            Log::error("Failed to send message: " . $e->getMessage());
            return response()->json(["status" => "error", "message" => "Failed to send message: " . $e->getMessage()]);
        }
    }
    public function WelcomeMsg(string $phone)
    {
        $shop_name = env("SHOP_NAME");
        $msg = "Welcome to *{$shop_name}*!\nThank you for contacting us.\nHow can we help you today?\n1. Items List\n2. Download Bill\n3. My Orders\n4. Contact Support\nPlease reply with 1, 2, 3 or 4.";
        return $this->sendMsg($phone, $msg);
    }
    public function ItemListMsg(Request $request)
    {
        $data = $request->input("data", []);
        $phone = $request->input("phone");
        $msg = "Our Available Items(Jewellary):\n";
        if (empty($data)) {
            return $this->sendMsg($phone, "Sorry, no jewellery items are currently available.");
        }
        $items = $data["data"];
        foreach ($items as $index => $item) {
            $name = $item['name'] ?? 'Unknown Item';
            $type = $item['item_type'] ?? 'Jewellery';
            $unit = $item['calculated_on'] ?? 'pcs';
            $stock = $item['is_stock'] ?? 'No';
            $gst = $item['gst_rate'] ?? '0.00';
            $no = $index + 1;
            $msg .= "\n*{$no} {$name}*\n";
            $msg .= "   Type: {$type}\n";
            $msg .= "   Unit: {$unit}\n";
            $msg .= "   GST: {$gst}%\n";
            if ($stock === 'Yes') {
                $msg .= "   Availability: In Stock\n";
            } else {
                $msg .= "   Availability: Please Contact Us\n";
            }
        }
        return $this->sendMsg($phone, $msg);
    }
}
