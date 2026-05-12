<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\View;

class CategoryController extends Controller
{
    /**
     * Display products by category
     */
    public function show($slug)
    {
        $category = Category::where('slug', $slug)->where('is_active', true)->firstOrFail();

        $products = Product::where('category_id', $category->id)
            ->where('is_active', true)
            ->with('category')
            ->paginate(12);

        $categories = Category::where('is_active', true)->get();

        return View::make('products.show', compact('products', 'categories', 'category'));
    }
}
