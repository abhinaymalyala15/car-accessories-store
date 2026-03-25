<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function __construct(
        private CartService $cart
    ) {}

    /**
     * Display the cart page.
     */
    public function index(): View
    {
        $items = $this->cart->getItems();
        $productIds = array_keys($items);

        $products = Product::with(['images'])
            ->whereIn('id', $productIds)
            ->get()
            ->keyBy('id');

        $rows = [];
        foreach ($items as $productId => $data) {
            $product = $products->get($productId);
            if (! $product) {
                continue;
            }
            $rows[] = (object) [
                'product' => $product,
                'quantity' => $data['quantity'],
                'price' => $data['price'],
                'subtotal' => round($data['quantity'] * $data['price'], 2),
            ];
        }

        $total = $this->cart->getTotal();

        return view('frontend.cart.index', compact('rows', 'total'));
    }

    /**
     * Add product to cart.
     */
    public function add(Request $request): RedirectResponse
    {
        $request->validate([
            'product_id' => 'required|integer|exists:products,id',
            'quantity' => 'nullable|integer|min:1|max:99',
        ]);

        $productId = (int) $request->input('product_id');
        $quantity = (int) ($request->input('quantity') ?? 1);

        $product = Product::find($productId);
        if ($product && $product->stock < 1) {
            return back()->with('error', 'This product is currently out of stock.');
        }
        if (! $this->cart->add($productId, $quantity)) {
            return back()->with('error', 'Product could not be added to cart.');
        }

        return back()->with('success', 'Added to cart.');
    }

    /**
     * Remove product from cart.
     */
    public function remove(Request $request): RedirectResponse
    {
        $request->validate([
            'product_id' => 'required|integer',
        ]);

        $this->cart->remove((int) $request->input('product_id'));

        return redirect()->route('cart.index')->with('success', 'Item removed from cart.');
    }

    /**
     * Update quantity for a cart item.
     */
    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'product_id' => 'required|integer',
            'quantity' => 'required|integer|min:0|max:99',
        ]);

        $productId = (int) $request->input('product_id');
        $quantity = (int) $request->input('quantity');

        $this->cart->updateQuantity($productId, $quantity);

        return redirect()->route('cart.index')->with('success', 'Cart updated.');
    }
}
