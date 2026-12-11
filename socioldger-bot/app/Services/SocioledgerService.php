<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SocioledgerService
{
    //give list of items from socioledger 
    public function getItemsList()
    {
        $authToken = env("AUTH_TOKEN");
        $url = "https://goldapi.socioledger.com/api/items/items/list";
        try {
            $res = Http::withToken($authToken)->get($url);

            $items = $res->json();
            return response()->json(["status" => "success", "data" => $items]);
        } catch (\Exception $e) {
            Log::error("An error occurred while fetching list list from Socioledger API" . $e->getMessage());
            return response()->json(["status" => "error", "message" => "An error occurred while fetching items list from Socioledger API"]);
        }
    }
    public function getBuyItems(string $phone)
    {
        $authToken = env("AUTH_TOKEN");
        $url = "https://goldapi.socioledger.com/api/retail/sale/index?page=1&per_page=100&year_uuid=c11530c6-8fdf-43c6-bae8-2a71f8aad577-5302&short-by%5Bcreated_at%5D=desc";
        try {
            $res = Http::withToken($authToken)->get($url);
            $data = $res->json();
            $sales = $data["data"];
            $buy_items = [];
            foreach ($sales as $sale) {
                if (str_contains($phone, $sale["mobile_no"])) {
                    array_push($buy_items, $sale);
                }
            }
            return response()->json(["status" => "success", "data" => $buy_items]);
        } catch (\Exception $e) {
            Log::error("An error occurred while fetching sales list from Socioledger API" . $e->getMessage());
            return response()->json(["status" => "error", "message" => "An error occurred while fetching sales list from Socioledger API"]);
        }
    }
}
