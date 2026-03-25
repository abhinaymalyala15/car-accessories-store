<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $customers = Customer::all();
        $products = Product::all();
        if ($customers->isEmpty() || $products->isEmpty()) {
            return;
        }

        $order = Order::create([
            'customer_id' => $customers->first()->id,
            'total_amount' => 0,
            'payment_method' => 'card',
            'status' => 'completed',
        ]);

        $items = $products->take(3);
        $total = 0;
        foreach ($items as $product) {
            $qty = rand(1, 2);
            $price = $product->price;
            $subtotal = $price * $qty;
            $total += $subtotal;
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $product->id,
                'quantity' => $qty,
                'price' => $price,
            ]);
        }

        $order->update(['total_amount' => $total]);
    }
}
