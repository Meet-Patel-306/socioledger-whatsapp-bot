<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\WhatsAppService;
use App\Services\SocioledgerService;

class BotController extends Controller
{
    //
    public function index(Request $request, WhatsAppService $whatsappService, SocioledgerService $socioledgerService)
    {
        $phone = $request->input("phone");
        $message = $request->input("message");
        $msg = strtolower($message);
        // welcome msg
        // echo $msg;
        if (str_contains($msg, "hello") || str_contains($msg, "hi")) {
            $whatsappService->welcomeMsg($phone);
            return response()->json(["status" => "success", "msg" => "Welcome msg send"]);
        }
        // items list 
        else if ($msg === "1" || str_contains($message, "items list") || str_contains($message, "item list")) {
            $items_list = $socioledgerService->getItemsList();
            if ($items_list["status"] === "success") {
                $items = $items_list["data"];
                $whatsappService->itemListMsg($items, $phone);
                return response()->json(["status" => "success", "msg" => "Items list msg send"]);
            } else {
                return response()->json(["error" => "success", "msg" => "Items List msg not send"]);
            }
        }
        // buy items list
        else if ($msg === "2" || str_contains($message, "my buy item") || str_contains($message, "buy item")) {
            $items_list = $socioledgerService->getBuyItems($phone);
            if ($items_list["status"] === "success") {
                $items = $items_list["data"];
                $whatsappService->buyItemsList($items, $phone);
                return response()->json(["status" => "success", "msg" => "Buy Items list msg send"]);
            } else {
                return response()->json(["error" => "success", "msg" => "Buy Items List msg not send"]);
            }
        }
        // Buy litem bill msg
        else if ($msg === "3" || str_contains($message, "bill") || str_contains($message, "buy item bill")) {
            $items_list = $socioledgerService->getBuyItems($phone);
            if ($items_list["status"] === "success") {
                $items = $items_list["data"];
                $whatsappService->buyItemsList($items, $phone);
                $whatsappService->sendMsg($phone, "\n\n Please send new message with Items No. from your buy list whose bill you like to downlowd.\n Format: *PDF #{Write Your Bill no.}*");
                return response()->json(["status" => "success", "msg" => "Buy Items list msg send"]);
            } else {
                return response()->json(["error" => "success", "msg" => "Buy Items List msg not send"]);
            }
        }
        // Send download bill link
        else if (str_contains($msg, "pdf") && str_contains($msg, "#")) {
            // echo "PDF generate";
            $bill_str = explode("#", $msg, 2);
            $bill_no = strtoupper(trim($bill_str[1]));
            // echo $bill_no;
            if (preg_match('/^Z-\d{4}$/', $bill_no)) {
                $items_list = $socioledgerService->getBuyItems($phone);
                if ($items_list["status"] === "success") {
                    $items = $items_list["data"];
                    $whatsappService->buyItemBill($items, $phone, $bill_no);
                    return response()->json(["status" => "success", "msg" => "Buy Items bill msg send"]);
                } else {
                    return response()->json(["error" => "success", "msg" => "Buy Items bill msg not send"]);
                }
            } else {
                return response()->json(["error" => "success", "msg" => "Invaild Bill format"]);
            }
        }
        // Get help
        else if ($msg === "4" || str_contains($msg, "help")) {
            $whatsappService->sendMsg($phone, "You can contact us at hello@socioledger.com or +91 90991 42451.\nSend a *Hi* message to learn what our bots can do. ");
            return response()->json(["status" => "success", "msg" => "help msg send"]);
        } else {
            $whatsappService->sendMsg($phone, "Send a *Hi* message to learn what our bots can do. ");
            return response()->json(["status" => "success", "msg" => "defalut msg send"]);
        }
    }
}
