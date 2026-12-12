<?php

namespace App\Services;

use Hypersender\Hypersender;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class WhatsAppService
{
    //send a message via WhatsApp using Hypersender
    public function sendMsg(string $phone, string $message)
    {
        // Initialize the Hypersender client
        try {
            $res = Hypersender::whatsapp()->safeSendTextMessage(
                chatId: $phone . '@c.us',
                text: $message,
            )->throw();

            return response()->json(["status" => "success", "message" => "Message sent successfully", "response" => $res]);
        } catch (\Exception $e) {
            Log::error("phone no:" . $phone . " Failed to send message: " . $e->getMessage());
            return response()->json(["status" => "error", "message" => "Failed to send message: " . $e->getMessage()]);
        }
    }
    public function welcomeMsg(string $phone)
    {
        $shop_name = env("SHOP_NAME");
        $msg = "Welcome to *{$shop_name}*!\nThank you for contacting us.\nHow can we help you today?\n1. Items List\n2. My Buy Items\n3. Download Bill\n4. Contact Support\nPlease reply with 1, 2, 3 or 4.";
        return $this->sendMsg($phone, $msg);
    }
    public function itemListMsg(array $data, string $phone)
    {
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
    public function buyItemsList(array $data, string $phone)
    {
        $msg = "Your Buy Items(Jewellary):\n";
        if (empty($data)) {
            return $this->sendMsg($phone, "Sorry, no items buy by you.");
        }
        $items = $data;
        foreach ($items as $index => $item) {
            $no = $index + 1;

            $number = $item['number'] ?? 'N/A';
            $date = $item['date'] ?? 'N/A';
            $from = $item['from_ledger'] ?? 'N/A';
            $mobile = $item['mobile_no'] ?? 'Not Available';
            $delivery = $item['delivery_mode'] ?? 'N/A';

            $amount = $item['total_amount'] ?? 0;
            $grossWeight = $item['total_gross_weight'] ?? 0;
            $netWeight = $item['total_net_weight'] ?? 0;
            $fineWeight = $item['total_fine_weight'] ?? 0;

            $pcs = $item['total_item_pcs'] ?? 0;
            $goodsPcs = $item['total_goods_pcs'] ?? 0;

            $msg .= "\n*{$no}. {$number}*\n";
            $msg .= "   Date: {$date}\n";
            $msg .= "   From: {$from}\n";
            $msg .= "   Mobile: {$mobile}\n";
            $msg .= "   Delivery: {$delivery}\n";

            $msg .= "   Amount: ₹{$amount}\n";
            $msg .= "   Gross Weight: {$grossWeight} g\n";
            $msg .= "   Net Weight: {$netWeight} g\n";
            $msg .= "   Fine Weight: {$fineWeight} g\n";

            $msg .= "   Item Pcs: {$pcs}\n";
            $msg .= "   Goods Pcs: {$goodsPcs}\n";
        }
        return $this->sendMsg($phone, $msg);
    }
    public function buyItemBill(array $data, string $phone, string $item_no)
    {
        if (empty($data) || empty($item_no)) {
            return $this->sendMsg($phone, "Sorry, no items buy by you or Your item no wrong.");
        }
        $items = $data;
        $bill_item = null;
        foreach ($items as $item) {
            $number = $item['number'] ?? 'N/A';
            if ($number === $item_no) {
                $bill_item = $item;
                break;
            }
        }
        Log::info('Item details', [
            'item_no' => $item_no,
            'bill_item' => $bill_item,
        ]);
        if (!$bill_item) {
            return $this->sendMsg(
                $phone,
                "Sorry, invoice number {$item_no} was not found."
            );
        }
        $number = $bill_item['number'] ?? 'N/A';
        $date = $bill_item['date'] ?? 'N/A';
        $from = $bill_item['from_ledger'] ?? 'N/A';
        $mobile = $bill_item['mobile_no'] ?? 'Not Available';
        $delivery = $bill_item['delivery_mode'] ?? 'N/A';

        $amount = $bill_item['total_amount'] ?? 0;
        $grossWeight = $bill_item['total_gross_weight'] ?? 0;
        $netWeight = $bill_item['total_net_weight'] ?? 0;
        $fineWeight = $bill_item['total_fine_weight'] ?? 0;

        $pcs = $bill_item['total_item_pcs'] ?? 0;
        $goodsPcs = $bill_item['total_goods_pcs'] ?? 0;

        $shopName = env("SHOP_NAME");

        $pdf = Pdf::loadView('invoices.buy-item', compact(
            "shopName",
            "number",
            "date",
            "from",
            "mobile",
            "delivery",
            "amount",
            "grossWeight",
            "netWeight",
            "fineWeight",
            "pcs",
            "goodsPcs"
        ));
        $pdf->setPaper('A4', 'portrait');
        $filename = 'buy-item-' . Str::uuid() . '.pdf';
        $path = 'invoices/' . $filename;
        Storage::disk('public')->put($path, $pdf->output());
        Log::info('PDF save path', [
            'path' => $path,
        ]);

        // Generate public download URL
        $ngrok_tunnler_url = env("NGROK_TUNNLER_URL");
        $downloadUrl = $ngrok_tunnler_url . "/storage/" . $path;

        Log::info('PDF URL', [
            'url' => $downloadUrl,
        ]);

        $msg = "Hello! Your Buy Items(Jewellery) invoice is ready.\n\n";
        $msg .= "*Invoice No:* {$number}\n";
        $msg .= "*Date:* {$date}\n";
        $msg .= "*Amount:* ₹{$amount}\n\n";
        $msg .= "Download your invoice here:\n";
        $msg .= $downloadUrl;
        return $this->sendMsg($phone, $msg);
    }
}
