<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Ads;

class AdvertController extends Controller
{
    public function index(Request $request)
    {
        $models = Ads::latest()->paginate(50);

        return view('advert.index', compact('models'));
    }
}
