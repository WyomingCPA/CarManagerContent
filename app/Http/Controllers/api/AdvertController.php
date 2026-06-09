<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Ads;
use Carbon\Carbon;

class AdvertController extends Controller
{
    public function save(Request $request)
    {
        $data = $request->all();
        foreach ($data['result']['ads'] as $item) {
            //$test = $item["figi"];
            $title = $item["brand"] . ' ' . $item["model"] . ', ' . $item["year"];
            $description = '';
            $model = Ads::firstOrCreate(
                ['advert_uuid' => $item["advert_uuid"]],
                [
                    'advert_uuid' => $item["advert_uuid"],
                    'title' => $title,
                    'price' => $item["price"],
                    'mileage' => $item["price"],
                    'region' => $item["address"]["region_id"],
                    'city' => $item["city"],
                    'description' => $description,
                    'name' => $item["brand"],
                    'images' => $item["photos"],
                    'url' => $item["url"] ?? 'Нет',
                    'parsed_at' => $item["saved_at"],
                ]
            );
        }

        return response()->json([
            'status' => true,
        ], 200);
    }
}
