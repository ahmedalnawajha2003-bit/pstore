@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-4xl font-bold mb-8">Products</h1>

    <div id="products-container" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <p class="text-gray-500">Loading products...</p>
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
            document.getElementById('products-container').innerHTML = '<p class="text-red-500">Error loading products</p>';
        }
    }

    function renderProducts(products) {
        const container = document.getElementById('products-container');
        container.innerHTML = '';

        products.forEach(product => {
            container.innerHTML += `
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition">
                    <div class="p-6">
                        <h3 class="text-xl font-semibold mb-2">${product.name}</h3>
                        <p class="text-gray-600 text-sm mb-4">${product.description || 'No description available'}</p>
                        <div class="flex justify-between items-center">
                            <span class="text-2xl font-bold text-blue-600">$${parseFloat(product.price).toFixed(2)}</span>
                            <span class="text-sm text-gray-500">Stock: ${product.stock}</span>
                        </div>
                    </div>
                </div>
            `;
        });
    }

    loadProducts();
</script>
@endsection
