<?php

namespace App\Http\Controllers;

use App\Models\products;
use App\Models\shopaddres;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke()
    {
        $products = products::all();
        $shopAddresses = shopaddres::all();

        return view('Home', compact('products', 'shopAddresses'));
    }
}
