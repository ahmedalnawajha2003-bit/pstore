<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Jobs\SendOrderEmailJob;
use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return response()->json([
                'message' => 'Cart is empty',
            ], 400);
        }

        $order = DB::transaction(function () use ($cart) {
            $items = collect($cart)->map(function (array $item) {
                $price = (float) $item['price'];
                $quantity = (int) $item['quantity'];

                return [
                    'product_id' => $item['product_id'],
                    'product_name' => $item['name'],
                    'price' => $price,
                    'quantity' => $quantity,
                    'subtotal' => round($price * $quantity, 2),
                ];
            });

            $order = Order::create([
                'user_id' => auth()->id(),
                'total' => $items->sum('subtotal'),
                'status' => 'pending',
            ]);

            foreach ($items as $item) {
                $order->items()->create([
                    'product_id' => $item['product_id'],
                    'product_name' => $item['product_name'],
                    'price' => $item['price'],
                    'quantity' => $item['quantity'],
                    'subtotal' => $item['subtotal'],
                ]);
            }

            session()->forget('cart');

            return $order;
        });

        SendOrderEmailJob::dispatch($order->id);

        return response()->json([
            'message' => 'Order created successfully',
            'order_id' => $order->id,
            'total' => $order->total,
            'status' => $order->status,
        ], 201);
    }
}
