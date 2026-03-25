<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\View\View;

class OffersController extends Controller
{
    public function index(): View
    {
        $products = Product::with(['images', 'category'])
            ->where('status', 'active')
            ->latest()
            ->paginate(12);

        return view('frontend.offers.index', compact('products'));
    }
}
