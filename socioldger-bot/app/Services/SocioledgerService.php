<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class SocioledgerService
{
    //give list of items from socioledger 
    public function getItemsList()
    {
        $authToken = env('AUTH_TOKEN');
        $url = 'https://goldapi.socioledger.com/api/items/items/list';
        try {
            $res = Http::withToken($authToken)->get($url);
            if ($res->successful()) {
                $items = $res->json();
                return response()->json(['status' => 'success', 'items' => $items]);
            } else {
                return response()->json(['status' => 'error', 'message' => 'Failed to fetch items list from Socioledger API']);
            }
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => 'An error occurred while fetching items list from Socioledger API']);
        }
    }
}
