<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NewArrivalsController extends Controller
{
    public function index(Request $request): View
    {
        $query = Product::with(['images', 'category'])
            ->where('status', 'active')
            ->latest();

        $categories = Category::where('status', 'active')->orderBy('name')->get();

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        $products = $query->paginate(12)->withQueryString();

        return view('frontend.new-arrivals.index', compact('products', 'categories'));
    }
}
