@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-4xl font-bold mb-8">Shopping Cart</h1>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Products List -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <h2 class="text-2xl font-semibold mb-4">Available Products</h2>
                <div id="products-list" class="space-y-4">
                    <p class="text-gray-500">Loading products...</p>
                </div>
            </div>
        </div>

        <!-- Cart Summary -->
        <div>
            <div class="bg-white rounded-lg shadow-md p-6 sticky top-6">
                <h2 class="text-2xl font-semibold mb-4">Cart Summary</h2>
                <div id="cart-summary" class="space-y-4">
                    <div class="text-gray-500">Cart is empty</div>
                </div>
                <div class="border-t mt-4 pt-4">
                    <div class="flex justify-between font-semibold text-lg">
                        <span>Total:</span>
                        <span id="cart-total">$0.00</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    async function loadProducts() {
        try {
            const response = await fetch('/api/products');
            const products = await response.json();
            renderProducts(products);
        } catch (error) {
            console.error('Error loading products:', error);
        }
    }

    function renderProducts(products) {
        const container = document.getElementById('products-list');
        container.innerHTML = '';

        products.forEach(product => {
            container.innerHTML += `
                <div class="border rounded-lg p-4 hover:shadow-lg transition">
                    <h3 class="font-semibold text-lg">${product.name}</h3>
                    <p class="text-gray-600 text-sm mb-2">${product.description || ''}</p>
                    <div class="flex justify-between items-center">
                        <span class="text-2xl font-bold text-blue-600">$${parseFloat(product.price).toFixed(2)}</span>
                        <div class="flex gap-2">
                            <input type="number" id="qty-${product.id}" value="1" min="1" class="w-16 px-2 py-1 border rounded">
                            <button onclick="addToCart(${product.id})" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Add</button>
                        </div>
                    </div>
                </div>
            `;
        });
    }

    async function addToCart(productId) {
        const quantity = parseInt(document.getElementById(`qty-${productId}`).value);

        try {
            const response = await fetch('/api/cart', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ product_id: productId, quantity })
            });

            const cart = await response.json();
            updateCartDisplay(cart);
        } catch (error) {
            console.error('Error adding to cart:', error);
        }
    }

    async function updateCartDisplay(cart) {
        const summary = document.getElementById('cart-summary');
        const total = document.getElementById('cart-total');

        if (cart.items.length === 0) {
            summary.innerHTML = '<p class="text-gray-500">Cart is empty</p>';
            total.textContent = '$0.00';
            return;
        }

        let html = '';
        cart.items.forEach(item => {
            html += `
                <div class="border-b pb-3">
                    <div class="flex justify-between">
                        <span class="font-semibold">${item.name}</span>
                        <button onclick="removeFromCart(${item.product_id})" class="text-red-500 text-sm">Remove</button>
                    </div>
                    <div class="text-sm text-gray-600">
                        ${item.quantity} × $${item.price.toFixed(2)} = $${item.subtotal.toFixed(2)}
                    </div>
                </div>
            `;
        });

        summary.innerHTML = html;
        total.textContent = '$' + cart.total_price.toFixed(2);
    }

    async function removeFromCart(productId) {
        try {
            const response = await fetch(`/api/cart/${productId}`, { method: 'DELETE' });
            const cart = await response.json();
            updateCartDisplay(cart);
        } catch (error) {
            console.error('Error removing from cart:', error);
        }
    }

    // Load products on page load
    loadProducts();
</script>
@endsection
