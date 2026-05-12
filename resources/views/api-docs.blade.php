@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-4xl font-bold mb-8">API Documentation</h1>

    <div class="bg-gray-50 rounded-lg shadow-md p-6">
        <h2 class="text-2xl font-semibold mb-6">Cart API Endpoints</h2>

        <div class="space-y-6">
            <!-- GET /api/cart -->
            <div class="border-l-4 border-blue-500 pl-4">
                <div class="flex items-center mb-2">
                    <span class="bg-blue-500 text-white px-3 py-1 rounded text-sm font-semibold">GET</span>
                    <code class="ml-3 text-lg">/api/cart</code>
                </div>
                <p class="text-gray-700 mb-2">Get current cart contents</p>
                <pre class="bg-gray-900 text-green-400 p-3 rounded text-sm overflow-x-auto"><code>{
  "items": [
    {
      "product_id": 1,
      "name": "Laptop",
      "price": 999.99,
      "quantity": 2,
      "subtotal": 1999.98
    }
  ],
  "total_items": 1,
  "total_price": 1999.98
}</code></pre>
            </div>

            <!-- POST /api/cart -->
            <div class="border-l-4 border-green-500 pl-4">
                <div class="flex items-center mb-2">
                    <span class="bg-green-500 text-white px-3 py-1 rounded text-sm font-semibold">POST</span>
                    <code class="ml-3 text-lg">/api/cart</code>
                </div>
                <p class="text-gray-700 mb-2">Add product to cart</p>
                <p class="text-gray-600 text-sm mb-2"><strong>Request body:</strong></p>
                <pre class="bg-gray-900 text-green-400 p-3 rounded text-sm overflow-x-auto"><code>{
  "product_id": 1,
  "quantity": 2
}</code></pre>
                <p class="text-gray-600 text-sm mt-2"><strong>Response:</strong> Cart data (same as GET /api/cart)</p>
            </div>

            <!-- PUT /api/cart/{product_id} -->
            <div class="border-l-4 border-yellow-500 pl-4">
                <div class="flex items-center mb-2">
                    <span class="bg-yellow-500 text-white px-3 py-1 rounded text-sm font-semibold">PUT</span>
                    <code class="ml-3 text-lg">/api/cart/{product_id}</code>
                </div>
                <p class="text-gray-700 mb-2">Update product quantity in cart</p>
                <p class="text-gray-600 text-sm mb-2"><strong>Request body:</strong></p>
                <pre class="bg-gray-900 text-green-400 p-3 rounded text-sm overflow-x-auto"><code>{
  "quantity": 5
}</code></pre>
                <p class="text-gray-600 text-sm mt-2"><strong>Response:</strong> Cart data</p>
            </div>

            <!-- DELETE /api/cart/{product_id} -->
            <div class="border-l-4 border-red-500 pl-4">
                <div class="flex items-center mb-2">
                    <span class="bg-red-500 text-white px-3 py-1 rounded text-sm font-semibold">DELETE</span>
                    <code class="ml-3 text-lg">/api/cart/{product_id}</code>
                </div>
                <p class="text-gray-700 mb-2">Remove product from cart</p>
                <p class="text-gray-600 text-sm mt-2"><strong>Response:</strong> Cart data</p>
            </div>
        </div>

        <div class="mt-8 p-4 bg-blue-50 border border-blue-200 rounded">
            <h3 class="font-semibold text-blue-900 mb-2">Test with Postman</h3>
            <p class="text-blue-800 text-sm">Base URL: <code>http://localhost:8081/api</code></p>
        </div>
    </div>
</div>
@endsection
