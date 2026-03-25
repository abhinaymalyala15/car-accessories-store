<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\CheckoutRequest;
use App\Mail\OrderConfirmationMail;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function __construct(
        private CartService $cart
    ) {}

    /**
     * Show the checkout form.
     */
    public function index(): View|RedirectResponse
    {
        $items = $this->cart->getItems();
        if (empty($items)) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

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

        return view('frontend.checkout.index', compact('rows', 'total'));
    }

    /**
     * Create order from cart.
     */
    public function store(CheckoutRequest $request): RedirectResponse
    {
        $items = $this->cart->getItems();
        if (empty($items)) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $products = Product::whereIn('id', array_keys($items))->get()->keyBy('id');
        foreach ($items as $productId => $data) {
            $product = $products->get($productId);
            if (! $product || $product->stock < $data['quantity']) {
                return redirect()->route('cart.index')->with('error', 'Insufficient stock for one or more items. Please update your cart.');
            }
        }

        $total = $this->cart->getTotal();

        DB::beginTransaction();
        try {
            $order = Order::create([
                'customer_id' => null,
                'name' => $request->validated('name'),
                'phone' => $request->validated('phone'),
                'email' => $request->validated('email'),
                'address' => $request->validated('address'),
                'city' => $request->validated('city'),
                'state' => $request->validated('state'),
                'pincode' => $request->validated('pincode'),
                'total_amount' => $total,
                'payment_method' => 'cod',
                'status' => 'pending',
            ]);

            foreach ($items as $productId => $data) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $productId,
                    'quantity' => $data['quantity'],
                    'price' => $data['price'],
                ]);
                Product::where('id', $productId)->decrement('stock', $data['quantity']);
            }

            $this->cart->clear();
            DB::commit();

            try {
                $signedUrl = URL::temporarySignedRoute('checkout.confirmation', now()->addDays(7), ['order' => $order]);
                Mail::to($order->email)->send(new OrderConfirmationMail($order, $signedUrl));
            } catch (\Throwable $e) {
                report($e);
            }

            return redirect()->to(URL::temporarySignedRoute('checkout.confirmation', now()->addDays(7), ['order' => $order]))
                ->with('success', 'Order placed successfully. Check your email for confirmation.');
        } catch (\Throwable $e) {
            DB::rollBack();
            return redirect()->route('checkout.index')->with('error', 'Could not place order. Please try again.');
        }
    }

    /**
     * Order confirmation / thank you page (signed URL).
     */
    public function confirmation(Request $request, Order $order): View|RedirectResponse
    {
        if (! $request->hasValidSignature()) {
            abort(403, 'Invalid or expired confirmation link.');
        }

        $order->load('items.product');
        return view('frontend.checkout.confirmation', compact('order'));
    }
}
