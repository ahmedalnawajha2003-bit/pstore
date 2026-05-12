<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    private const PER_PAGE = 9;

    private const PRODUCT_FIELDS = [
        'id',
        'name',
        'price',
        'stock',
        'category_id',
    ];

    public function index(Request $request): JsonResponse|View
    {
        $categories = Category::active()->get();
        $products = Product::select(self::PRODUCT_FIELDS)
            ->where('is_active', true)
            ->filter($request->all())
            ->paginate(self::PER_PAGE);

        if ($request->wantsJson()) {
            return response()->json($products);
        }

        return view('products.shop', compact('products', 'categories'));
    }
}
