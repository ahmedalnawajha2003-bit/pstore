<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class CartController extends Controller
{
    /**
     * Get current cart
     * GET /api/cart
     */
    public function index(): JsonResponse
    {
        return response()->json($this->cartData());
    }

    /**
     * Add product to cart
     * POST /api/cart
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'product_id' => 'required|integer|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($validated['product_id']);
        $quantity = (int) $validated['quantity'];

        $cart = session()->get('cart', []);

        if (isset($cart[$product->id])) {
            $cart[$product->id]['quantity'] += $quantity;
        } else {
            $cart[$product->id] = [
                'product_id' => $product->id,
                'name' => $product->name,
                'price' => (float) $product->price,
                'quantity' => $quantity,
            ];
        }

        session()->put('cart', $cart);

        return response()->json($this->cartData(), 201);
    }

    /**
     * Update product quantity in cart
     * PUT /api/cart/{product_id}
     */
    public function update(Request $request, int $product_id): JsonResponse
    {
        $validated = $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $cart = session()->get('cart', []);

        if (!isset($cart[$product_id])) {
            return response()->json(['message' => 'Product not found in cart'], 404);
        }

        $cart[$product_id]['quantity'] = (int) $validated['quantity'];
        session()->put('cart', $cart);

        return response()->json($this->cartData());
    }

    /**
     * Remove product from cart
     * DELETE /api/cart/{product_id}
     */
    public function destroy(int $product_id): JsonResponse
    {
        $cart = session()->get('cart', []);

        if (!isset($cart[$product_id])) {
            return response()->json(['message' => 'Product not found in cart'], 404);
        }

        unset($cart[$product_id]);
        session()->put('cart', $cart);

        return response()->json($this->cartData());
    }

    /**
     * Get formatted cart data with totals
     */
    private function cartData(): array
    {
        $cart = session()->get('cart', []);
        $items = [];
        $totalPrice = 0;
        $totalQuantity = 0;

        foreach ($cart as $id => $item) {
            $quantity = (int) $item['quantity'];
            $price = (float) $item['price'];
            $subtotal = round($price * $quantity, 2);

            $items[] = [
                'product_id' => (int) $id,
                'name' => $item['name'],
                'price' => $price,
                'quantity' => $quantity,
                'subtotal' => $subtotal,
            ];

            $totalPrice += $subtotal;
            $totalQuantity += $quantity;
        }

        return [
            'items' => $items,
            'total_items' => count($items),
            'total_quantity' => $totalQuantity,
            'total_price' => round($totalPrice, 2),
        ];
    }
}
